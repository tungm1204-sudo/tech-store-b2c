@extends('layouts.app')

@section('title', 'TechStore B2C - Cửa hàng Thiết bị Công nghệ Chính hãng')

@push('styles')
<style>
    .ts-bento-hero {
        background: radial-gradient(circle at 88% 20%, rgba(14, 165, 233, 0.28) 0%, transparent 45%),
                    linear-gradient(135deg, #0b1220 0%, #172554 58%, #1d4ed8 100%);
        border-radius: 22px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.16);
    }
    .ts-hero-showcase {
        position: relative;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 18px;
    }
    .ts-hero-device-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 26px rgba(2, 6, 23, 0.35);
    }
    .ts-bento-side-deal {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .ts-bento-side-deal:hover {
        transform: translateY(-3px);
        border-color: #93c5fd;
    }
    .ts-bento-side-ai {
        background: linear-gradient(135deg, #312e81 0%, #4f46e5 65%, #0284c7 100%);
        border-radius: 20px;
        color: #ffffff;
        box-shadow: 0 10px 28px rgba(79, 70, 229, 0.2);
        transition: transform 0.2s ease;
    }
    .ts-bento-side-ai:hover {
        transform: translateY(-3px);
    }
    .ts-trust-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        height: 100%;
    }
    .ts-trust-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .ts-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 15px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.16s ease;
    }
    .ts-brand-pill:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cat-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .cat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .75rem 1.5rem rgba(15, 23, 42, .1) !important;
        border-color: #93c5fd;
    }
    .cat-img {
        background: #f8fafc;
        min-height: 160px;
    }
    .cat-img img {
        max-height: 138px;
        object-fit: contain;
        mix-blend-mode: multiply;
    }
</style>
@endpush

