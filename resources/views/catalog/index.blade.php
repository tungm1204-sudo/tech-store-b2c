@extends('layouts.app')

@section('title', 'Danh mục Thiết bị Công nghệ - TechStore B2C')

@push('styles')
<style>
    .ts-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        background: #ffffff;
        color: #334155;
        border: 1px solid #e2e8f0;
        transition: all 0.15s ease;
    }
    .ts-cat-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .ts-cat-pill.is-active {
        background: var(--ts-navy, #0b1220);
        color: #ffffff;
        border-color: var(--ts-navy, #0b1220);
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <span class="text-primary fw-semibold small text-uppercase">Danh mục sản phẩm</span>
        <h1 class="h3 fw-bold mb-1">Thiết bị Công nghệ Chính hãng</h1>
        <small class="text-muted">Tìm thấy <strong class="text-dark">{{ $products->total() }}</strong> sản phẩm phù hợp</small>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="d-flex align-items-center gap-2">
        @foreach(request()->except(['sort', 'page']) as $key => $val)
            @if(is_array($val))
                @foreach($val as $v)
                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                @endforeach
            @else
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endif
        @endforeach
        <label for="catalogSortSelect" class="small text-muted text-nowrap fw-medium">Sắp xếp:</label>
        <select id="catalogSortSelect" name="sort" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
            <option value="newest" @selected($sort === 'newest')>Nổi bật &amp; Mới nhất</option>
            <option value="bestseller" @selected($sort === 'bestseller')>Bán chạy nhất</option>
            <option value="price_asc" @selected($sort === 'price_asc')>Giá thấp đến cao</option>
            <option value="price_desc" @selected($sort === 'price_desc')>Giá cao đến thấp</option>
        </select>
    </form>
</div>

{{-- Thanh chọn nhanh danh mục --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('products.index', request()->except(['category', 'page'])) }}"
       class="ts-cat-pill {{ ! $selectedCategoryId ? 'is-active' : '' }}">
        <i class="bi bi-grid"></i>Tất cả thiết bị
    </a>
    @foreach ($categories as $category)
        <a href="{{ route('products.index', array_merge(request()->except(['category', 'page']), ['category' => $category->slug])) }}"
           class="ts-cat-pill {{ (int) $selectedCategoryId === (int) $category->id ? 'is-active' : '' }}">
            <i class="bi {{ $category->icon ?: 'bi-laptop' }}"></i>{{ $category->name }}
        </a>
    @endforeach
</div>

<div class="row g-4">
    {{-- Cột Bộ lọc --}}
    <div class="col-lg-3">
        <form method="GET" action="{{ route('products.index') }}" class="card border shadow-sm rounded-4 p-3 p-md-4 position-sticky" style="top: 84px; border-color: #e2e8f0 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h6 class="fw-bold mb-0"><i class="bi bi-funnel text-primary me-1"></i>Bộ lọc nâng cao</h6>
                <a href="{{ route('products.index') }}" class="small text-decoration-none fw-semibold">Đặt lại</a>
            </div>

            <div class="mb-3">
                <label for="filter_q" class="form-label small fw-semibold">Từ khóa</label>
                <input id="filter_q" type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm rounded-3" placeholder="Tên máy, SKU, CPU...">
            </div>

            <div class="mb-3">
                <label for="filter_category" class="form-label small fw-semibold">Danh mục</label>
                <select id="filter_category" name="category" class="form-select form-select-sm rounded-3">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($selectedCategoryId == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Khoảng giá (₫)</label>
                <div class="row g-2">
                    <div class="col-6">
                        <input type="number" name="min" value="{{ request('min') }}" class="form-control form-control-sm rounded-3" placeholder="Từ" aria-label="Giá tối thiểu">
                    </div>
                    <div class="col-6">
                        <input type="number" name="max" value="{{ request('max') }}" class="form-control form-control-sm rounded-3" placeholder="Đến" aria-label="Giá tối đa">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Thương hiệu</label>
                <div class="d-flex flex-column gap-1" style="max-height: 165px; overflow-y: auto;">
                    @foreach ($brands as $brand)
                        <div class="form-check small">
                            <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $brand->id }}"
                                   id="brand_{{ $brand->id }}"
                                   @checked(in_array($brand->id, (array) request('brand', [])))>
                            <label class="form-check-label text-dark" for="brand_{{ $brand->id }}">{{ $brand->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mb-3">
                <label for="filter_usage" class="form-label small fw-semibold">Nhu cầu sử dụng</label>
                <select id="filter_usage" name="usage" class="form-select form-select-sm rounded-3">
                    <option value="">Mọi nhu cầu</option>
                    @foreach ($usageOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('usage') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label for="filter_ram" class="form-label small fw-semibold">RAM</label>
                    <select id="filter_ram" name="ram" class="form-select form-select-sm rounded-3">
                        <option value="">Tất cả</option>
                        @foreach ($ramOptions as $ram)
                            <option value="{{ $ram }}" @selected(request('ram') == $ram)>{{ $ram }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label for="filter_storage" class="form-label small fw-semibold">Bộ nhớ</label>
                    <select id="filter_storage" name="storage" class="form-select form-select-sm rounded-3">
                        <option value="">Tất cả</option>
                        @foreach ($storageOptions as $storage)
                            <option value="{{ $storage }}" @selected(request('storage') == $storage)>{{ $storage }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="filter_color" class="form-label small fw-semibold">Màu sắc</label>
                <select id="filter_color" name="color" class="form-select form-select-sm rounded-3">
                    <option value="">Mọi màu</option>
                    @foreach ($colorOptions as $color)
                        <option value="{{ $color }}" @selected(request('color') == $color)>{{ $color }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-check mb-3 small">
                <input class="form-check-input" type="checkbox" name="ssd" value="1" id="filter_ssd" @checked(request('ssd'))>
                <label class="form-check-label text-dark" for="filter_ssd">Chỉ ổ cứng SSD / NVMe</label>
            </div>

            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            <button type="submit" class="btn btn-primary btn-sm w-100 py-2 rounded-3 fw-semibold">
                <i class="bi bi-search me-1"></i>Áp dụng bộ lọc
            </button>
        </form>
    </div>

    {{-- Cột Danh sách sản phẩm --}}
    <div class="col-lg-9">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
            @forelse ($products as $product)
                <div class="col">
                    @include('catalog._card', ['product' => $product])
                </div>
            @empty
                <div class="col-12">
                    <div class="card border shadow-sm rounded-4 p-5 text-center">
                        <i class="bi bi-search fs-1 text-muted mb-2"></i>
                        <h5 class="fw-bold">Không tìm thấy sản phẩm nào</h5>
                        <p class="text-muted small mb-3">Thử thay đổi bộ lọc hoặc xóa từ khóa tìm kiếm.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm mx-auto rounded-pill px-4">Xem tất cả sản phẩm</a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
