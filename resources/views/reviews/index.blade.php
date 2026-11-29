@extends('layouts.app')

@section('title', 'Đánh giá ' . $product->name . ' - TechStore B2C')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ ts_route(['products.index', 'home']) }}" class="text-decoration-none">Sản phẩm</a></li>
        @if($product->category)
            <li class="breadcrumb-item">
                <a href="{{ ts_route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">{{ $product->category->name }}</a>
            </li>
        @endif
        <li class="breadcrumb-item"><a href="{{ ts_route(['products.show', 'home'], $product->slug) }}" class="text-decoration-none">{{ Str::limit($product->name, 42) }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">Đánh giá</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="border: 1px solid #e2e8f0 !important;">
    <div class="row g-3 align-items-center">
        <div class="col-auto">
            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center p-2 border" style="width: 92px; height: 92px;">
                @if($product->thumbnail)
                    <img src="{{ asset(ltrim($product->thumbnail, '/')) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 76px; object-fit: contain;">
                @else
                    <i class="bi bi-laptop fs-1 text-secondary"></i>
                @endif
            </div>
        </div>

        <div class="col">
            <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                @if($product->brand)
                    <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $product->brand->name }}</span>
                @endif
                @if($product->category)
                    <span class="badge bg-light text-dark border rounded-pill">{{ $product->category->name }}</span>
                @endif
                @if($product->stock_quantity > 0)
                    <span class="badge bg-success-subtle text-success rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i>Còn {{ $product->stock_quantity }} sản phẩm
                    </span>
                @else
                    <span class="badge bg-danger-subtle text-danger rounded-pill">Tạm hết hàng</span>
                @endif
            </div>

            <h1 class="h4 fw-bold text-dark mb-1">{{ $product->name }}</h1>

            <div class="d-flex align-items-baseline flex-wrap gap-2" style="font-variant-numeric: tabular-nums;">
                <span class="fs-5 fw-bold text-danger">{{ number_format($product->effective_price, 0, ',', '.') }}₫</span>
                @if($product->discount_percent > 0)
                    <span class="small text-muted text-decoration-line-through">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                    <span class="badge bg-danger rounded-pill">-{{ $product->discount_percent }}%</span>
                @endif
            </div>
        </div>

        <div class="col-md-auto d-flex flex-wrap gap-2">
            <a href="{{ ts_route(['products.show', 'home'], $product->slug) }}" class="btn btn-outline-primary rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Về trang sản phẩm
            </a>
            <a href="{{ ts_route(['products.show', 'home'], $product->slug) }}" class="btn btn-primary rounded-3 fw-semibold">
                <i class="bi bi-bag-plus me-1"></i>Xem &amp; Chọn mua
            </a>
        </div>
    </div>
</div>

@include('reviews._section', ['product' => $product])
@endsection
