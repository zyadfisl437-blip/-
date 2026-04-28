<div class="category-sidebar">
    <div class="category-title">
        الأقسام
    </div>
    <div class="list-group list-group-flush">
        <a href="{{ route('shop.index') }}"
           class="list-group-item list-group-item-action {{ ($categorySlug ?? '') === '' ? 'active' : '' }}">
            كل المنتجات
        </a>
        @foreach(($categories ?? []) as $cat)
            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}"
               class="list-group-item list-group-item-action {{ ($categorySlug ?? '') === $cat->slug ? 'active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

