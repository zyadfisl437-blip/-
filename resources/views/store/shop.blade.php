@extends('store.layouts.app')

@section('title', 'تسوق - '.config('app.name'))

@section('content')
    <div class="row g-4">
        <div class="col-lg-3">
            @include('store.partials.category-sidebar', ['categories' => $categories, 'categorySlug' => $categorySlug])
        </div>

        <div class="col-lg-9">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h3 class="fw-bold mb-0">تسوق</h3>
                <form action="{{ route('shop.index') }}" method="GET" class="d-flex gap-2">
                    @if($categorySlug)
                        <input type="hidden" name="category" value="{{ $categorySlug }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="بحث...">
                    <button class="btn btn-primary">بحث</button>
                </form>
            </div>

            <div class="row g-3">
                @forelse($products as $product)
                    <div class="col-6 col-md-4 col-xl-3">
                        @include('store.partials.product-card', ['product' => $product])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">لا توجد منتجات مطابقة.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center custom-pagination">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection

