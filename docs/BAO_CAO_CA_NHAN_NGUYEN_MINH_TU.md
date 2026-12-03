# Báo Cáo Tổng Kết Công Việc Cá Nhân — Đồ Án TechStore B2C

---

## I. Thông tin chung

| Mục | Thông tin |
| :--- | :--- |
| **Họ và tên** | Nguyễn Minh Tự |
| **Mã số sinh viên** | `20232059` |
| **Vai trò** | **Thành viên Nhóm 5** |
| **Tên đề tài** | *Development of a B2C E-Commerce Website selling Tech Gadgets (`TechStore B2C`)* |
| **Repository GitHub** | `https://github.com/tungm1204-sudo/tech-store-b2c` (nhánh chính: `main`) |
| **Môi trường kỹ thuật** | PHP `8.0.28`, Laravel `9.52.23`, MySQL/MariaDB (`tech_store_db`), Apache JMeter `5.6.3`, OWASP ZAP `2.17.1` |

---

## II. Tóm tắt phạm vi công việc cá nhân đã đảm nhận

Trong dự án nhóm 5 thành viên **TechStore B2C**, cá nhân em đảm nhận 7 nhóm công việc xuyên suốt từ khởi tạo nền tảng đến hoàn thiện bảo mật và kiểm thử phát hành:

1. **Khởi tạo nền tảng kiến trúc, CSDL 3NF & quy hoạch Git nhóm**
2. **Phát triển trọn vẹn Phân hệ 5:** Đánh giá & Bình luận (*Verified Purchase*), Dashboard Thống kê Doanh thu + Xuất CSV, AI Gadget Advisor và RESTful API v1
3. **Hỗ trợ thiết kế & hoàn thiện giao diện Phân hệ Auth / RBAC / Hồ sơ** *(hỗ trợ phần việc của thành viên Điền)*
4. **Kiểm duyệt mã nguồn, xử lý xung đột & ghép nối 5 nhánh thành viên vào `main`**
5. **Hoàn thiện dữ liệu sản phẩm (16 ảnh thật), cổng thanh toán VietQR & nâng cấp giao diện Storefront/Admin**
6. **Gia cố bảo mật OWASP Top 10 & khắc phục 100% cảnh báo OWASP ZAP (Level-2)**
7. **Kiểm thử toàn diện (PHPUnit + JMeter 5.6.3 + OWASP ZAP 2.17.1) & chuẩn hóa tài liệu minh chứng**

---

## III. Chi tiết từng mảng công việc & Minh chứng kỹ thuật

### 1. Thiết kế nền tảng CSDL 3NF, Models, Seeders & Dữ liệu sản phẩm
- Xây dựng bộ Migrations & 16 Eloquent Models chuẩn hóa 3NF (tổng 20 bảng gồm bảng hệ thống Laravel), khai báo đầy đủ khóa ngoại và quan hệ Eloquent.
- Xây dựng [`database/seeders/DatabaseSeeder.php`](../database/seeders/DatabaseSeeder.php) nạp 11 tài khoản (gồm đủ 3 vai trò `admin`, `staff`, `customer`), 4 danh mục (`Điện thoại`, `Laptop`, `Tablet`, `Phụ kiện`), 9 thương hiệu (bổ sung `Keychron` cho sản phẩm `ACC-KEY-Q1PRO`), 16 sản phẩm công nghệ kèm biến thể cấu hình, đơn hàng mẫu và đánh giá thực tế.
- Thay thế toàn bộ 16 hình ảnh SVG dạng chữ ban đầu bằng **16 ảnh thiết bị thật** lưu tại `public/images/products/` (`.jpg`/`.png`).
- Làm mới bản sao lưu [`database/tech_store_db_backup.sql`](../database/tech_store_db_backup.sql) chuẩn `utf8mb4` (`80.407 bytes`, 20 bảng, đã kiểm thử import lại sạch) phục vụ cả 2 cách cài đặt (`migrate:fresh --seed` và phpMyAdmin) — *(commit `7ff3738`)*.

