<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TechStore B2C - Cửa hàng Thiết bị Công nghệ Chính hãng')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ts-navy: #0b1220;
            --ts-blue: #2563eb;
            --ts-primary: #2563eb;
            --ts-accent: #0ea5e9;
            --ts-price: #e11d48;
            --ts-bg: #f5f7fb;
            --ts-surface: #ffffff;
            --ts-border: #e2e8f0;
        }
        body {
            background-color: var(--ts-bg);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #0f172a;
        }
        h1, h2, h3, h4, h5, h6, .ts-display-font {
            font-family: 'Plus Jakarta Sans', 'Inter', 'Segoe UI', system-ui, sans-serif;
        }
        .ts-tabular {
            font-variant-numeric: tabular-nums;
        }
        .min-w-0 {
            min-width: 0 !important;
        }
        .ts-topbar {
            background: #020617;
            color: #cbd5e1;
            font-size: 0.8rem;
        }
        .ts-navbar {
            background: rgba(11, 18, 32, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        }
        .ts-nav-search .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.25);
            color: #ffffff;
            border-radius: 999px 0 0 999px;
            padding-left: 16px;
        }
        .ts-nav-search .form-control:focus {
            background: rgba(255, 255, 255, 0.14);
            border-color: #38bdf8;
            box-shadow: none;
            color: #ffffff;
        }
        .ts-nav-search .btn {
            border-radius: 0 999px 999px 0;
            padding-left: 14px;
            padding-right: 16px;
        }
        .ts-nav-ai-pill {
            background: rgba(250, 204, 21, 0.14);
            border: 1px solid rgba(250, 204, 21, 0.32);
            color: #fde047 !important;
            border-radius: 999px;
            padding: 5px 13px !important;
            transition: background-color 0.15s ease;
        }
        .ts-nav-ai-pill:hover {
            background: rgba(250, 204, 21, 0.24);
        }
        .product-card,
        .ts-product-card {
            border: 1px solid var(--ts-border);
            border-radius: 18px;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
            overflow: hidden;
            background: var(--ts-surface);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .product-card:hover,
        .ts-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.1);
            border-color: #93c5fd;
        }
        .ts-product-stage {
            position: relative;
            background: #f8fafc;
            height: 204px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            overflow: hidden;
            border-bottom: 1px solid #f1f5f9;
        }
        .ts-product-img {
            max-height: 172px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            border-radius: 10px;
            transition: transform .28s ease;
        }
        .ts-product-card:hover .ts-product-img {
            transform: scale(1.05);
        }
        .ts-product-badge-discount {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            box-shadow: 0 4px 10px rgba(225, 29, 72, 0.25);
        }
        .ts-product-badge-installment {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.94);
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            font-size: 0.68rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
        }
        .ts-text-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.65em;
        }
        .spec-pill {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 500;
            padding: 3px 8px;
            border-radius: 7px;
            display: inline-block;
            margin: 2px 3px 2px 0;
        }
        .ts-hero {
            background: linear-gradient(135deg, #0b1220 0%, #1e3a8a 55%, #0ea5e9 100%);
            border-radius: 22px;
            color: #fff;
        }
        .ts-navbar input.form-control::placeholder {
            color: #94a3b8;
            opacity: 1;
        }
        .form-check-input {
            border-color: #94a3b8;
        }
        .badge.bg-warning,
        .badge.bg-info {
            color: #0f172a !important;
        }
        .ts-stepper {
            position: relative;
        }
        .ts-stepper::before {
            content: "";
            position: absolute;
            top: 18px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: #e2e8f0;
            z-index: 0;
        }
        .ts-stepper-step {
            position: relative;
            z-index: 1;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="ts-topbar py-1">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div><i class="bi bi-shield-check text-info me-1"></i> TechStore B2C - Đồ Công Nghệ Chính Hãng • Freeship đơn từ 5.000.000₫ • Bảo hành RMA 12-36 tháng</div>
            <div class="d-flex align-items-center gap-3">
                <span>Ngôn ngữ:</span>
                <a href="{{ ts_route('locale.switch', 'vi') }}" class="text-decoration-none {{ app()->getLocale() === 'vi' ? 'text-info fw-bold' : 'text-light' }}">VI</a>
                <span>/</span>
                <a href="{{ ts_route('locale.switch', 'en') }}" class="text-decoration-none {{ app()->getLocale() === 'en' ? 'text-info fw-bold' : 'text-light' }}">EN</a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ts-navbar sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ ts_route('home') }}">
                <span class="bg-primary text-white rounded-3 px-2 py-1"><i class="bi bi-cpu-fill"></i></span>
                <span>TechStore <small class="text-info fw-normal">B2C</small></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ ts_route('home') }}">{{ __('shop.home') }}</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ ts_route('products.index') }}" data-bs-toggle="dropdown">{{ __('shop.catalog') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fw-semibold" href="{{ ts_route('products.index') }}">Tất cả thiết bị</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach($navCategories as $cat)
                                <li><a class="dropdown-item" href="{{ ts_route('products.index', ['category' => $cat->slug]) }}"><i class="bi {{ $cat->icon }} me-2"></i>{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item ms-lg-1">
                        <a class="nav-link ts-nav-ai-pill fw-semibold" href="{{ ts_route('ai_advisor.index') }}">
                            <i class="bi bi-stars me-1"></i>{{ __('shop.ai_advisor') }}
                        </a>
                    </li>
                </ul>

                <form action="{{ ts_route('products.index') }}" method="GET" class="d-flex me-lg-3 my-2 my-lg-0 ts-nav-search" role="search">
                    <div class="input-group input-group-sm">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ app()->getLocale() === 'en' ? 'Search Laptop, iPhone, Tablet...' : 'Tìm Laptop, iPhone, Tablet...' }}">
                        <button class="btn btn-primary" type="submit" aria-label="Tìm kiếm"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ ts_route('cart.index') }}" class="btn btn-outline-light btn-sm position-relative rounded-pill px-3">
                        <i class="bi bi-cart3 me-1"></i>{{ __('shop.cart') }}
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ Str::limit(auth()->user()->name, 16) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li class="dropdown-header small text-muted">Vai trò: <span class="badge bg-secondary text-uppercase">{{ auth()->user()->role }}</span></li>
                                @if(auth()->user()->isStaffOrAdmin())
                                    <li><a class="dropdown-item fw-bold text-primary" href="{{ ts_route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>{{ __('shop.admin_panel') }}</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ ts_route('profile.index') }}"><i class="bi bi-person-vcard me-2"></i>Hồ sơ & Sổ địa chỉ</a></li>
                                <li><a class="dropdown-item" href="{{ ts_route('orders.index') }}"><i class="bi bi-bag-check me-2"></i>{{ __('shop.orders') }}</a></li>
                                <li><a class="dropdown-item" href="{{ ts_route('warranties.index') }}"><i class="bi bi-tools me-2"></i>{{ __('shop.warranty') }}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ ts_route(['logout', 'dev.logout']) }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>{{ __('shop.logout') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline-info btn-sm">{{ __('shop.login') }}</a>
                            <a href="{{ ts_route('register') }}" class="btn btn-primary btn-sm">{{ __('shop.register') }}</a>
                        @elseif(Route::has('dev.login'))
                            {{-- Chỉ hiện khi nhánh chưa có trang Login của Điền (APP_ENV=local) --}}
                            <div class="dropdown">
                                <button class="btn btn-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-lightning-charge-fill me-1"></i>Đăng nhập nhanh (DEV)</button>
                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                    <li><a class="dropdown-item" href="{{ route('dev.login', 'admin') }}">Admin</a></li>
                                    <li><a class="dropdown-item" href="{{ route('dev.login', 'staff') }}">Nhân viên (Staff)</a></li>
                                    <li><a class="dropdown-item" href="{{ route('dev.login', 'customer') }}">Khách hàng</a></li>
                                </ul>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <strong>Vui lòng kiểm tra lại dữ liệu:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-white py-4 mt-auto">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="bg-primary rounded-3 px-2 py-1"><i class="bi bi-cpu-fill"></i></span>
                    <span class="fw-bold fs-5">TechStore <span class="text-info">B2C</span></span>
                </div>
                <p class="small text-white-50 mb-3" style="line-height:1.7">
                Cửa hàng đồ công nghệ chính hãng: điện thoại, laptop, tablet và phụ kiện.
                Bảo hành RMA 12–36 tháng, giao hàng nhanh toàn quốc.
                </p>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-uppercase small mb-3">Danh mục</h6>
                <ul class="list-unstyled small mb-0" style="line-height:2.1">
                    <li><a href="{{ route('products.index', ['category' => 'dien-thoai']) }}" class="text-white-50 text-decoration-none">Điện thoại</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'laptop']) }}" class="text-white-50 text-decoration-none">Laptop</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'tablet']) }}" class="text-white-50 text-decoration-none">Tablet</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'phu-kien']) }}" class="text-white-50 text-decoration-none">Phụ kiện</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-uppercase small mb-3">Hỗ trợ</h6>
                <ul class="list-unstyled small mb-0" style="line-height:2.1">
                    <li><a href="{{ ts_route('warranties.index') }}" class="text-white-50 text-decoration-none">Chính sách bảo hành &amp; RMA</a></li>
                    <li><a href="{{ ts_route('orders.index') }}" class="text-white-50 text-decoration-none">Theo dõi đơn hàng</a></li>
                    <li><a href="{{ ts_route('ai_advisor.index') }}" class="text-white-50 text-decoration-none">Trợ lý AI tư vấn chọn máy</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12">
                <h6 class="fw-bold text-uppercase small mb-3">Liên hệ</h6>
                <ul class="list-unstyled small mb-0 text-white-50" style="line-height:2.1">
                    <li><i class="bi bi-geo-alt me-2"></i>Hà Nội, Việt Nam</li>
                    <li><i class="bi bi-telephone me-2"></i>1900 6868</li>
                    <li><i class="bi bi-envelope me-2"></i>support@techstore.vn</li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-white-50">
            <span>© {{ date('Y') }} TechStore B2C</span>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/api/v1/products') }}" class="text-info text-decoration-none" target="_blank"><i class="bi bi-braces me-1"></i>REST API v1 (/products)</a>
                <a href="{{ url('/api/v1/stats') }}" class="text-info text-decoration-none" target="_blank"><i class="bi bi-graph-up me-1"></i>API /stats</a>
            </div>
        </div>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
