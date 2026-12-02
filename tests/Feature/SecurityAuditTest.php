<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function refreshApplication()
    {
        parent::refreshApplication();
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
    }

    private function seedCatalog(): array
    {
        $category = Category::create(['name' => 'Laptop', 'slug' => 'laptop', 'icon' => 'bi-laptop']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple', 'country' => 'Mỹ']);

        $active = Product::create([
            'category_id'         => $category->id,
            'brand_id'            => $brand->id,
            'sku'                 => 'SEC-ACT-01',
            'name'                => 'MacBook Air M3',
            'slug'                => 'macbook-air-m3',
            'price'               => 27990000,
            'stock_quantity'      => 8,
            'low_stock_threshold' => 2,
            'is_active'           => true,
        ]);

        $inactive = Product::create([
            'category_id'         => $category->id,
            'brand_id'            => $brand->id,
            'sku'                 => 'SEC-HID-02',
            'name'                => 'Hidden Draft Product',
            'slug'                => 'hidden-draft-product',
            'price'               => 15000000,
            'stock_quantity'      => 3,
            'low_stock_threshold' => 1,
            'is_active'           => false,
        ]);

        return [$active, $inactive];
    }

    private function createUser(string $role, string $email, bool $active = true): User
    {
        return User::create([
            'name'      => ucfirst($role) . ' User',
            'email'     => $email,
            'password'  => Hash::make('secret1234'),
            'role'      => $role,
            'is_active' => $active,
        ]);
    }

    public function test_storefront_footer_does_not_expose_api_links(): void
    {
        $this->seedCatalog();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('/api/v1/products', false);
        $response->assertDontSee('/api/v1/stats', false);
        $response->assertDontSee('REST API v1', false);
        $response->assertDontSee('API /stats', false);
    }

    public function test_api_stats_requires_staff_or_admin_authentication(): void
    {
        $this->get('/api/v1/stats')->assertStatus(401)->assertJsonStructure(['message']);
        $this->getJson('/api/v1/stats')->assertStatus(401);

        $customer = $this->createUser('customer', 'cust-api@example.com');
        Sanctum::actingAs($customer);
        $this->getJson('/api/v1/stats')->assertStatus(403);

        $staff = $this->createUser('staff', 'staff-api@example.com');
        Sanctum::actingAs($staff);
        $this->getJson('/api/v1/stats')->assertOk()->assertJsonPath('status', 'success');

        $admin = $this->createUser('admin', 'admin-api@example.com');
        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/stats')->assertOk()->assertJsonPath('status', 'success');
    }

    public function test_api_order_tracking_prevents_unauthenticated_access_and_idor(): void
    {
        $owner = $this->createUser('customer', 'owner@example.com');
        $other = $this->createUser('customer', 'other@example.com');
        $staff = $this->createUser('staff', 'staff-ord@example.com');

        $order = Order::create([
            'order_code'       => 'TS-SEC-1001',
            'user_id'          => $owner->id,
            'customer_name'    => 'Chủ đơn',
            'customer_phone'   => '0912345678',
            'customer_email'   => $owner->email,
            'shipping_address' => '100 Cầu Giấy, Hà Nội',
            'subtotal'         => 10000000,
            'discount_amount'  => 0,
            'shipping_fee'     => 0,
            'total_amount'     => 10000000,
            'payment_method'   => 'cod',
            'payment_status'   => 'unpaid',
            'status'           => 'pending',
        ]);

        // Anonymous blocked with 401 JSON even without Accept header
        $this->get('/api/v1/orders/' . $order->order_code)->assertStatus(401);

        // Other customer receives 404 (anti-IDOR & anti-enumeration)
        Sanctum::actingAs($other);
        $this->getJson('/api/v1/orders/' . $order->order_code)->assertStatus(404);

        // Order owner allowed
        Sanctum::actingAs($owner);
        $this->getJson('/api/v1/orders/' . $order->order_code)
            ->assertOk()
            ->assertJsonPath('data.order_code', $order->order_code);

        // Staff allowed
        Sanctum::actingAs($staff);
        $this->getJson('/api/v1/orders/' . $order->order_code)
            ->assertOk()
            ->assertJsonPath('data.order_code', $order->order_code);
    }

    public function test_api_products_hides_inactive_products_and_internal_thresholds(): void
    {
        [$active, $inactive] = $this->seedCatalog();

        $listRes = $this->getJson('/api/v1/products')->assertOk();
        $this->assertArrayNotHasKey('low_stock_threshold', $listRes->json('data.data.0'));

        $showRes = $this->getJson('/api/v1/products/' . $active->slug)->assertOk();
        $this->assertArrayNotHasKey('low_stock_threshold', $showRes->json('data'));

        $this->getJson('/api/v1/products/' . $inactive->slug)->assertStatus(404);
    }

    public function test_dev_login_route_is_disabled_when_flag_is_off(): void
    {
        $this->get('/dev/login-as/admin')->assertStatus(404);
    }

    public function test_security_headers_applied_to_web_and_api_without_unsafe_eval(): void
    {
        $this->seedCatalog();

        foreach (['/', '/api/v1/products'] as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $res->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $res->assertHeader('X-Content-Type-Options', 'nosniff');
            $res->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $res->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
            $res->assertHeaderMissing('X-Powered-By');

            $csp = (string) $res->headers->get('Content-Security-Policy');
            $this->assertStringNotContainsString('unsafe-eval', $csp);
            $this->assertStringContainsString("object-src 'none'", $csp);
            $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        }
    }

    public function test_csv_export_neutralizes_formula_injection_payloads(): void
    {
        [$active] = $this->seedCatalog();
        $admin = $this->createUser('admin', 'admin-csv@example.com');
        $customer = $this->createUser('customer', 'cust-csv@example.com');

        Review::create([
            'product_id'  => $active->id,
            'user_id'     => $customer->id,
            'rating'      => 5,
            'title'       => '=SUM(1+1)',
            'comment'     => "=CMD|' /C calc'!A0",
            'is_approved' => true,
        ]);

        Order::create([
            'order_code'       => 'TS-CSV-01',
            'user_id'          => $customer->id,
            'customer_name'    => '+EVIL_PAYLOAD',
            'customer_phone'   => '0912345678',
            'customer_email'   => $customer->email,
            'shipping_address' => 'Hà Nội',
            'subtotal'         => 1000000,
            'discount_amount'  => 0,
            'shipping_fee'     => 0,
            'total_amount'     => 1000000,
            'payment_method'   => 'cod',
            'payment_status'   => 'unpaid',
            'status'           => 'pending',
        ]);

        $reviewsRes = $this->actingAs($admin)->get('/admin/reports/export?type=reviews')->assertOk();
        $reviewsCsv = $reviewsRes->streamedContent();
        $this->assertStringContainsString("'=SUM(1+1)", $reviewsCsv);
        $this->assertStringContainsString("'=CMD|' /C calc'!A0", $reviewsCsv);

        $ordersRes = $this->actingAs($admin)->get('/admin/reports/export?type=revenue')->assertOk();
        $ordersCsv = $ordersRes->streamedContent();
        $this->assertStringContainsString("'+EVIL_PAYLOAD", $ordersCsv);
    }

    public function test_admin_dashboard_handles_malformed_date_filters_safely(): void
    {
        $admin = $this->createUser('admin', 'admin-date@example.com');

        $this->actingAs($admin)
            ->get('/admin/dashboard?from_date=not-a-date&to_date=invalid')
            ->assertOk();
    }

    public function test_review_page_escapes_stored_xss_payloads(): void
    {
        [$active] = $this->seedCatalog();
        $customer = $this->createUser('customer', 'cust-xss@example.com');

        Review::create([
            'product_id'  => $active->id,
            'user_id'     => $customer->id,
            'rating'      => 4,
            'title'       => 'Test <script>alert(1)</script>',
            'comment'     => 'Nội dung <script>alert("xss")</script> an toàn',
            'is_approved' => true,
        ]);

        $response = $this->get('/products/' . $active->slug . '/reviews')->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_login_lockout_blocks_brute_force_after_five_failures(): void
    {
        $this->createUser('customer', 'lockout-test@example.com');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email'    => 'lockout-test@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $res = $this->post('/login', [
            'email'    => 'lockout-test@example.com',
            'password' => 'secret1234',
        ]);

        $res->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('quá nhiều lần', $errors[0]);
    }

    public function test_dev_shop_route_is_disabled_by_default(): void
    {
        $this->get('/dev/shop')->assertStatus(404);
        $this->get('/dev/shop?json=1')->assertStatus(404);
    }

    public function test_sensitive_routes_send_no_store_cache_control_and_isolation_headers(): void
    {
        $this->seedCatalog();
        $admin = $this->createUser('admin', 'admin-headers@example.com');

        $home = $this->get('/')->assertOk();
        $home->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $home->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');

        $dash = $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $dash->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $dash->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');
        $dash->assertHeader('Pragma', 'no-cache');
        $this->assertStringContainsString('no-store', (string) $dash->headers->get('Cache-Control'));
    }

    public function test_cart_quantity_rejects_excessive_values(): void
    {
        [$active] = $this->seedCatalog();

        $this->post(route('cart.add'), [
            'product_id' => $active->id,
            'quantity'   => 999,
        ])->assertSessionHasErrors('quantity');
    }

    public function test_upload_directories_have_php_execution_blocked_htaccess(): void
    {
        foreach ([
            base_path('public/images/.htaccess'),
            base_path('storage/app/public/.htaccess'),
        ] as $file) {
            $this->assertFileExists($file);
            $content = (string) file_get_contents($file);
            $this->assertStringContainsString('php_flag engine off', $content);
            $this->assertStringContainsString('Require all denied', $content);
        }
    }

    public function test_csp_script_src_uses_nonce_without_unsafe_inline_and_no_external_cdns(): void
    {
        $this->seedCatalog();

        $res = $this->get('/')->assertOk();
        $csp = (string) $res->headers->get('Content-Security-Policy');

        $this->assertMatchesRegularExpression("/script-src\s+'self'\s+'nonce-[A-Za-z0-9+\/=]+'/", $csp);
        $this->assertStringNotContainsString('cdn.jsdelivr.net', $res->getContent());
        $this->assertStringNotContainsString('fonts.googleapis.com', $res->getContent());
        $this->assertStringNotContainsString('fonts.gstatic.com', $res->getContent());
    }

    public function test_all_cookies_are_httponly_without_xsrf_token_cookie(): void
    {
        $this->seedCatalog();

        $res = $this->get('/')->assertOk();
        foreach ($res->headers->getCookies() as $cookie) {
            $this->assertNotSame('XSRF-TOKEN', $cookie->getName());
            $this->assertTrue($cookie->isHttpOnly(), "Cookie {$cookie->getName()} must be HttpOnly");
        }
    }

    public function test_redirect_responses_have_empty_body_preventing_big_redirect(): void
    {
        $res = $this->get('/admin/dashboard');
        $res->assertRedirect(route('login'));
        $this->assertSame('', $res->getContent());
    }

    public function test_invalid_star_and_catalog_filters_resist_boolean_sqli_probing(): void
    {
        [$active] = $this->seedCatalog();
        $customer = $this->createUser('customer', 'cust-sqli@example.com');

        Review::create([
            'product_id'  => $active->id,
            'user_id'     => $customer->id,
            'rating'      => 1,
            'title'       => 'Đánh giá 1 sao thật',
            'comment'     => 'Nội dung kiểm chứng bộ lọc sao hợp lệ.',
            'is_approved' => true,
        ]);
        Review::create([
            'product_id'  => $active->id,
            'user_id'     => $this->createUser('customer', 'cust-sqli2@example.com')->id,
            'rating'      => 5,
            'title'       => 'Đánh giá 5 sao thật',
            'comment'     => 'Sản phẩm chạy rất ổn định.',
            'is_approved' => true,
        ]);

        // Hai payload dò boolean SQLi trên ?star= phải cho kết quả giống hệt nhau (không bị ép thành (int) 1)
        $rTrue = $this->get('/products/' . $active->slug . "?star=" . urlencode("1' AND '1'='1' --"))->assertOk();
        $rFalse = $this->get('/products/' . $active->slug . "?star=" . urlencode("1' AND '1'='2' --"))->assertOk();

        $rTrue->assertSee('Đánh giá 5 sao thật');
        $rFalse->assertSee('Đánh giá 5 sao thật');
        $rTrue->assertDontSee("1' AND", false);

        // Payload SQLi trên ?min= của /products bị bỏ qua thay vì ép thành (float) 1.0
        $catSql = $this->get('/products?min=' . urlencode("1' AND '1'='1' --"))->assertOk();
        $catSql->assertSee($active->name);
    }
}
