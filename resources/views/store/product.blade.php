@extends('store.layouts.app')

@section('title', $product->name.' - '.config('app.name'))

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="{{ (str_contains($product->image_path, 'placeholder') || str_contains($product->image_path, 'lorempixel')) ? 'https://picsum.photos/seed/'.$product->id.'/900/900' : ($product->image_path ?: 'https://picsum.photos/seed/'.$product->id.'/900/900') }}"
                     alt="{{ $product->name }}" style="width:100%; height:420px; object-fit:cover;"
                     onerror="this.onerror=null;this.src='https://picsum.photos/seed/{{ $product->id }}/900/900';">
            </div>
        </div>
        <div class="col-lg-7">
            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
            <div class="text-secondary mb-3">القسم: {{ $product->category->name }}</div>

            <div class="d-flex align-items-end gap-2 mb-3">
                <div class="fs-3 fw-bold text-primary">{{ number_format((float)$product->price, 2) }} ج</div>
                @if($product->compare_at_price)
                    <div class="text-secondary text-decoration-line-through">{{ number_format((float)$product->compare_at_price, 2) }} ج</div>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-2 align-items-center">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:110px;">
                    <button class="btn btn-accent rounded-pill px-4">
                        <i class="bi bi-cart-plus"></i>
                        إضافة للسلة
                    </button>
                </form>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-primary rounded-pill px-4">عرض السلة</a>
            </div>

            <div class="card border-0 bg-light rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-2">وصف المنتج</h5>
                    <div class="text-secondary">
                        {{ $product->description ?: 'وصف المنتج غير متوفر حالياً.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <div class="mt-5">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="fw-bold mb-0">منتجات مشابهة</h4>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="btn btn-outline-primary rounded-pill">عرض المزيد</a>
            </div>
            <div class="row g-3">
                @foreach($related as $p)
                    <div class="col-6 col-md-4 col-xl-3">
                        @include('store.partials.product-card', ['product' => $p])
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection

