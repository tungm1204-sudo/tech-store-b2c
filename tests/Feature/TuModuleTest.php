<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Review;

class TuModuleTest extends TestCase
{
    public function test_home_page()
    {
        $res = $this->get('/');
        $res->assertStatus(200);
    }

    public function test_ai_advisor()
    {
        $res = $this->get('/ai-advisor');
        $res->assertStatus(200);
    }

    public function test_review_page()
    {
        $p = Product::first();
        if ($p) {
            $res = $this->get('/products/' . $p->slug . '/reviews');
            $res->assertStatus(200);
        }
    }

    public function test_admin_dashboard()
    {
        $admin = User::where('role', 'admin')->first();
        $res = $this->actingAs($admin)->get('/admin/dashboard');
        $res->assertStatus(200);
    }

    public function test_export_revenue_csv()
    {
        $admin = User::where('role', 'admin')->first();
        $res = $this->actingAs($admin)->get('/admin/reports/export?type=revenue');
        $res->assertStatus(200);
        $res->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_api_products()
    {
        $res = $this->get('/api/v1/products');
        $res->assertStatus(200);
        $res->assertJsonStructure(['status', 'data' => ['data', 'total']]);
    }

    public function test_customer_can_post_review()
    {
        $customer = User::where('role', 'customer')->first();
        $product = Product::first();
        $res = $this->actingAs($customer)->post('/products/' . $product->id . '/reviews', [
            'rating' => 5,
            'title' => 'Sản phẩm quá đỉnh',
            'pros' => 'Màn hình đẹp, pin trâu',
            'cons' => 'Hơi nặng',
            'comment' => 'Dùng thực tế 2 tuần rất mượt mà, đáng đồng tiền bát gạo.',
        ]);
        $res->assertStatus(302);
        $this->assertDatabaseHas('reviews', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'rating' => 5,
        ]);
    }

    public function test_locale_switch_translates_home_page()
    {
        $product = Product::first();
        $admin = User::where('role', 'admin')->first();

        $this->get('/locale/en')->assertStatus(302);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<html lang="en">', false)
            ->assertSee('Genuine Tech.')
            ->assertSee('Explore Products')
            ->assertSee('Featured Categories')
            ->assertSee('0% Installment')
            ->assertSee('Categories');

        $this->get('/products')
            ->assertStatus(200)
            ->assertSee('Tech Gadgets Catalog')
            ->assertSee('Advanced Filters')
            ->assertSee('Apply Filters');

        if ($product) {
            $this->get('/products/' . $product->slug)
                ->assertStatus(200)
                ->assertSee('Add to Cart')
                ->assertSee('Technical Specifications');
        }

        $this->get('/ai-advisor')
            ->assertStatus(200)
            ->assertSee('Smart Spec & Needs Compatibility Scoring')
            ->assertSee('Analyze & Recommend Now');

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Welcome Back')
            ->assertSee('Sign In to TechStore');

        $this->get('/cart')
            ->assertStatus(200)
            ->assertSee('Your Shopping Cart')
            ->assertSee('Continue Shopping');

        if ($admin) {
            $this->actingAs($admin)->get('/admin/dashboard')
                ->assertStatus(200)
                ->assertSee('<html lang="en">', false)
                ->assertSee('Revenue &amp; Operations Analytics', false)
                ->assertSee('Gross Valid Revenue')
                ->assertSee('Revenue (VND)')
                ->assertSee('Order Management')
                ->assertSee('Low Stock Alerts');
        }

        $this->get('/locale/vi')->assertStatus(302);
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<html lang="vi">', false)
            ->assertSee('Công nghệ chính hãng.')
            ->assertSee('Khám phá sản phẩm')
            ->assertSee('Danh mục nổi bật')
            ->assertSee('Trả góp 0%');
    }

    public function test_case_insensitive_search_and_admin_edit_routes()
    {
        $this->assertContains(ts_like_operator(), ['like', 'ilike']);

        $this->get('/products?q=macbook')
            ->assertStatus(200)
            ->assertSee('MacBook');

        $this->get('/products?q=iphone')
            ->assertStatus(200)
            ->assertSee('iPhone');

        $this->get('/api/v1/products?q=macbook')
            ->assertStatus(200)
            ->assertSee('MacBook');

        $admin = User::where('role', 'admin')->first();
        $brand = \App\Models\Brand::first();
        $category = \App\Models\Category::first();
        $product = Product::first();
        $coupon = \App\Models\Coupon::first();

        foreach (['vi', 'en'] as $loc) {
            $this->actingAs($admin)->get('/locale/' . $loc)->assertStatus(302);
            if ($brand) {
                $this->actingAs($admin)->get('/admin/brands/' . $brand->id . '/edit')->assertStatus(200);
            }
            if ($category) {
                $this->actingAs($admin)->get('/admin/categories/' . $category->id . '/edit')->assertStatus(200);
            }
            if ($product) {
                $this->actingAs($admin)->get('/admin/products/' . $product->id . '/edit')->assertStatus(200);
            }
            if ($coupon) {
                $this->actingAs($admin)->get('/admin/coupons/' . $coupon->id . '/edit')->assertStatus(200);
            }
        }
    }
}
