# TechStore B2C - E-Commerce Website Selling Tech Gadgets 💻📱🎧

> **Môn học**: Phát triển ứng dụng Web / Đồ án chuyên ngành CNTT  
> **Đề tài**: Development of a B2C E-Commerce Website selling Tech Gadgets (Hệ thống thương mại điện tử B2C chuyên kinh doanh thiết bị công nghệ & phụ kiện cao cấp)  
> **Nhóm thực hiện**: Nhóm 5  
> **Thành viên phụ trách Git & CSDL**: Nguyễn Minh Tự (MSSV: 20232059)  
> **Repository GitHub**: [https://github.com/tungm1204-sudo/tech-store-b2c](https://github.com/tungm1204-sudo/tech-store-b2c)  
> **Live Demo (Render — HTTPS + PostgreSQL)**: [https://techstore-b2c.onrender.com/](https://techstore-b2c.onrender.com/) (Health check: [`/health`](https://techstore-b2c.onrender.com/health))

---

## 👥 Danh Sách Thành Viên & Phân Công Trách Nhiệm

| STT | Thành Viên | Vai Trò | Nhánh Git | Module Phụ Trách Chính |
|:---:|:---|:---|:---|:---|
| **1** | **Nguyễn Minh Tự** | CSDL, Kiến trúc, Review & Analytics | `feature/tu-review-analytics` | Khởi tạo CSDL 16 bảng 3NF, Base Skeleton, Đánh giá sản phẩm (Verified Purchase), Dashboard Admin Doanh thu (Chart.js + CSV Export), AI Gadget Advisor. |
| **2** | **Điền** | Thành viên Backend/Auth | `feature/dien-auth-rbac` | Xác thực người dùng (Auth), Phân quyền RBAC 3 vai trò (`admin`, `staff`, `customer`), Quản lý tài khoản & Sổ địa chỉ giao hàng (`user_addresses`). |
| **3** | **Tuyến** | Thành viên Backend/Catalog | `feature/tuyen-catalog` | Danh mục thiết bị (`categories`), Thương hiệu (`brands`), Sản phẩm & Biến thể RAM/SSD/Màu sắc (`product_variants`), Bộ lọc & Tìm kiếm kỹ thuật. |
| **4** | **Phúc** | Thành viên Backend/Checkout | `feature/phuc-cart-checkout` | Giỏ hàng phiên/database (`carts`, `cart_items`), Áp mã giảm giá (`coupons`), Thanh toán QR Động tự động (VietQR Banking API), Khóa bi quan kho hàng (`lockForUpdate`). |
| **5** | **Trung Anh** | Thành viên Backend/Order | `feature/trunganh-order-rma` | Máy trạng thái đơn hàng 6 bước (`pending` $\rightarrow$ `processing` $\rightarrow$ `shipping` $\rightarrow$ `completed`), Quản lý Đổi trả / Bảo hành (`warranty_requests`), Nhập kho (`stock_receipts`). |

---

## 🛠️ Công Nghệ Sử Dụng

- **Backend**: PHP `8.0.28` / Laravel `9.52.23` (Eloquent ORM, Migration, Seeder, State Machine, Transaction `lockForUpdate`)
- **Database**: MySQL / MariaDB (16 bảng nghiệp vụ chuẩn hóa 3NF + 4 bảng hệ thống Laravel = 20 bảng, Foreign Keys, Indexes, Cascades)
- **Frontend**: Blade Template Engine, Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Chart.js `4.4.4` (self-hosted tại `public/vendor/`, không phụ thuộc CDN ngoài)
- **Thanh toán & Tích hợp**: VietQR động (`img.vietqr.io`), AI Gadget Advisor, RESTful API v1 (`/api/v1/*`)
- **Kiểm thử & Đảm bảo chất lượng** (xem trọn bộ minh chứng tại [docs/testing/TESTING_REPORT.md](docs/testing/TESTING_REPORT.md)):
  - **PHPUnit `9.6.38`**: **65/65 tests PASS (`357 assertions`)** gồm Unit, Models Audit, Integration, Auth/RBAC, Cart/Checkout, Order/RMA và `SecurityAuditTest`
  - **Hiệu năng Apache JMeter `5.6.3`**: Kịch bản [`tests/jmeter/TechStore_LoadTest.jmx`](tests/jmeter/TechStore_LoadTest.jmx) — `150` requests (10 concurrent users × 3 loops), **0.00% lỗi**, `6.32 req/s`
  - **Bảo mật OWASP ZAP `2.17.1`**: Đã gia cố và quét kiểm chứng trên `182` endpoints — **0 High / 0 Medium / 0 Low** ([zap_report_after_fix.html](docs/testing/zap_report_after_fix.html))

---

## 🚀 Hướng Dẫn Cài Đặt Dành Cho Thành Viên (Quickstart)

### 1. Yêu Cầu Môi Trường
- Máy tính đã cài đặt **XAMPP** (Apache + MySQL) hoặc PHP >= 8.1, Composer >= 2.0.
- Khởi động **Apache** và **MySQL** trong XAMPP Control Panel.

### 2. Clone Dự Án Về Máy
Mở PowerShell hoặc Git Bash tại thư mục làm việc (ví dụ `E:\IT\XAMPP\htdocs` hoặc thư mục dự án của bạn):

```bash
git clone https://github.com/tungm1204-sudo/tech-store-b2c.git
cd tech-store-b2c
```

### 3. Cài Đặt Thư Viện PHP & Cấu Hình Môi Trường
```bash
# Cài đặt dependency qua Composer
composer install

# Tạo file môi trường .env từ bản mẫu
copy .env.example .env

# Sinh APP_KEY
php artisan key:generate
```

### 4. Cấu Hình Cơ Sở Dữ Liệu
Mở file `.env` và kiểm tra cấu hình database:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tech_store_db
DB_USERNAME=root
DB_PASSWORD=
```
Tạo database rỗng tên `tech_store_db` trong phpMyAdmin (`http://localhost/phpmyadmin`) hoặc qua MySQL CLI:
```sql
CREATE DATABASE IF NOT EXISTS `tech_store_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Chạy Migration & Nạp Dữ Liệu Mẫu (Seeders)
```bash
php artisan migrate:fresh --seed
```
*(Lệnh này sẽ tự động khởi tạo 16 bảng chuẩn hóa và nạp sẵn 10 tài khoản, 16 sản phẩm công nghệ hot, 18 đơn hàng thực tế và 14 đánh giá)*

### 6. Khởi Chạy Local Server
```bash
php artisan serve
```
Truy cập hệ thống tại: **`http://127.0.0.1:8000`**

---

## 🔑 Tài Khoản Đăng Nhập Mẫu

| Vai Trò | Email | Mật Khẩu | Quyền Hạn |
|:---|:---|:---|:---|
| **Quản trị viên (Admin — Tự)** | `tu@techstore.vn` | `password123` | Toàn quyền Quản trị, Analytics, Duyệt đánh giá, RBAC, Phê duyệt nhập kho |
| **Quản trị viên (Admin Demo)** | `admin@techstore.vn` | `password123` | Toàn quyền hệ thống Quản trị |
| **Nhân viên (Staff Demo)** | `staff@techstore.vn` | `password123` | Xử lý đơn hàng, Thẩm định RMA, Lập phiếu nhập kho |
| **Khách hàng (Customer)** | `customer@techstore.vn` | `password123` | Mua hàng VietQR/COD, Sổ địa chỉ, Đánh giá sản phẩm, Gửi yêu cầu RMA |

> **Đồng bộ CSDL cho thành viên sau khi `git pull`:** Chạy `php artisan migrate:fresh --seed` hoặc import trực tiếp [`database/tech_store_db_backup.sql`](database/tech_store_db_backup.sql) (`80 KB`, đã bao gồm đủ 16 sản phẩm kèm ảnh thật và 20 bảng).

---

## 🌿 Quy Trình Làm Việc Với Git (Git Workflow)

Mỗi thành viên làm việc độc lập trên nhánh (branch) riêng được phân công:

```bash
# 1. Chuyển sang nhánh của mình (Ví dụ bạn Điền):
git checkout feature/dien-auth-rbac

# 2. Kéo code mới nhất từ main về:
git pull origin main

# 3. Tiến hành viết code, sửa giao diện hoặc logic...

# 4. Lưu và commit công việc:
git add .
git commit -m "feat(auth): hoan thien trang dang ky va validator sdt viet nam"

# 5. Đẩy nhánh cá nhân lên GitHub:
git push origin feature/dien-auth-rbac

# 6. Lên GitHub tạo Pull Request (PR) hợp nhất vào nhánh `main` để Người quản trị Repo (Tự) kiểm duyệt (Code Review & Merge).
```

---

## 📂 Cấu Trúc Thư Mục Dự Án Chính

```text
tech-store/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php          # Điền: Đăng nhập/Đăng ký/RBAC
│   │   ├── CatalogController.php       # Tuyến: Danh mục/Sản phẩm/Bộ lọc
│   │   ├── CartController.php          # Phúc: Giỏ hàng/Mã giảm giá
│   │   ├── CheckoutController.php      # Phúc: Thanh toán VietQR & Kho hàng
│   │   ├── OrderController.php         # Trung Anh: Trạng thái Đơn hàng
│   │   ├── RMAController.php           # Trung Anh: Bảo hành / Đổi trả
│   │   ├── ReviewController.php        # Tự: Đánh giá & Verified Purchase
│   │   ├── Admin/AnalyticsController.php # Tự: Dashboard Doanh thu & CSV
│   │   └── Api/V1/...                  # RESTful API cho ứng dụng di động
│   └── Models/                         # 16 Eloquent Models (User, Order, Product...)
├── database/
│   ├── migrations/                     # 16 Files Migration tạo bảng chuẩn hóa 3NF
│   ├── seeders/DatabaseSeeder.php      # Nạp dữ liệu mẫu thực tế (16 ảnh thật)
│   └── tech_store_db_backup.sql        # Bản sao lưu SQL đầy đủ chuẩn utf8mb4
├── public/
│   ├── images/products/                # 16 ảnh thiết bị thật & .htaccess bảo vệ
│   ├── js/app-handlers.js              # Handler sự kiện dùng chung tuân thủ CSP nonce
│   └── vendor/                         # Self-hosted Bootstrap, Icons & Chart.js
├── resources/views/                    # Giao diện Blade Templates hiện đại
│   ├── layouts/app.blade.php           # Layout khách hàng (Responsive Navbar, Cart)
│   ├── layouts/admin.blade.php         # Layout quản trị (Sidebar, Stats)
│   ├── catalog/                        # Giao diện sản phẩm & bộ lọc
│   ├── checkout/                       # Giao diện thanh toán COD & VietQR
│   ├── orders/                         # Quản lý & tra cứu đơn hàng
│   └── admin/                          # Dashboard biểu đồ, đơn hàng, kho, RBAC
├── docs/
│   └── testing/                        # Báo cáo & minh chứng PHPUnit / JMeter / OWASP ZAP
├── tests/
│   ├── Feature/                        # Bộ kiểm thử tích hợp & SecurityAuditTest.php
│   └── jmeter/TechStore_LoadTest.jmx   # Kịch bản kiểm thử tải Apache JMeter 5.6.3
└── DEPLOYMENT_GUIDE.md                 # Hướng dẫn triển khai Local / Hosting
```

---

## 📜 Tài Liệu & Minh Chứng Kiểm Thử

1. **Báo cáo Kiểm thử Tổng hợp (PHPUnit, JMeter, OWASP ZAP):** [`docs/testing/TESTING_REPORT.md`](docs/testing/TESTING_REPORT.md)
2. **Báo cáo Kết quả Quét OWASP ZAP 2.17.1 (0 High/Medium/Low):** [`docs/testing/zap_report_after_fix.html`](docs/testing/zap_report_after_fix.html)
3. **Triển khai thực tế trên Host (Render — Docker + PostgreSQL + HTTPS/HSTS):** [https://techstore-b2c.onrender.com/](https://techstore-b2c.onrender.com/) (xem cấu hình tại [`render.yaml`](render.yaml), [`Dockerfile`](Dockerfile) và [`DEPLOYMENT_GUIDE.md`](DEPLOYMENT_GUIDE.md))

---
*© 2026 Nhóm 5 - Mọi đóng góp xin liên hệ Nguyễn Minh Tự (nguyenminhtu1242005@gmail.com).*
