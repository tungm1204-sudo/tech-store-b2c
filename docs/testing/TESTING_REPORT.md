# Báo Cáo Kiểm Thử Hệ Thống — TechStore B2C

> **Dự án:** Development of a B2C E-Commerce Website selling Tech Gadgets (`tech-store`)  
> **Môi trường kiểm thử:** PHP `8.0.28` · Laravel `9.52.23` · MySQL (`tech_store_db`, 20 bảng) · Apache JMeter `5.6.3` · OWASP ZAP  
> **URL mục tiêu:** `http://127.0.0.1:8000`  
> **Thư mục minh chứng:** `docs/testing/`

---

## 1. Kiểm thử Chức năng, Tích hợp & Bảo mật Tự động (PHPUnit 9.6.38)

Toàn bộ các phân hệ của 5 thành viên (Auth & RBAC, Catalog & Filter, Cart & Checkout VietQR/COD, Orders & RMA/Stock, Reviews & Analytics & REST API) được kiểm thử hồi quy tự động bằng PHPUnit (`vendor/bin/phpunit --testdox`).

- **Kết quả tổng thể:** **65/65 tests PASS (`357 assertions`, 0 failed, 0 skipped)**
- **Bằng chứng log đầy đủ:** [phpunit_output.txt](phpunit_output.txt)
- **Bộ test bảo mật chuyên biệt:** [`tests/Feature/SecurityAuditTest.php`](../../tests/Feature/SecurityAuditTest.php)

| Bộ Test (Test Suite) | Số test | Trạng thái | Phạm vi kiểm chứng chính |
| :--- | :---: | :---: | :--- |
| `Tests\Unit\ExampleTest` | 1 | PASS | Unit baseline |
| `Tests\Unit\ModelsAuditTest` | 2 | PASS | Truy vấn toàn bộ 16 Eloquent Models & toàn vẹn quan hệ |
| `Tests\Feature\AuthRbacAndIntegrationTest` | 7 | PASS | Đăng ký ép role `customer`, khóa tài khoản, reset password SHA-256 dùng 1 lần, Address Book chống IDOR, RBAC Admin, tích hợp Cart + Order cancel |
| `Tests\Feature\CartCheckoutTest` | 23 | PASS | Giỏ hàng session/DB, gộp giỏ khi login, biến thể & tồn kho, coupon, COD/QR checkout, `lockForUpdate`, chống hủy hoàn kho lặp |
| `Tests\Feature\ExampleTest` | 1 | PASS | Phản hồi ứng dụng `/` |
| `Tests\Feature\OrderReviewFlowTest` | 6 | PASS | Quy trình duyệt đơn COD/QR 6 trạng thái, chặn xác nhận đơn QR chưa thanh toán, từ chối hoàn kho, chặn Customer vào màn hình Staff |
| `Tests\Feature\SecurityAuditTest` | 18 | PASS | Ẩn API footer, xác thực API `/stats` & chống IDOR `/orders`, tắt `/dev/*`, CSP `nonce` không `unsafe-eval`/`unsafe-inline`, Cookie `HttpOnly` (không `XSRF-TOKEN`), `302` thân rỗng, chống Boolean SQLi `?star=`/`?min=`, chống CSV Formula Injection, XSS escaping, Login lockout 5 lần, `.htaccess` chặn PHP thư mục upload |
| `Tests\Feature\TuModuleTest` | 7 | PASS | Trang chủ, AI Advisor, Reviews, Admin Dashboard, Xuất CSV, API Products, Gửi đánh giá |
| **Tổng cộng** | **65** | **100% PASS** | **357 assertions** |

---

## 2. Kiểm thử Hiệu năng & Chịu tải (Apache JMeter 5.6.3)

Thực hiện bằng **Apache JMeter 5.6.3** (chế độ Non-GUI trên Java 17) với kịch bản [`tests/jmeter/TechStore_LoadTest.jmx`](../../tests/jmeter/TechStore_LoadTest.jmx) gồm **10 người dùng đồng thời (Thread Group = 10, Ramp-up = 5s, Loop = 3)** mô phỏng **30 phiên duyệt web trọn vẹn (150 HTTP requests)** vào server dev đơn luồng `php -S 127.0.0.1:8000 -t public server.php` kèm Think Time `150ms` và Response Assertion HTTP `200`.

