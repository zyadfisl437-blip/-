@props(['product'])

<div class="product-card h-100">
    <div class="product-card-shell h-100 d-flex flex-column">
        <div class="card-img-wrap">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                <img src="{{ (str_contains($product->image_path, 'placeholder') || str_contains($product->image_path, 'lorempixel')) ? 'https://picsum.photos/seed/'.$product->id.'/600/600' : ($product->image_path ?: 'https://picsum.photos/seed/'.$product->id.'/600/600') }}"
                     alt="{{ $product->name }}"
                     onerror="this.onerror=null;this.src='https://picsum.photos/seed/{{ $product->id }}/600/600';">
            </a>
        </div>

        <div class="card-body">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark">
                <div class="product-title">{{ $product->name }}</div>
            </a>
        </div>

        <div class="price-ribbon mt-auto">
            <span class="product-name-ribbon">{{ \Illuminate\Support\Str::limit($product->name, 24) }}</span>
            @if($product->compare_at_price)
                <div class="compare">{{ number_format((float)$product->compare_at_price, 0) }} ج</div>
            @endif
            <span class="price">{{ number_format((float)$product->price, 0) }} ج</span>
        </div>

        <div class="px-2 pt-3 d-grid gap-2">
            <form method="POST" action="{{ route('cart.add') }}" class="d-grid">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button class="btn btn-accent w-100 rounded-pill btn-sm">
                    <i class="bi bi-cart-plus"></i>
                    إضافة للسلة
                </button>
            </form>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary rounded-pill btn-sm">
                تفاصيل
            </a>
        </div>
    </div>
</div>

