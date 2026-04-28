@extends('admin.layouts.app')

@section('title', 'تعديل منتج')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">تعديل منتج</h3>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary rounded-pill">رجوع</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.products.update', $product) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">القسم</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ $product->category_id === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">اسم المنتج</label>
                        <input name="name" class="form-control" required value="{{ old('name', $product->name) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">السعر</label>
                        <input name="price" type="number" step="0.01" class="form-control" required value="{{ old('price', $product->price) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">سعر قبل الخصم</label>
                        <input name="compare_at_price" type="number" step="0.01" class="form-control" value="{{ old('compare_at_price', $product->compare_at_price) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">المخزون</label>
                        <input name="stock" type="number" class="form-control" value="{{ old('stock', $product->stock) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SKU</label>
                        <input name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">رابط الصورة (اختياري)</label>
                        <input name="image_path" class="form-control" value="{{ old('image_path', $product->image_path) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                            <label class="form-check-label">مفعل</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}>
                            <label class="form-check-label">مميز</label>
                        </div>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger mt-3 mb-0">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-3">
                    <button class="btn btn-primary rounded-pill px-4">تحديث</button>
                </div>
            </form>
        </div>
    </div>
@endsection

