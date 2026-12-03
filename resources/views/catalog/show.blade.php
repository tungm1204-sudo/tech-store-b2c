@extends('layouts.app')

@section('title', $product->name . ' - TechStore B2C')

@push('styles')
<style>
    .ts-pdp-card {
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
    .ts-pdp-stage {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        min-height: 360px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        position: relative;
    }
    .ts-pdp-stage img {
        max-height: 310px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        border-radius: 12px;
    }
    .ts-pdp-thumb {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 4px;
        background: #ffffff;
        transition: border-color 0.15s ease;
    }
    .ts-pdp-thumb.is-active,
    .ts-pdp-thumb:hover {
        border-color: #2563eb;
    }
    .ts-pdp-price-box {
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 16px;
        padding: 16px 18px;
    }
    .ts-variant-label {
        border: 1.5px solid #cbd5e1 !important;
        color: #1e293b !important;
        background: #ffffff;
        padding: 8px 14px;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .btn-check:checked + .ts-variant-label {
        border-color: #2563eb !important;
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.14);
    }
    .ts-qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }
    .ts-qty-stepper button {
        border: 0;
        background: #f8fafc;
        width: 36px;
        height: 40px;
        font-weight: 700;
        color: #334155;
    }
    .ts-qty-stepper button:hover:not(:disabled) {
        background: #e2e8f0;
    }
    .ts-qty-stepper input {
        border: 0;
        width: 52px;
        height: 40px;
        text-align: center;
        font-weight: 600;
    }
    .ts-assurance-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .ts-assurance-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        font-size: 0.8rem;
        color: #334155;
    }
</style>
@endpush

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Sản phẩm</a></li>
        @if($product->category)
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->name, 48) }}</li>
    </ol>
</nav>

