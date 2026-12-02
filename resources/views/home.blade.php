@extends('layouts.app')

@section('title', 'TechStore B2C - Cửa hàng Thiết bị Công nghệ Chính hãng')

@push('styles')
<style>
    .home-hero {
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 60%, #0ea5e9 100%);
    }
    .cat-card {
        border: 1px solid #e2e8f0;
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
        min-height: 165px;
    }
    .cat-img img {
        max-height: 145px;
        object-fit: contain;
        mix-blend-mode: multiply;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.6em;
    }
</style>
@endpush

@section('content')
<div class="container py-2">
    {{-- Banner --}}
    <div class="home-hero rounded-4 p-4 p-md-5 mb-5 text-white shadow-sm">
        <span class="badge bg-warning text-dark mb-3">Chính hãng · Bảo hành 12–36 tháng</span>
        <h2 class="fw-bold mb-2">Đồ công nghệ chính hãng, giá tốt mỗi ngày</h2>
        <p class="mb-4 opacity-75">Điện thoại, laptop, tablet và phụ kiện. Lọc theo nhu cầu, RAM, dung lượng và màu sắc.</p>
        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg fw-semibold">Khám phá sản phẩm</a>
    </div>

    {{-- Danh mục: ảnh đại diện, 4 ô xếp ngang trên màn hình lớn --}}
    @if ($categories->isNotEmpty())
        <section class="mb-5">
            <div class="fw-bold fs-5 mb-3">
                <i class="bi bi-grid-fill text-primary me-2"></i>Danh mục
            </div>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach ($categories as $category)
                    @php
                        $thumb = $categoryThumbs[$category->id] ?? null;
                        $thumbSrc = $thumb
                            ? (\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://']) ? $thumb : asset($thumb))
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
@endsection
