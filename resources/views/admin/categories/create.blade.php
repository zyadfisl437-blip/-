@extends('admin.layouts.app')

@section('title', 'إضافة تصنيف')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">إضافة تصنيف</h3>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary rounded-pill">رجوع</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">الاسم</label>
                        <input name="name" class="form-control" required value="{{ old('name') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الترتيب</label>
                        <input name="sort_order" type="number" class="form-control" value="{{ old('sort_order', 0) }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">مفعل</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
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
                    <button class="btn btn-primary rounded-pill px-4">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection

