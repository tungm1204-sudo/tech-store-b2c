@php
    $adminUser = auth()->user();
    $userName = $adminUser->name ?? 'Admin';
    $userInitial = mb_strtoupper(mb_substr(trim($userName), 0, 1, 'UTF-8'), 'UTF-8');
    $userRole = strtoupper($adminUser->role ?? 'STAFF');
    $isAdmin = $adminUser && $adminUser->isAdmin();

    $navGroups = [
        [
            'label' => 'Báo cáo & Đánh giá',
            'items' => [
                [
                    'label' => 'Thống kê & Doanh thu',
                    'url' => ts_route('admin.dashboard'),
                    'active' => request()->routeIs('admin.dashboard'),
                    'icon' => 'bi-bar-chart-line',
                ],
                [
                    'label' => 'Đánh giá & Bình luận',
                    'url' => ts_route('admin.reviews.index'),
                    'active' => request()->routeIs('admin.reviews.*'),
                    'icon' => 'bi-chat-square-quote',
                ],
            ],
        ],
        [
            'label' => 'Vận hành & Kho',
            'items' => [
                [
                    'label' => 'Quản lý Đơn hàng',
                    'url' => ts_route('admin.orders.index'),
                    'active' => request()->routeIs('admin.orders.*'),
                    'icon' => 'bi-receipt-cutoff',
                ],
                [
                    'label' => 'Đổi trả & Bảo hành RMA',
                    'url' => ts_route('admin.warranties.index'),
                    'active' => request()->routeIs('admin.warranties.*'),
                    'icon' => 'bi-tools',
                ],
                [
                    'label' => 'Phiếu Nhập kho',
                    'url' => ts_route('admin.stock_receipts.index'),
                    'active' => request()->routeIs('admin.stock_receipts.*'),
                    'icon' => 'bi-box-seam',
                ],
            ],
        ],
    ];

    if ($isAdmin) {
        $navGroups[] = [
            'label' => 'Quản trị Hệ thống',
            'items' => [
                [
                    'label' => 'Sản phẩm & Thông số',
                    'url' => ts_route('admin.products.index'),
                    'active' => request()->routeIs('admin.products.*'),
                    'icon' => 'bi-laptop',
                ],
                [
                    'label' => 'Danh mục',
                    'url' => ts_route('admin.categories.index'),
                    'active' => request()->routeIs('admin.categories.*'),
                    'icon' => 'bi-tags',
                ],
                [
                    'label' => 'Thương hiệu',
                    'url' => ts_route('admin.brands.index'),
                    'active' => request()->routeIs('admin.brands.*'),
                    'icon' => 'bi-building',
                ],
                [
                    'label' => 'Mã giảm giá',
                    'url' => ts_route('admin.coupons.index'),
                    'active' => request()->routeIs('admin.coupons.*'),
                    'icon' => 'bi-ticket-perforated',
                ],
                [
                    'label' => 'Tài khoản & Phân quyền',
                    'url' => ts_route('admin.users.index'),
                    'active' => request()->routeIs('admin.users.*'),
                    'icon' => 'bi-people',
                ],
            ],
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal - TechStore B2C')</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <style>
        body {
            background: #f4f6fb;
            color: #0f172a;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: clip;
        }
        .min-w-0 {
            min-width: 0 !important;
        }
        .admin-main-shell {
            min-width: 0;
            max-width: 100%;
            overflow-x: clip;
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
        .admin-sidebar {
            width: 268px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            background: linear-gradient(180deg, #0b1220 0%, #0f172a 100%);
            color: #e2e8f0;
            border-right: 1px solid rgba(148, 163, 184, 0.14);
        }
        .admin-offcanvas {
            width: 280px !important;
            background: linear-gradient(180deg, #0b1220 0%, #0f172a 100%);
            color: #e2e8f0;
            border-right: 1px solid rgba(148, 163, 184, 0.16);
        }
        .admin-sidebar::-webkit-scrollbar,
        .admin-offcanvas .offcanvas-body::-webkit-scrollbar {
            width: 5px;
        }
        .admin-sidebar::-webkit-scrollbar-thumb,
        .admin-offcanvas .offcanvas-body::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 999px;
        }
        .admin-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.05rem;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
            flex-shrink: 0;
        }
        .admin-role-pill {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background: rgba(56, 189, 248, 0.14);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.25);
        }
        .admin-nav-heading {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0 12px;
            margin-bottom: 6px;
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e1;
            border-radius: 10px;
            padding: 9px 12px;
            margin-bottom: 3px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
        }
        .admin-nav-link i {
            font-size: 1rem;
            color: #94a3b8;
            transition: color 0.16s ease;
        }
        .admin-nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .admin-nav-link:hover i {
            color: #e2e8f0;
        }
        .admin-nav-link.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }
        .admin-nav-link.active i {
            color: #ffffff;
        }
        .admin-sidebar-footer {
            border-top: 1px solid rgba(148, 163, 184, 0.16);
        }
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }
        .admin-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .admin-flash-alert {
            border: 1px solid transparent;
            border-left-width: 4px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .admin-flash-alert.alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            border-left-color: #16a34a;
            color: #166534;
        }
        .admin-flash-alert.alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            border-left-color: #dc2626;
            color: #991b1b;
        }
        .kpi-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <aside class="admin-sidebar p-3 d-none d-lg-flex flex-column flex-shrink-0">
        <a href="{{ ts_route('admin.dashboard') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 mb-3 pb-3 border-bottom border-secondary border-opacity-25">
            <span class="admin-brand-mark"><i class="bi bi-shield-lock-fill"></i></span>
            <div class="min-w-0">
                <div class="fw-bold lh-sm">TechStore</div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <small class="text-secondary" style="font-size: 0.72rem;">Admin Portal</small>
                    <span class="admin-role-pill">{{ $userRole }}</span>
                </div>
            </div>
        </a>

        <nav aria-label="Điều hướng Quản trị" class="flex-grow-1">
            @foreach($navGroups as $group)
                <div class="admin-nav-heading">{{ $group['label'] }}</div>
                <ul class="nav flex-column mb-3">
                    @foreach($group['items'] as $item)
                        <li class="nav-item">
                            <a href="{{ $item['url'] }}" class="admin-nav-link {{ $item['active'] ? 'active' : '' }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span class="text-truncate">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="admin-sidebar-footer pt-3 mt-2">
            <a href="{{ ts_route('home') }}" class="btn btn-outline-light btn-sm w-100 mb-2 border-opacity-25">
                <i class="bi bi-shop me-1"></i>Xem Storefront
            </a>
            <form action="{{ ts_route(['logout', 'dev.logout']) }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm w-100" type="submit">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <div class="offcanvas offcanvas-start admin-offcanvas d-lg-none" tabindex="-1" id="adminMobileSidebar" aria-labelledby="adminMobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2" id="adminMobileSidebarLabel">
                <span class="admin-brand-mark"><i class="bi bi-shield-lock-fill"></i></span>
                <div>
                    <div class="fw-bold text-white lh-sm">TechStore</div>
                    <span class="admin-role-pill mt-1">{{ $userRole }}</span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Đóng menu"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            <nav aria-label="Điều hướng Quản trị Mobile" class="flex-grow-1">
                @foreach($navGroups as $group)
                    <div class="admin-nav-heading">{{ $group['label'] }}</div>
                    <ul class="nav flex-column mb-3">
                        @foreach($group['items'] as $item)
                            <li class="nav-item">
                                <a href="{{ $item['url'] }}" class="admin-nav-link {{ $item['active'] ? 'active' : '' }}">
                                    <i class="bi {{ $item['icon'] }}"></i>
                                    <span class="text-truncate">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </nav>

            <div class="admin-sidebar-footer pt-3 mt-2">
                <a href="{{ ts_route('home') }}" class="btn btn-outline-light btn-sm w-100 mb-2 border-opacity-25">
                    <i class="bi bi-shop me-1"></i>Xem Storefront
                </a>
                <form action="{{ ts_route(['logout', 'dev.logout']) }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm w-100" type="submit">
                        <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="flex-grow-1 d-flex flex-column min-vh-100 min-w-0 admin-main-shell">
        <header class="admin-topbar px-3 px-md-4 py-2 d-flex justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                <button
                    class="btn btn-outline-secondary btn-sm d-lg-none px-2 py-1 flex-shrink-0"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#adminMobileSidebar"
                    aria-controls="adminMobileSidebar"
                    aria-label="Mở menu quản trị"
                >
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="min-w-0 flex-grow-1">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="badge text-bg-light border text-secondary fw-semibold d-none d-sm-inline-block flex-shrink-0" style="font-size: 0.7rem;">Admin</span>
                        <h1 class="h5 mb-0 fw-bold text-dark text-truncate">@yield('page_title', 'Bảng điều khiển Quản trị')</h1>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                <div class="btn-group btn-group-sm" role="group" aria-label="Language switcher">
                    <a href="{{ ts_route('locale.switch', 'vi') }}" class="btn {{ app()->getLocale() === 'vi' ? 'btn-primary' : 'btn-light border text-secondary' }}">VI</a>
                    <a href="{{ ts_route('locale.switch', 'en') }}" class="btn {{ app()->getLocale() === 'en' ? 'btn-primary' : 'btn-light border text-secondary' }}">EN</a>
                </div>
                <a href="{{ ts_route('home') }}" class="btn btn-sm btn-light border text-secondary d-inline-flex align-items-center gap-1" title="Về trang cửa hàng">
                    <i class="bi bi-shop"></i>
                    <span class="d-none d-md-inline">Cửa hàng</span>
                </a>

                <div class="d-flex align-items-center gap-2 ps-1">
                    <span class="admin-avatar" title="{{ $userName }}">{{ $userInitial }}</span>
                    <div class="d-none d-sm-flex flex-column lh-1">
                        <span class="small fw-semibold text-dark">{{ $userName }}</span>
                        <span class="mt-1">
                            <span class="badge rounded-pill {{ $isAdmin ? 'text-bg-primary' : 'text-bg-info' }}" style="font-size: 0.65rem;">
                                {{ $userRole }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show admin-flash-alert d-flex align-items-start gap-2 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show admin-flash-alert d-flex align-items-start gap-2 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                    <div class="flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger admin-flash-alert d-flex align-items-start gap-2 mb-3" role="alert">
                    <i class="bi bi-x-circle-fill fs-5 flex-shrink-0"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-3 px-md-4 py-3 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>TechStore B2C Admin Portal</span>
            <span class="text-secondary">Hệ thống Quản trị &amp; Vận hành Thương mại Điện tử</span>
        </footer>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script src="{{ asset('js/app-handlers.js') }}" defer></script>
@stack('scripts')
</body>
</html>
