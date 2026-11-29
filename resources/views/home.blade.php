@extends('layouts.app')

@section('content')
@php
    $categories = \App\Models\Category::withCount('products')->orderBy('name')->get();

    $base = \App\Models\Product::with('brand')->where('is_active', true);

    // Giảm giá sâu nhất: tỷ lệ (giá gốc - giá khuyến mãi) / giá gốc lớn nhất
    $topDiscount = (clone $base)
        ->whereNotNull('sale_price')
        ->where('sale_price', '>', 0)
        ->whereColumn('sale_price', '<', 'price')
        ->orderByRaw('(price - sale_price) / price DESC')
        ->take(4)->get();

    $bestSellers = (clone $base)->orderByDesc('sold_count')->take(4)->get();

    $featured = (clone $base)->where('is_featured', true)->take(4)->get();

    $sections = [
        ['title' => 'Giảm giá sâu', 'items' => $topDiscount],
        ['title' => 'Mua nhiều nhất', 'items' => $bestSellers],
        ['title' => 'Sản phẩm nổi bật', 'items' => $featured],
    ];
@endphp

<div class="container py-4">

    {{-- Banner --}}
    <div class="home-hero rounded-4 p-4 p-md-5 mb-5 text-white">
        <span class="badge bg-warning text-dark mb-3">Chính hãng · Bảo hành 12–36 tháng</span>
        <h2 class="fw-bold mb-2">Đồ công nghệ chính hãng, giá tốt mỗi ngày</h2>
        <p class="mb-4 opacity-75">Điện thoại, laptop, tablet và phụ kiện. Lọc theo nhu cầu, RAM, dung lượng và màu sắc.</p>
        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg fw-semibold">Khám phá sản phẩm</a>
    </div>

    {{-- Danh mục: 4 ô xếp ngang trên màn hình lớn --}}
    <section class="mb-5">
        <h5 class="fw-bold mb-3">Danh mục</h5>
        <div class="row row-cols-2 row-cols-md-4 g-3">
            @foreach ($categories as $category)
                <div class="col">
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                       class="card border-0 shadow-sm rounded-4 text-center text-decoration-none text-dark h-100 category-card">
                        <div class="card-body py-4">
                            <div class="category-icon mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi {{ $category->icon ?? 'bi-box' }} fs-3 text-primary"></i>
                            </div>
                            <div class="fw-semibold">{{ $category->name }}</div>
                            <small class="text-muted">{{ $category->products_count }} sản phẩm</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Các nhóm sản phẩm tiêu biểu --}}
    @foreach ($sections as $section)
        @if ($section['items']->isNotEmpty())
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">{{ $section['title'] }}</h5>
                    <a href="{{ route('products.index') }}" class="small text-decoration-none">Xem tất cả →</a>
                </div>
                <div class="row row-cols-2 row-cols-md-4 g-4">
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

<style>
    .home-hero {
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 60%, #0ea5e9 100%);
    }
    .category-card { transition: transform .2s ease, box-shadow .2s ease; }
    .category-card:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.12) !important; }
    .category-icon { width: 64px; height: 64px; background: #eef4ff; }
    .product-card { transition: transform .2s ease, box-shadow .2s ease; }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.12) !important; }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.6em;
    }
</style>
@endsection