### 2. Phân hệ nghiệp vụ phụ trách: Đánh giá, Analytics, AI Advisor & REST API v1
- **Hệ thống Đánh giá & Bình luận (`ReviewController`, `AdminReviewController`, `ReviewService`):**
  - Tự động xác minh người mua thật dựa trên đơn hàng đã giao thành công (`delivered`) để gắn huy hiệu **"Đã mua hàng" (*Verified Purchase*)**.
  - Cho phép lọc đánh giá theo số sao (`1★–5★`), lọc theo người đã mua, phản hồi chính thức từ Admin/Staff, ẩn/hiện kiểm duyệt và xóa bình luận theo quyền sở hữu.
  - Tự viết view [`resources/views/reviews/_section.blade.php`](../resources/views/reviews/_section.blade.php), [`reviews/index.blade.php`](../resources/views/reviews/index.blade.php) và [`admin/reviews/index.blade.php`](../resources/views/admin/reviews/index.blade.php).
- **Dashboard Thống kê Doanh thu & Xuất Báo cáo CSV (`AdminAnalyticsController`):**
  - Thiết kế màn hình [`resources/views/admin/dashboard.blade.php`](../resources/views/admin/dashboard.blade.php) trực quan với 5 biểu đồ **Chart.js `4.4.4`** (xu hướng doanh thu & đơn theo ngày/tháng/năm, tỷ trọng danh mục, top sản phẩm bán chạy, phân bố 6 trạng thái đơn, phổ điểm đánh giá) kèm cảnh báo tồn kho thấp.
  - Tính năng xuất 3 loại báo cáo CSV (`revenue`, `inventory`, `reviews`) hỗ trợ UTF-8 BOM cho Excel và hàm `sanitizeCsvCell()` chống **CSV Formula Injection**.
- **Trợ lý AI Tư vấn Thiết bị (`AiAdvisorController`, `AiAdvisorService`):**
  - Đánh giá cấu hình dựa trên danh mục, ngân sách, nhu cầu sử dụng (`Văn phòng`, `Đồ họa`, `Gaming`) và thương hiệu ưu tiên để gợi ý Top sản phẩm phù hợp.
- **RESTful JSON API v1 (`TechStoreApiController`, `routes/api.php`):**
  - Xây dựng các endpoint: `GET /api/v1/products`, `GET /api/v1/products/{slug}`, `POST /api/v1/ai-advisor/recommend`, `GET /api/v1/stats` (yêu cầu Sanctum + `role:staff,admin`) và `GET /api/v1/orders/{orderCode}` (yêu cầu Sanctum + kiểm tra quyền sở hữu chống IDOR) — *(commits `c8151ce`, `e5a60ed`)*.

### 3. Hỗ trợ thiết kế & hoàn thiện UI Phân hệ Auth / RBAC / Hồ sơ
- Hỗ trợ thiết kế lại toàn bộ 6 màn hình giao diện cho phân hệ của thành viên Điền trên nhánh `feature/dien-auth-rbac`:
  - `auth/login.blade.php`, `auth/register.blade.php`, `auth/forgot-password.blade.php`, `auth/reset-password.blade.php`, `profile/index.blade.php` (Sổ địa chỉ CRUD) và `admin/users/index.blade.php` (Quản trị tài khoản & phân quyền RBAC).
- Gỡ bỏ khung đăng nhập nhanh kiểm thử trên UI chính thức, tách riêng prefix `throttle` cho từng endpoint xác thực (`auth_login`, `auth_register`, `auth_forgot`, `auth_reset`) tránh xung đột giới hạn truy cập — *(commits `c632d8a`, `38b62fb`, `ea5329a`)*.

### 4. Thiết kế lại Giao diện Chung (Admin Portal & Storefront) + Hoàn thiện VietQR
- **Layout Admin Portal ([`layouts/admin.blade.php`](../resources/views/layouts/admin.blade.php)):** Sidebar Slate-Navy cố định, menu Mobile Offcanvas, Topbar hiển thị vai trò, chuẩn hóa toàn bộ bảng quản trị sang `.card.kpi-card`, sửa tràn ngang mobile `.min-w-0` và sửa tương phản badge theo chuẩn WCAG — *(commits `4cae2b0`, `24679cb`)*.
- **Giao diện Storefront ([`layouts/app.blade.php`](../resources/views/layouts/app.blade.php), [`home.blade.php`](../resources/views/home.blade.php), `catalog/`):**
  - Thiết kế Bento Grid Hero, 4 trụ cột cam kết dịch vụ, dải bộ lọc thương hiệu, card sản phẩm đồng bộ (`ts-product-card`), thang tiến trình đơn hàng 6 bước (`ts-stepper`).
  - Khắc phục triệt để lỗi tràn chữ tại card `Deal Sốc`, tinh chỉnh tiêu đề 2 dòng và 2 nút CTA thẳng hàng trên đa độ phân giải (`1280×800`, `1440×900`, `390×844`) — *(commits `c5e170b`, `531193b`)*.
