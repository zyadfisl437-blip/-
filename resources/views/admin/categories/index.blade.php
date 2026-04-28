@extends('admin.layouts.app')

@section('title', 'التصنيفات')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">التصنيفات</h3>
        <a class="btn btn-primary rounded-pill" href="{{ route('admin.categories.create') }}">
            <i class="bi bi-plus"></i> إضافة تصنيف
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>مفعل</th>
                        <th>ترتيب</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($categories as $c)
                        <tr>
                            <td>{{ $c->id }}</td>
                            <td class="fw-bold">{{ $c->name }}</td>
                            <td>
                                @if($c->is_active)
                                    <span class="badge bg-success">نعم</span>
                                @else
                                    <span class="badge bg-secondary">لا</span>
                                @endif
                            </td>
                            <td>{{ $c->sort_order }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-primary">تعديل</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('حذف التصنيف؟')">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $categories->links() }}
        </div>
    </div>
@endsection