@section('content')
<div class="pb-2">
    {{-- 1. Asymmetric Bento Grid Hero --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="ts-bento-hero p-4 p-md-5 h-100 d-flex align-items-center">
                <div class="row g-4 align-items-center w-100">
                    <div class="col-md-7">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-patch-check-fill me-1"></i>Chính hãng VN/A · Bảo hành 12–36 tháng
                        </span>
                        <h1 class="display-6 fw-bold mb-3" style="letter-spacing: -0.02em; line-height: 1.18;">
                            Công nghệ chính hãng.<br>Chuẩn flagship mỗi ngày.
                        </h1>
                        <p class="text-white-50 mb-4" style="font-size: 0.96rem;">
                            MacBook, iPhone, Galaxy S24 Ultra, Tablet OLED &amp; phụ kiện Hi-Res. Trả góp 0%, giao nhanh và kiểm tra kho trực tiếp.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold text-dark">
                                Khám phá sản phẩm <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ ts_route('ai_advisor.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                                <i class="bi bi-stars me-1 text-warning"></i>AI Tư vấn 30s
                            </a>
                        </div>
                    </div>

                    <div class="col-md-5 d-none d-md-block">
                        <div class="ts-hero-showcase">
                            <div class="row g-2 align-items-center">
                                <div class="col-6">
                                    <div class="ts-hero-device-card" style="height: 145px;">
                                        <img src="{{ asset('images/products/macbook-pro-14-m3.jpg') }}" alt="MacBook Pro 14 M3" class="img-fluid h-100" style="object-fit: contain; border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="ts-hero-device-card" style="height: 145px;">
                                        <img src="{{ asset('images/products/iphone-16-pro-max.png') }}" alt="iPhone 16 Pro Max" class="img-fluid h-100" style="object-fit: contain; border-radius: 8px;">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-1 small text-white-50">
                                <span><i class="bi bi-shield-check text-info me-1"></i>Freeship từ 5Tr</span>
                                <span><i class="bi bi-qr-code text-warning me-1"></i>VietQR 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
            @if ($heroDeal)
                @php
                    $dealImg = \Illuminate\Support\Str::startsWith($heroDeal->thumbnail, ['http://', 'https://'])
                        ? $heroDeal->thumbnail
                        : asset(ltrim($heroDeal->thumbnail, '/'));
                @endphp
                <a href="{{ route('products.show', $heroDeal->slug) }}" class="ts-bento-side-deal p-3 text-decoration-none text-dark flex-grow-1 d-flex align-items-center gap-3">
                    <div class="bg-light rounded-3 p-2 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 96px; height: 96px;">
                        <img src="{{ $dealImg }}" alt="{{ $heroDeal->name }}" class="img-fluid h-100" style="object-fit: contain; border-radius: 8px;">
                    </div>
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-danger rounded-pill">Deal Sốc -{{ $heroDeal->discount_percent }}%</span>
                        </div>
                        <div class="fw-bold small text-dark text-truncate">{{ $heroDeal->name }}</div>
                        <div class="fw-bold text-danger ts-tabular mt-1">{{ number_format($heroDeal->effective_price, 0, ',', '.') }}₫</div>
                        <small class="text-muted text-decoration-line-through ts-tabular">{{ number_format($heroDeal->price, 0, ',', '.') }}₫</small>
                    </div>
                </a>
            @endif

            <a href="{{ ts_route('ai_advisor.index') }}" class="ts-bento-side-ai p-4 text-decoration-none d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <span class="badge bg-warning text-dark rounded-pill"><i class="bi bi-stars me-1"></i>AI Gadget Advisor</span>
                    <i class="bi bi-arrow-up-right-circle fs-5 text-white-50"></i>
                </div>
                <div>
                    <div class="fw-bold fs-6 mb-1">Chưa biết chọn máy nào?</div>
                    <div class="small text-white-50">Chọn nhu cầu &amp; ngân sách, AI gợi ý cấu hình chuẩn nhất trong 30 giây.</div>
                </div>
            </a>
        </div>
    </div>

    {{-- 2. 4-Pillar Trust Strip --}}
    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-patch-check-fill"></i></span>
                <div>
                    <div class="fw-bold small text-dark">100% Chính hãng</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Nguyên seal, VAT đầy đủ</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-success bg-opacity-10 text-success"><i class="bi bi-truck"></i></span>
                <div>
                    <div class="fw-bold small text-dark">Freeship toàn quốc</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Miễn phí đơn từ 5.000.000₫</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-tools"></i></span>
                <div>
                    <div class="fw-bold small text-dark">Bảo hành &amp; Đổi trả</div>
                    <div class="text-muted" style="font-size: 0.75rem;">RMA minh bạch 12–36 tháng</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-info bg-opacity-10 text-info"><i class="bi bi-qr-code-scan"></i></span>
                <div>
                    <div class="fw-bold small text-dark">VietQR &amp; COD</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Thanh toán nhanh bảo mật</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Interactive Brand Bar --}}
    @if ($brands->isNotEmpty())
        <div class="d-flex align-items-center flex-wrap gap-2 mb-4">
            <span class="small fw-bold text-uppercase text-muted me-1">Thương hiệu:</span>
            @foreach ($brands as $b)
                <a href="{{ route('products.index', ['brand' => [$b->id]]) }}" class="ts-brand-pill">
                    <span>{{ $b->name }}</span>
                    <span class="opacity-50 ts-tabular">({{ $b->products_count }})</span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- 4. Danh mục --}}
    @if ($categories->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-grid-fill text-primary me-2"></i>Danh mục nổi bật</h5>
                <a href="{{ route('products.index') }}" class="small fw-semibold text-decoration-none">Xem toàn bộ →</a>
            </div>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach ($categories as $category)
                    @php
                        $thumb = $categoryThumbs[$category->id] ?? null;
                        $thumbSrc = $thumb
                            ? (\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://']) ? $thumb : asset(ltrim($thumb, '/')))
                            : null;
                    @endphp
                    <div class="col">
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                           class="cat-card card rounded-4 text-center text-decoration-none text-dark h-100">
                            <div class="cat-img rounded-top-4 d-flex align-items-center justify-content-center p-3">
                                @if ($thumbSrc)
                                    <img src="{{ $thumbSrc }}" alt="{{ $category->name }}" class="img-fluid">
                                @else
                                    <i class="bi {{ $category->icon ?: 'bi-box' }} fs-1 text-primary"></i>
                                @endif
                            </div>
                            <div class="card-body py-3">
                                <div class="fw-bold">{{ $category->name }}</div>
                                <small class="text-muted">{{ $category->products_count }} sản phẩm</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 5. Các nhóm sản phẩm tiêu biểu --}}
    @foreach ($sections as $section)
        @if ($section['items']->isNotEmpty())
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0">
                            <i class="bi {{ $section['icon'] }} me-2"></i>{{ $section['title'] }}
                        </h5>
                        <small class="text-muted">{{ $section['subtitle'] }}</small>
                    </div>
                    <a href="{{ route('products.index', $section['query']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                        Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                    @foreach ($section['items'] as $product)
                        <div class="col">
                            @include('catalog._card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
</div>
@endsection