<div class="ts-pdp-card p-3 p-md-4 mb-4">
    <div class="row g-4">
        {{-- Cột Ảnh sản phẩm --}}
        <div class="col-lg-5">
            @php
                $mainImg = $product->thumbnail
                    ? (\Illuminate\Support\Str::startsWith($product->thumbnail, ['http://', 'https://'])
                        ? $product->thumbnail
                        : asset(ltrim($product->thumbnail, '/')))
                    : null;
            @endphp
            <div class="ts-pdp-stage mb-3">
                @if ($product->discount_percent > 0)
                    <span class="badge bg-danger rounded-pill position-absolute top-0 start-0 m-3 px-3 py-2">
                        Giảm {{ $product->discount_percent }}%
                    </span>
                @endif
                @if ($mainImg)
                    <img id="mainProductImg" src="{{ $mainImg }}" alt="{{ $product->name }}" class="img-fluid">
                @else
                    <i class="bi bi-laptop display-1 text-secondary opacity-50"></i>
                @endif
            </div>

            @if($product->images->count() > 1)
                <div class="d-flex gap-2 flex-wrap">
                    @foreach($product->images as $idx => $img)
                        @php
                            $imgUrl = \Illuminate\Support\Str::startsWith($img->image_path, ['http://', 'https://'])
                                ? $img->image_path
                                : asset(ltrim($img->image_path, '/'));
                        @endphp
                        <button type="button" class="ts-pdp-thumb {{ $idx === 0 ? 'is-active' : '' }}" data-pdp-thumb="{{ $imgUrl }}">
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" width="58" height="58" style="object-fit: contain; border-radius: 8px;">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Cột Thông tin & Buy Box --}}
        <div class="col-lg-7">
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                @if($product->brand)<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3">{{ $product->brand->name }}</span>@endif
                @if($product->category)<span class="badge bg-light text-dark border rounded-pill px-3">{{ $product->category->name }}</span>@endif
                <small class="text-muted ms-auto">SKU: <code>{{ $product->sku }}</code></small>
            </div>

            <h1 class="h3 fw-bold mb-2 text-dark">{{ $product->name }}</h1>

            <div class="d-flex align-items-center flex-wrap gap-3 small mb-3">
                <a href="#reviews-section" class="text-decoration-none text-dark">
                    <i class="bi bi-star-fill text-warning me-1"></i>
                    <strong>{{ $product->approved_reviews_count > 0 ? number_format($product->approved_reviews_avg_rating, 1) : '0.0' }}</strong>
                    <span class="text-muted">({{ $product->approved_reviews_count }} đánh giá)</span>
                </a>
                <span class="text-muted">•</span>
                <span class="text-muted">Đã bán: <strong class="text-dark ts-tabular">{{ $product->sold_count }}</strong></span>
                <span class="text-muted">•</span>
                <span class="text-success fw-medium"><i class="bi bi-shield-check me-1"></i>Bảo hành {{ $product->warranty_months ?? 12 }} tháng</span>
            </div>

            <div class="ts-pdp-price-box mb-3">
                <div class="d-flex align-items-baseline gap-2 flex-wrap">
                    <span id="livePrice" class="display-6 fw-bold text-danger ts-tabular">{{ number_format($product->effective_price, 0, ',', '.') }}₫</span>
                    @if ($product->discount_percent > 0)
                        <span class="text-muted text-decoration-line-through fs-5 ts-tabular">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                        <span class="badge bg-danger rounded-pill">-{{ $product->discount_percent }}%</span>
                    @endif
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                    <div class="small" id="liveStock">
                        @if($product->stock_quantity > 0)
                            <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Còn hàng ({{ $product->stock_quantity }} sản phẩm)</span>
                        @else
                            <span class="text-danger fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>Tạm hết hàng</span>
                        @endif
                    </div>
                    <div class="small text-primary fw-medium ts-tabular" id="liveInstallment">
                        <i class="bi bi-credit-card me-1"></i>Trả góp 0%: từ {{ number_format(ceil($product->effective_price / 12), 0, ',', '.') }}₫/tháng
                    </div>
                </div>
            </div>

            @if($product->short_description)
                <p class="text-secondary mb-3">{{ $product->short_description }}</p>
            @endif

            {{-- Form Thêm vào giỏ hàng --}}
            @if(Route::has('cart.add'))
                <form action="{{ route('cart.add') }}" method="POST" class="border rounded-4 p-3 p-md-4 bg-white mb-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @if($product->variants->isNotEmpty())
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Chọn phiên bản / cấu hình *</label>
                            @php $firstAvailableVariantId = $product->variants->firstWhere('stock_quantity', '>', 0)?->id; @endphp
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($product->variants as $variant)
                                    @php
                                        $vPrice = max(0, (float) $product->effective_price + (float) $variant->price_adjustment);
                                        $disabled = $variant->stock_quantity <= 0;
                                    @endphp
                                    <input type="radio" class="btn-check variant-radio" name="variant_id"
                                           id="variant_{{ $variant->id }}" value="{{ $variant->id }}"
                                           data-price="{{ $vPrice }}"
                                           data-stock="{{ $variant->stock_quantity }}"
                                           @checked(!$disabled && $variant->id === $firstAvailableVariantId)
                                           @disabled($disabled) required>
                                    <label class="btn ts-variant-label btn-sm rounded-3" for="variant_{{ $variant->id }}">
                                        {{ $variant->variant_name }}
                                        @if((float) $variant->price_adjustment > 0)
                                            <small class="text-muted">(+{{ number_format($variant->price_adjustment, 0, ',', '.') }}₫)</small>
                                        @endif
                                        @if($disabled) <small class="text-danger">(Hết)</small> @endif
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <label for="qtyInput" class="form-label small fw-semibold mb-0">Số lượng:</label>
                            <div class="ts-qty-stepper">
                                <button type="button" id="qtyMinus" aria-label="Giảm số lượng" @disabled($product->stock_quantity <= 0)>−</button>
                                <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="{{ max(1, $product->stock_quantity) }}"
                                       class="ts-tabular" @disabled($product->stock_quantity <= 0)>
                                <button type="button" id="qtyPlus" aria-label="Tăng số lượng" @disabled($product->stock_quantity <= 0)>+</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1 rounded-3 fw-semibold" @disabled($product->stock_quantity <= 0)>
                            <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ hàng
                        </button>
                    </div>
                </form>
            @endif

            <div class="ts-assurance-grid mb-3">
                <div class="ts-assurance-item"><i class="bi bi-shield-check text-primary me-2"></i>Bảo hành chính hãng {{ $product->warranty_months ?? 12 }} tháng</div>
                <div class="ts-assurance-item"><i class="bi bi-arrow-repeat text-success me-2"></i>Lỗi 1 đổi 1 theo quy chuẩn RMA</div>
                <div class="ts-assurance-item"><i class="bi bi-truck text-info me-2"></i>Freeship cho đơn từ 5.000.000₫</div>
                <div class="ts-assurance-item"><i class="bi bi-qr-code text-warning me-2"></i>Hỗ trợ VietQR &amp; thu hộ COD</div>
            </div>

            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách sản phẩm
            </a>
        </div>
    </div>
