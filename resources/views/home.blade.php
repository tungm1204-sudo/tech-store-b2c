@extends('layouts.app')

@section('title', __('shop.site_title'))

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
    .ts-hero-title {
        font-size: clamp(1.58rem, 2.15vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }
    .ts-hero-showcase {
        position: relative;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 14px;
    }
    .ts-hero-device-card {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.14);
        height: 158px;
        box-shadow: 0 10px 24px rgba(2, 6, 23, 0.35);
        display: block;
        text-decoration: none;
    }
    .ts-hero-device-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .ts-hero-device-card:hover img {
        transform: scale(1.06);
    }
    .ts-hero-device-caption {
        position: absolute;
        inset: auto 0 0 0;
        padding: 18px 10px 8px;
        background: linear-gradient(180deg, transparent 0%, rgba(2, 6, 23, 0.88) 100%);
        color: #f8fafc;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.2;
    }
    .ts-bento-side-deal {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        overflow: hidden;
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
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(79, 70, 229, 0.2);
        transition: transform 0.2s ease;
    }
    .ts-bento-side-ai:hover {
        transform: translateY(-3px);
    }
    .ts-ai-chip {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 500;
        padding: 3px 10px;
        color: #f8fafc;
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
            <div class="ts-bento-hero p-4 px-xl-5 py-xl-4 h-100 d-flex align-items-center">
                <div class="row g-3 g-xl-4 align-items-center w-100 m-0">
                    <div class="col-md-7 px-0 pe-md-3">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-patch-check-fill me-1"></i>{{ __('shop.hero_badge') }}
                        </span>
                        <h1 class="ts-hero-title mb-3">
                            {{ __('shop.hero_title_line1') }}<br>{{ __('shop.hero_title_line2') }}
                        </h1>
                        <p class="text-white-50 mb-4" style="font-size: 0.94rem; line-height: 1.55;">
                            {{ __('shop.hero_desc') }}
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-light rounded-pill px-3 px-sm-4 py-2 fw-semibold text-dark text-nowrap">
                                {{ __('shop.hero_cta_explore') }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="{{ ts_route('ai_advisor.index') }}" class="btn btn-outline-light rounded-pill px-3 px-sm-4 py-2 fw-semibold text-nowrap">
                                <i class="bi bi-stars me-1 text-warning"></i>{{ __('shop.hero_cta_ai') }}
                            </a>
                        </div>
                    </div>

                    <div class="col-md-5 d-none d-md-block px-0">
                        <div class="ts-hero-showcase">
                            <div class="row g-2 align-items-center">
                                <div class="col-6">
                                    <a href="{{ route('products.index', ['category' => 'laptop']) }}" class="ts-hero-device-card">
                                        <img src="{{ asset('images/products/macbook-pro-14-m3.jpg') }}" alt="MacBook Pro 14 M3">
                                        <span class="ts-hero-device-caption">MacBook Pro M3</span>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="{{ route('products.index', ['category' => 'dien-thoai']) }}" class="ts-hero-device-card">
                                        <img src="{{ asset('images/products/iphone-16-pro-max.png') }}" alt="iPhone 16 Pro Max">
                                        <span class="ts-hero-device-caption">iPhone 16 Pro Max</span>
                                    </a>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-1 small text-white-50">
                                <span><i class="bi bi-shield-check text-info me-1"></i>{{ __('shop.hero_freeship') }}</span>
                                <span><i class="bi bi-qr-code text-warning me-1"></i>{{ __('shop.hero_vietqr') }}</span>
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
                <a href="{{ route('products.show', $heroDeal->slug) }}" class="ts-bento-side-deal p-3 p-xl-4 text-decoration-none text-dark flex-grow-1 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="badge bg-danger rounded-pill px-2 py-1"><i class="bi bi-fire me-1"></i>{{ __('shop.deal_badge') }} -{{ $heroDeal->discount_percent }}%</span>
                        <span class="small text-primary fw-semibold text-nowrap">{{ __('shop.view_now') }} <i class="bi bi-arrow-right"></i></span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mt-2 min-w-0">
                        <div class="bg-light rounded-3 p-1 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 88px; height: 88px; border: 1px solid #f1f5f9;">
                            <img src="{{ $dealImg }}" alt="{{ $heroDeal->name }}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;">
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold text-dark ts-text-clamp-2" style="font-size: 0.92rem; line-height: 1.35; min-height: auto;">{{ $heroDeal->name }}</div>
                            <div class="d-flex align-items-baseline gap-2 flex-wrap mt-2">
                                <span class="fw-bold text-danger ts-tabular fs-6">{{ number_format($heroDeal->effective_price, 0, ',', '.') }}₫</span>
                                <small class="text-muted text-decoration-line-through ts-tabular">{{ number_format($heroDeal->price, 0, ',', '.') }}₫</small>
                            </div>
                        </div>
                    </div>
                </a>
            @endif

            <a href="{{ ts_route('ai_advisor.index') }}" class="ts-bento-side-ai p-3 p-xl-4 text-decoration-none flex-grow-1 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="badge bg-warning text-dark rounded-pill"><i class="bi bi-stars me-1"></i>AI Gadget Advisor</span>
                    <i class="bi bi-arrow-up-right-circle fs-5 text-white-50"></i>
                </div>
                <div class="my-2">
                    <div class="fw-bold fs-6 mb-1 text-white">{{ __('shop.ai_card_title') }}</div>
                    <div class="small text-white-50">{{ __('shop.ai_card_desc') }}</div>
                </div>
                <div class="d-flex flex-wrap gap-1 mt-1">
                    <span class="ts-ai-chip">{{ __('shop.ai_chip_budget') }}</span>
                    <span class="ts-ai-chip">{{ __('shop.ai_chip_need') }}</span>
                    <span class="ts-ai-chip">{{ __('shop.ai_chip_fast') }}</span>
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
                    <div class="fw-bold small text-dark">{{ __('shop.trust_1_title') }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ __('shop.trust_1_sub') }}</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-success bg-opacity-10 text-success"><i class="bi bi-truck"></i></span>
                <div>
                    <div class="fw-bold small text-dark">{{ __('shop.trust_2_title') }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ __('shop.trust_2_sub') }}</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-tools"></i></span>
                <div>
                    <div class="fw-bold small text-dark">{{ __('shop.trust_3_title') }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ __('shop.trust_3_sub') }}</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="ts-trust-pill d-flex align-items-center gap-3">
                <span class="ts-trust-icon bg-info bg-opacity-10 text-info"><i class="bi bi-qr-code-scan"></i></span>
                <div>
                    <div class="fw-bold small text-dark">{{ __('shop.trust_4_title') }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ __('shop.trust_4_sub') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Interactive Brand Bar --}}
    @if ($brands->isNotEmpty())
        <div class="d-flex align-items-center flex-wrap gap-2 mb-4">
            <span class="small fw-bold text-uppercase text-muted me-1">{{ __('shop.brands_label') }}</span>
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
                <h5 class="fw-bold mb-0"><i class="bi bi-grid-fill text-primary me-2"></i>{{ __('shop.featured_categories') }}</h5>
                <a href="{{ route('products.index') }}" class="small fw-semibold text-decoration-none">{{ __('shop.view_all_arrow') }}</a>
            </div>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach ($categories as $category)
                    @php
                        $thumb = $categoryThumbs[$category->id] ?? null;
                        $thumbSrc = $thumb
                            ? (\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://']) ? $thumb : asset(ltrim($thumb, '/')))
                            : null;
                        $categoryLabel = \Illuminate\Support\Facades\Lang::has('shop.cat_' . $category->slug)
                            ? __('shop.cat_' . $category->slug)
                            : $category->name;
                    @endphp
                    <div class="col">
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                           class="cat-card card rounded-4 text-center text-decoration-none text-dark h-100">
                            <div class="cat-img rounded-top-4 d-flex align-items-center justify-content-center p-3">
                                @if ($thumbSrc)
                                    <img src="{{ $thumbSrc }}" alt="{{ $categoryLabel }}" class="img-fluid">
                                @else
                                    <i class="bi {{ $category->icon ?: 'bi-box' }} fs-1 text-primary"></i>
                                @endif
                            </div>
                            <div class="card-body py-3">
                                <div class="fw-bold">{{ $categoryLabel }}</div>
                                <small class="text-muted">{{ __('shop.products_count', ['count' => $category->products_count]) }}</small>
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
                        {{ __('shop.view_all') }} <i class="bi bi-arrow-right ms-1"></i>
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
