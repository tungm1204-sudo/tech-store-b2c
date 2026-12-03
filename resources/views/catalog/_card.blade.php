@php
    $price = number_format($product->effective_price, 0, ',', '.');
    $thumbSrc = $product->thumbnail
        ? (\Illuminate\Support\Str::startsWith($product->thumbnail, ['http://', 'https://'])
            ? $product->thumbnail
            : asset(ltrim($product->thumbnail, '/')))
        : null;
    $specs = collect([
        $product->cpu ? \Illuminate\Support\Str::limit($product->cpu, 20) : null,
        $product->ram,
        $product->rom,
    ])->filter(fn ($v) => filled($v) && strtoupper(trim((string) $v)) !== 'N/A');
    $reviewCount = $product->approved_reviews_count ?? 0;
    $avgRating = $product->approved_reviews_avg_rating ?? 0;
@endphp

<div class="ts-product-card h-100 d-flex flex-column">
    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark d-flex flex-column h-100">
        <div class="ts-product-stage">
            @if ($product->discount_percent > 0)
                <span class="ts-product-badge-discount">-{{ $product->discount_percent }}%</span>
            @endif
            @if ((float) $product->effective_price >= 5000000)
                <span class="ts-product-badge-installment">{{ __('shop.installment_zero') }}</span>
            @endif

            @if ($thumbSrc)
                <img src="{{ $thumbSrc }}" alt="{{ $product->name }}" class="ts-product-img">
            @else
                <i class="bi bi-laptop fs-1 text-secondary opacity-50"></i>
            @endif
        </div>

        <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="small text-primary fw-semibold mb-1" style="font-size: 0.74rem;">
                {{ $product->brand->name ?? 'TechStore' }}
                @if($product->category)
                    @php
                        $cardCatLabel = \Illuminate\Support\Facades\Lang::has('shop.cat_' . $product->category->slug)
                            ? __('shop.cat_' . $product->category->slug)
                            : $product->category->name;
                    @endphp
                    <span class="text-muted fw-normal">• {{ $cardCatLabel }}</span>
                @endif
            </div>

            <h6 class="fw-bold mb-2 ts-text-clamp-2 text-dark" style="font-size: 0.93rem; line-height: 1.38;">
                {{ $product->name }}
            </h6>

            @if ($specs->isNotEmpty())
                <div class="mb-2">
                    @foreach ($specs->take(3) as $specVal)
                        <span class="spec-pill">{{ $specVal }}</span>
                    @endforeach
                </div>
            @endif

            <div class="mt-auto pt-2 border-top">
                <div class="d-flex align-items-baseline flex-wrap gap-2 mb-1">
                    <span class="fw-bold text-danger ts-tabular" style="font-size: 1.05rem;">{{ $price }}₫</span>
                    @if ($product->discount_percent > 0)
                        <small class="text-muted text-decoration-line-through ts-tabular">
                            {{ number_format($product->price, 0, ',', '.') }}₫
                        </small>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center small text-muted mt-1" style="font-size: 0.76rem;">
                    <span>
                        <i class="bi bi-star-fill text-warning me-1"></i>
                        @if ($reviewCount > 0)
                            <strong class="text-dark">{{ number_format((float) $avgRating, 1) }}</strong> ({{ $reviewCount }})
                        @else
                            <span>{{ __('shop.new_badge') }}</span>
                        @endif
                    </span>
                    <span class="{{ $product->stock_quantity > 0 ? 'text-success' : 'text-danger' }} fw-medium">
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem; vertical-align: middle;"></i>{{ $product->stock_quantity > 0 ? __('shop.in_stock', ['count' => $product->stock_quantity]) : __('shop.out_of_stock') }}
                    </span>
                </div>
            </div>
        </div>
    </a>
</div>