</div>

{{-- Mô tả & Thông số kỹ thuật --}}
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="ts-pdp-card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-file-text text-primary me-2"></i>Mô tả sản phẩm</h5>
            <div class="text-secondary" style="line-height: 1.75;">
                {!! nl2br(e($product->description ?: $product->short_description ?: 'Đang cập nhật mô tả chi tiết.')) !!}
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="ts-pdp-card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-cpu text-primary me-2"></i>Thông số kỹ thuật</h5>
            <table class="table table-sm table-striped mb-0 small">
                <tbody>
                    <tr><th class="text-muted w-35">CPU / Chip</th><td>{{ $product->cpu ?: '—' }}</td></tr>
                    <tr><th class="text-muted">RAM</th><td>{{ $product->ram ?: '—' }}</td></tr>
                    <tr><th class="text-muted">Bộ nhớ (ROM)</th><td>{{ $product->rom ?: '—' }}</td></tr>
                    <tr><th class="text-muted">Đồ họa (GPU)</th><td>{{ $product->gpu ?: '—' }}</td></tr>
                    <tr><th class="text-muted">Màn hình</th><td>{{ $product->screen ?: '—' }}</td></tr>
                    <tr><th class="text-muted">Pin / Sạc</th><td>{{ $product->battery ?: '—' }}</td></tr>
                    <tr><th class="text-muted">Bảo hành</th><td>{{ $product->warranty_months ?? 12 }} tháng chính hãng</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Khối Đánh giá & Bình luận Verified Purchase --}}
@includeIf('reviews._section', ['product' => $product])
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
document.addEventListener('DOMContentLoaded', function () {
    const mainImg = document.getElementById('mainProductImg');
    document.querySelectorAll('[data-pdp-thumb]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (mainImg) {
                mainImg.src = btn.getAttribute('data-pdp-thumb');
            }
            document.querySelectorAll('[data-pdp-thumb]').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
        });
    });

    const radios = document.querySelectorAll('.variant-radio');
    const livePrice = document.getElementById('livePrice');
    const liveInstallment = document.getElementById('liveInstallment');
    const liveStock = document.getElementById('liveStock');
    const qtyInput = document.getElementById('qtyInput');
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const fmt = new Intl.NumberFormat('vi-VN');

    function syncVariant(radio) {
        if (!radio || !livePrice) return;
        const price = Number(radio.dataset.price || 0);
        const stock = Number(radio.dataset.stock || 0);
        livePrice.textContent = fmt.format(price) + '₫';
        if (liveInstallment) {
            const perMonth = Math.ceil(price / 12);
            liveInstallment.innerHTML = '<i class="bi bi-credit-card me-1"></i>' + @json(app()->getLocale() === 'en' ? '0% Installment: from ' : 'Trả góp 0%: từ ') + fmt.format(perMonth) + @json(app()->getLocale() === 'en' ? '₫/month' : '₫/tháng');
        }
        if (liveStock) {
            liveStock.innerHTML = stock > 0
                ? '<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>' + @json(app()->getLocale() === 'en' ? 'Variant: ' : 'Phiên bản còn ') + stock + @json(app()->getLocale() === 'en' ? ' in stock' : ' sản phẩm') + '</span>'
                : '<span class="text-danger fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>' + @json(app()->getLocale() === 'en' ? 'Variant temporarily out of stock' : 'Phiên bản tạm hết hàng') + '</span>';
        }
        if (qtyInput && stock > 0) {
            qtyInput.max = stock;
            if (Number(qtyInput.value) > stock) qtyInput.value = stock;
        }
    }

    radios.forEach(function (r) {
        r.addEventListener('change', function () { syncVariant(r); });
        if (r.checked) syncVariant(r);
    });

    if (qtyInput && qtyMinus && qtyPlus) {
        qtyMinus.addEventListener('click', function () {
            const cur = Number(qtyInput.value || 1);
            if (cur > 1) qtyInput.value = cur - 1;
        });
        qtyPlus.addEventListener('click', function () {
            const cur = Number(qtyInput.value || 1);
            const max = Number(qtyInput.max || 99);
            if (cur < max) qtyInput.value = cur + 1;
        });
    }
});
</script>
@endpush