- **Bằng chứng số liệu gốc:** [jmeter_statistics.json](jmeter_statistics.json)
- **File kịch bản JMeter (.jmx):** [`tests/jmeter/TechStore_LoadTest.jmx`](../../tests/jmeter/TechStore_LoadTest.jmx)

| Endpoint / Kịch bản | Samples | Error % | Mean (ms) | Median (ms) | P90 (ms) | P95 (ms) | Min–Max (ms) | Throughput (req/s) |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| `01 - Trang chu (/)` | 30 | **0.0%** | 1122.33 | 1285.5 | 1430.6 | 1569.85 | 188 – 1577 | 1.44 |
| `02 - Danh muc Laptop (/products?category=laptop)` | 30 | **0.0%** | 1166.53 | 1340.5 | 1480.4 | 1540.1 | 209 – 1583 | 1.41 |
| `03 - Chi tiet san pham (/products/macbook-pro-14-m3-pro)` | 30 | **0.0%** | 1209.50 | 1369.0 | 1559.7 | 1569.95 | 346 – 1576 | 1.38 |
| `04 - Tro ly AI (/ai-advisor)` | 30 | **0.0%** | 1190.33 | 1337.0 | 1550.5 | 1583.9 | 512 – 1618 | 1.37 |
| `05 - REST API v1 (/api/v1/products)` | 30 | **0.0%** | 1116.77 | 1290.5 | 1499.2 | 1541.6 | 278 – 1557 | 1.39 |
| **Tổng (Total)** | **150** | **0.0%** | **1161.09** | **1316.5** | **1511.0** | **1559.25** | **188 – 1618** | **6.32 req/s** |

**Nhận xét:** Tỷ lệ lỗi **0.00%** trên toàn bộ 150 request. Thời gian đáp ứng trung bình ~1.16s đến từ đặc thù PHP built-in server đơn luồng tại localhost khi xử lý 10 luồng đồng thời; khi chạy đa luồng trên Apache/Nginx production kèm OPcache, throughput sẽ cao hơn đáng kể.

---

## 3. Kiểm thử Bảo mật Động với OWASP ZAP (DAST)

### 3.1. Kết quả quét OWASP ZAP lần 1 (Trước khi khắc phục)

Công cụ OWASP ZAP (Spider + Ajax Spider + Active Scan trên `http://127.0.0.1:8000`) phát hiện tổng cộng **11 nhóm Alerts** (gồm **1 High**, **3 Medium**, **4 Low**, **3 Informational**):

![OWASP ZAP Alerts - Trước khi khắc phục](screenshots/zap_alerts_before_fix.png)

### 3.2. Phân tích chi tiết từng Alert & Biện pháp khắc phục trong mã nguồn

Trước và sau khi chạy OWASP ZAP, nhóm đã thực hiện 3 đợt gia cố bảo mật (commits `be94ffb`, `56bc479`, `4259cf9`) bao gồm cả việc khóa API bị lộ ở footer (`/api/v1/stats`, `/api/v1/orders/{code}`), khóa backdoor `/dev/*`, bảo vệ file upload bằng `.htaccess` và xử lý trực tiếp toàn bộ cảnh báo từ OWASP ZAP dưới đây:

