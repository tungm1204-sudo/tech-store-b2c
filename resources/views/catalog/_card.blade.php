@php
    $price = number_format($product->effective_price, 0, ',', '.');
    $thumbSrc = $product->thumbnail
        ? (\Illuminate\Support\Str::startsWith($product->thumbnail, ['http://', 'https://'])
            ? $product->thumbnail
            : asset($product->thumbnail))
        : null;
@endphp

<a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark d-block h-100">
    <div class="card h-100 border-0 shadow-sm rounded-4 product-card">
        <div class="bg-light rounded-top-4 p-3 text-center d-flex align-items-center justify-content-center" style="height:190px">
            @if ($thumbSrc)
                <img src="{{ $thumbSrc }}" alt="{{ $product->name }}"
                     class="img-fluid h-100" style="object-fit:contain">
            @else
                <i class="bi bi-laptop fs-1 text-secondary opacity-50"></i>
            @endif
        </div>
        <div class="card-body d-flex flex-column">
            <small class="text-primary fw-semibold">{{ $product->brand->name ?? '' }}</small>
            <h6 class="fw-bold mt-1 mb-2 text-truncate-2">{{ $product->name }}</h6>
            <div class="mt-auto">
                <span class="fw-bold text-danger">{{ $price }} đ</span>
                @if ($product->discount_percent > 0)
                    <small class="text-muted text-decoration-line-through ms-1">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </small>
                    <span class="badge bg-danger-subtle text-danger-emphasis ms-1">-{{ $product->discount_percent }}%</span>
                @endif
            </div>
        </div>
    </div>
</a>