- **Hoàn thiện Thanh toán VietQR:** Bổ sung `VietQrService::bankDetails()` và thiết kế lại [`checkout/payment.blade.php`](../resources/views/checkout/payment.blade.php) với mã QR động tải từ `img.vietqr.io`, bảng thông tin chuyển khoản kèm nút sao chép nhanh 1 chạm, đồng hồ đếm ngược 15 phút và cơ chế polling 5 giây kiểm tra trạng thái thanh toán.

### 5. Kiểm duyệt & Ghép nối 5 nhánh thành viên vào `main`
- Rà soát từng Pull Request trước khi merge và xử lý các lỗi tích hợp phát sinh *(commits `a0bb696` → `5932414`)*:
  - Khôi phục phần routes của Phân hệ 5 và file cấu hình `phpunit.xml`, `CartCheckoutTest.php` bị ghi đè trong PR #4; sửa layout từ `layouts.ops` về `layouts.admin` ở màn hình chi tiết đơn hàng Admin.
  - Kiểm tra PR #5 (VietQR polling) và tách truy vấn từ View về `HomeController` cho PR #6, sửa link danh mục và gỡ liên kết hỏng.
  - Bổ sung `$casts` kiểu `integer` trong Model `Product` giúp bộ test `OrderReviewFlowTest` chạy chuẩn xác trên PHP 8.0 SQLite PDO.

### 6. Gia cố Bảo mật Chuyên sâu (OWASP Top 10 & Xử lý triệt để OWASP ZAP)
Áp dụng kiến thức chuẩn OWASP Top 10 & Laravel Security để rà soát và khóa chặt toàn bộ bề mặt tấn công *(commits `be94ffb`, `56bc479`, `4259cf9`)*:
- **Kiểm soát truy cập & Chống leo thang / IDOR:**
  - Gỡ 2 đường dẫn `/api/v1/products` và `/api/v1/stats` bị lộ ở footer; gắn `auth:sanctum` + RBAC `role:staff,admin` cho `/api/v1/stats` và xác thực chủ đơn cho `/api/v1/orders/{orderCode}`.
  - Chuẩn hóa phản hồi JSON `401`/`403` cho toàn bộ API (`Handler::shouldReturnJson`, `Authenticate`, `RoleMiddleware`).
  - Vô hiệu hóa mặc định backdoor `/dev/login-as/{role}` và `/dev/shop` (`ENABLE_DEV_LOGIN=false`).
- **Chống tấn công Brute-force, Injection & Lộ dữ liệu:**
  - Áp dụng `RateLimiter` khóa đăng nhập **60 giây sau 5 lần sai** theo cặp `email + IP`; giới hạn tốc độ (`throttle`) các endpoint nhạy cảm (`cart.coupon.apply`, `profile.password`, `warranties.store`, `reviews.store`, `ai-advisor/recommend`).
  - Chặn **SQL Injection** trên `?star=` (`ReviewService`) và `?min=`, `?max=`, `?brand=` (`CatalogController`), thay `withQueryString()` bằng `appends()` chỉ giữ tham số an toàn.
  - Chặn **CSV Formula Injection** khi xuất báo cáo Excel, kiểm tra MIME khi upload ảnh, chặn thực thi PHP/CGI trong `public/images/.htaccess` và `storage/app/public/.htaccess`.