| STT | Mức độ | Cảnh báo OWASP ZAP (Lần quét 1) | Chi tiết phát hiện / Nguyên nhân | Biện pháp khắc phục đã triển khai (Code) | Trạng thái |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | **High** | **SQL Injection (6)** (`CWE-89`, Active 40018) | Query `GET /products/airpods-pro-2-usbc?star=1' AND '1'='1' --` bị ép kiểu `(int)` trong PHP và phản hồi lại query string qua `withQueryString()`, khiến ZAP nhận nhầm Boolean SQLi. | Chỉ chấp nhận `'1'..'5'` cho tham số `star` tại `app/Services/ReviewService.php` & `resources/views/reviews/_section.blade.php`; kiểm tra `is_numeric` (`min`/`max`) và `ctype_digit` (`brand`) tại `app/Http/Controllers/CatalogController.php`; thay `withQueryString()` bằng `appends(...)` chỉ giữ tham số hợp lệ. | **Đã khắc phục** (`?star=1' AND '1'='1'` và `'1'='2'` trả độ dài trang y hệt) |
| 2 | **Medium** | **CSP: script-src unsafe-inline (Systemic)** | Chính sách CSP trước đây còn dùng `'unsafe-inline'` để chạy 11 đoạn `<script>` và 17 handler inline. | Sinh `cspNonce` ngẫu nhiên mỗi request trong `SecurityHeadersMiddleware.php`, đổi CSP sang `script-src 'self' 'nonce-...'`, gắn `nonce="{{ $cspNonce ?? '' }}"` cho toàn bộ 11 `<script>` và gom 17 handler (`onclick`/`onchange`/`onsubmit`) sang file tách biệt `public/js/app-handlers.js`. | **Đã khắc phục** |
| 3 | **Medium** | **CSP: style-src unsafe-inline (Systemic)** | Bootstrap 5 & một số thuộc tính `style="..."` nội tuyến dùng CSS inline. | Thu hẹp `style-src` chỉ còn `'self' 'unsafe-inline'` (đã bỏ toàn bộ CDN CSS ngoài). Khả năng khai thác JS đã bị chặn hoàn toàn bởi `script-src 'self' 'nonce-...'` và `object-src 'none'`. | **Đã giảm thiểu** (chỉ giữ `'self' 'unsafe-inline'`) |
| 4 | **Medium** | **Sub Resource Integrity Attribute Missing (Systemic)** | Nhúng Bootstrap, Bootstrap Icons, Chart.js từ `cdn.jsdelivr.net` và Google Fonts từ `fonts.googleapis.com` không có SRI hash. | **Self-host 100%** Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Chart.js `4.4.4` về `public/vendor/` và gỡ Google Fonts ngoài tại `resources/views/layouts/app.blade.php` & `admin.blade.php`. | **Đã khắc phục** (0 tài nguyên JS/CSS ngoài) |
| 5 | **Low** | **Cross-Domain JavaScript Source File Inclusion (Systemic)** | Tải thư viện JS từ domain ngoài `cdn.jsdelivr.net`. | Chuyển toàn bộ file JS sang cùng origin `'self'` trong `public/vendor/` và `public/js/`. | **Đã khắc phục** |
| 6 | **Low** | **Cookie No HttpOnly Flag (Systemic)** | Cookie mặc định `XSRF-TOKEN` của Laravel không bật `HttpOnly` để JS phía client đọc. | Tắt xuất cookie `XSRF-TOKEN` (`protected $addHttpCookie = false;`) trong `app/Http/Middleware/VerifyCsrfToken.php`; CSRF vẫn được bảo vệ bằng `@csrf` + `<meta name="csrf-token">`. Session cookie có đủ `HttpOnly` & `SameSite=Lax` + mã hóa (`encrypt => true`). | **Đã khắc phục** |
| 7 | **Low** | **Big Redirect Detected (Potential Sensitive Information Leak) (8)** | Trang redirect `302` của Laravel tự sinh thân HTML dài (`Redirecting to...`). | Làm rỗng thân phản hồi mọi `RedirectResponse` (`$response->setContent('')`) trong `SecurityHeadersMiddleware.php` (`302` trả `Content-Length: 0`). | **Đã khắc phục** |
| 8 | **Low** | **X-Content-Type-Options Header Missing (Systemic)** | PHP built-in server trả file tĩnh trực tiếp (`return false;`) bỏ qua Laravel middleware nên thiếu `nosniff`. | Cập nhật `server.php` và `public/.htaccess` để mọi file tĩnh đều có `X-Content-Type-Options: nosniff`, `Cross-Origin-Resource-Policy: same-origin` và gỡ `X-Powered-By`. | **Đã khắc phục** |
| 9 | **Info** | **Authentication Request Identified** | ZAP nhận diện luồng đăng nhập `/login` (bình thường). | Đã gắn `throttle:10,1,auth_login` + khóa brute-force 60s sau 5 lần nhập sai (`RateLimiter`) tại `AuthController.php`. | **Ghi nhận** (đã bảo vệ brute-force) |
| 10 | **Info** | **Session Management Response Identified (149)** | ZAP nhận diện cookie phiên `techstore_b2c_session` (bình thường). | Cookie được mã hóa AES-256 (`SESSION_ENCRYPT=true`), `HttpOnly`, `SameSite=Lax`, regenerate session ID khi login/đổi mật khẩu. | **Ghi nhận** (đã bảo vệ session) |
| 11 | **Info** | **User Controllable HTML Element Attribute (Potential XSS) (69)** | ZAP đánh dấu các thuộc tính HTML có giá trị lấy từ query tìm kiếm/bộ lọc (VD: `value="{{ request('q') }}"`). | Toàn bộ đầu ra đều đi qua auto-escape `{{ }}` của Blade Template kết hợp CSP `script-src 'self' 'nonce-...'` nên không thể tiêm XSS. | **Ghi nhận** (đã escape XSS) |

