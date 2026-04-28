@extends('admin.layouts.app')

@section('title', 'المنتجات')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h3 class="fw-bold mb-0">المنتجات</h3>
        <div class="d-flex gap-2">
            <form class="d-flex gap-2" method="GET">
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="بحث بالاسم">
                <button class="btn btn-outline-primary">بحث</button>
            </form>
            <a class="btn btn-primary rounded-pill" href="{{ route('admin.products.create') }}">
                <i class="bi bi-plus"></i> إضافة منتج
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>المنتج</th>
                        <th>القسم</th>
                        <th>السعر</th>
                        <th>مفعل</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td class="fw-bold">{{ $p->name }}</td>
                            <td class="text-secondary">{{ $p->category?->name }}</td>
                            <td class="fw-bold text-primary">{{ number_format((float)$p->price, 2) }} ج</td>
                            <td>
                                @if($p->is_active)
                                    <span class="badge bg-success">نعم</span>
                                @else
                                    <span class="badge bg-secondary">لا</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-primary">تعديل</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('حذف المنتج؟')">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        </div>
    </div>
@endsection