- **Chống XSS, CSRF & Tăng cường HTTP Security Headers (đáp ứng chuẩn OWASP ZAP):**
  - Sinh **CSP Nonce** ngẫu nhiên mỗi request trong [`SecurityHeadersMiddleware.php`](../app/Http/Middleware/SecurityHeadersMiddleware.php) (`script-src 'self' 'nonce-...'`, bỏ hoàn toàn `unsafe-eval` và `unsafe-inline` trên script).
  - Tách 17 inline HTML handler (`onclick`/`onchange`/`onsubmit`) thành [`public/js/app-handlers.js`](../public/js/app-handlers.js) dùng `data-confirm` / `data-auto-submit`.
  - **Self-host 100%** Bootstrap `5.3.3`, Bootstrap Icons `1.11.3` và Chart.js `4.4.4` tại `public/vendor/` (loại bỏ hoàn toàn tài nguyên JS/CSS/font từ CDN ngoài & cảnh báo thiếu SRI).
  - Tắt xuất cookie `XSRF-TOKEN` không HttpOnly (`VerifyCsrfToken::$addHttpCookie = false`), bật mã hóa session AES-256 (`SESSION_ENCRYPT=true`), làm rỗng thân `302 Redirect`, bổ sung `X-Content-Type-Options: nosniff` cho cả file tĩnh qua [`server.php`](../server.php) & [`public/.htaccess`](../public/.htaccess), thêm `COOP`, `CORP`, `Permissions-Policy` và `Cache-Control: no-store` cho khu vực Admin/tài chính.

---

## IV. Tổng hợp kết quả Kiểm thử & Minh chứng đã đạt được

| Hạng mục kiểm thử | Công cụ | Kết quả xác thực | Tệp minh chứng trên GitHub |
| :--- | :--- | :--- | :--- |
| **Unit, Tích hợp & Bảo mật tự động** | PHPUnit `9.6.38` | **65/65 tests PASS (`357 assertions`)** — gồm 18 test bảo mật trong `SecurityAuditTest` | [`phpunit_output.txt`](testing/phpunit_output.txt), [`SecurityAuditTest.php`](../tests/Feature/SecurityAuditTest.php) |
| **Kiểm thử Chịu tải (Load Test)** | Apache JMeter `5.6.3` | **150 requests (10 users × 3 loops) · 0.00% Error** · Mean `1161.09ms` · `6.32 req/s` | [`TechStore_LoadTest.jmx`](../tests/jmeter/TechStore_LoadTest.jmx), [`jmeter_statistics.json`](testing/jmeter_statistics.json) |
| **Kiểm thử Bảo mật Động (DAST)** | OWASP ZAP `2.17.1` | Quét `182` endpoints — giảm từ `1 High / 3 Medium / 4 Low` xuống **`0 High / 0 Medium / 0 Low`** (`5` Informational) | [`zap_alerts_before_fix.png`](testing/screenshots/zap_alerts_before_fix.png), [`zap_report_after_fix.html`](testing/zap_report_after_fix.html) |
| **Báo cáo Kiểm thử Tổng hợp** | Markdown | Trình bày chi tiết bảng đối chiếu Trước/Sau từng lỗ hổng để nhóm dùng trực tiếp viết báo cáo | [`docs/testing/TESTING_REPORT.md`](testing/TESTING_REPORT.md) |

---

## V. Hạn chế còn tồn tại & Hướng phát triển

1. **Vòng đời thư viện nền (theo `composer audit`):** Môi trường đồ án sử dụng **PHP `8.0.28` + Laravel `9.52.23`** (cả 2 nhánh đã hết vòng đời hỗ trợ vá bảo mật chính thức nên `composer audit` ghi nhận 29 advisory mức nền ở `laravel/framework` và `symfony/*`). Nếu triển khai ra môi trường Production thực tế cần nâng cấp lên **PHP 8.2+ và Laravel 11/12**.
2. **Hiệu năng Web Server & Tích hợp ngân hàng:** Môi trường đo JMeter tại local dùng `php -S 127.0.0.1:8000` (đơn luồng); khi triển khai thật cần chạy **Apache/Nginx đa luồng + PHP-FPM + OPcache**, đặt `APP_ENV=production` / `APP_DEBUG=false` kèm HTTPS, và kết nối Webhook ngân hàng có chữ ký HMAC cho cổng thanh toán VietQR thay cho chế độ demo local.