### 3.3. Kết quả quét lại OWASP ZAP (Sau khi khắc phục — Sạch 0 High / 0 Medium / 0 Low)

- **Công cụ & Phiên bản:** OWASP ZAP `2.17.1` (ZAP by Checkmarx Scanning Report)
- **Thời điểm quét lại:** `Thu 3 Dec 2026, 09:21:32` trên `http://127.0.0.1:8000` (sau commit `4259cf9`)
- **Phạm vi:** `182` endpoints được quét; bao gồm toàn bộ mức rủi ro (`High, Medium, Low, Informational`, không loại trừ mức nào — `Excluded: None`)
- **Báo cáo HTML gốc xuất trực tiếp từ ZAP:** [zap_report_after_fix.html](zap_report_after_fix.html)

| Mức độ rủi ro | Trước khi khắc phục (Lần 1) | Sau khi khắc phục (Lần 2) | Kết quả |
| :--- | :---: | :---: | :--- |
| **High** | `1` nhóm *(SQL Injection — 6 vị trí)* | **`0` (0.0%)** | Sạch hoàn toàn |
| **Medium** | `3` nhóm *(CSP script/style unsafe-inline, SRI Missing)* | **`0` (0.0%)** | Sạch hoàn toàn |
| **Low** | `4` nhóm *(Cross-Domain JS, Cookie No HttpOnly, Big Redirect, nosniff)* | **`0` (0.0%)** | Sạch hoàn toàn |
| **Informational** | `3` nhóm | `5` nhóm *(100% — chỉ báo thông tin)* | Không có lỗ hổng bảo mật |

**Chi tiết 5 mục Informational còn lại ở lần quét sau khi sửa:**
1. `Authentication Request Identified` (1) — nhận diện form đăng nhập `/login` (đã khóa brute-force 5 lần / 60s).
2. `Information Disclosure - Suspicious Comments` (1) — kích hoạt trên trang lỗi debug `405 Method Not Allowed` (`GET /cart/items`) do môi trường local đang để `APP_DEBUG=true` (Laravel Ignition UI chứa chữ `TODO` trong bundle JS); tự động biến mất khi chuyển `APP_DEBUG=false` ở Production.
3. `Modern Web Application` (1) — nhận diện ứng dụng web hiện đại (bình thường).
4. `Session Management Response Identified` (149) — nhận diện session cookie đã mã hóa + `HttpOnly` + `SameSite=Lax`.
5. `User Controllable HTML Element Attribute (Potential XSS)` (69) — nhận diện thuộc tính HTML phản hồi query tìm kiếm (đã escape XSS hoàn toàn qua Blade `{{ }}` và CSP `script-src 'self' 'nonce-...'`).

---

## 4. Đánh giá Thư viện Phụ thuộc (`composer audit`)

Kiểm tra khóa thư viện `composer.lock` bằng lệnh `composer audit` ghi nhận **29 advisory** trên 8 package nền (`1` critical, `6` high, `7` medium, `7` low, `8` unspecified — thuộc `laravel/framework` và các gói `symfony/*`).

- **Nguyên nhân:** Môi trường đồ án sử dụng XAMPP **PHP `8.0.28`** + **Laravel `9.52.23`** (hai nhánh này đã kết thúc vòng đời hỗ trợ vá bảo mật chính thức). Ở tầng ứng dụng, hệ thống sử dụng Sanctum + Session mã hóa thay vì `TokenGuard` truyền thống nên không kích hoạt lỗ hổng token bypass.
- **Khuyến nghị triển khai Production:** Nâng cấp server lên **PHP 8.2+** và framework lên **Laravel 11/12**, bật HTTPS (`SESSION_SECURE_COOKIE=true`, `HSTS`) và đặt `APP_ENV=production`, `APP_DEBUG=false` trong `.env`.
