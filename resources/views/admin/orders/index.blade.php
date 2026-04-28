@extends('admin.layouts.app')

@section('title', 'الطلبات')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">الطلبات</h3>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>الرقم</th>
                        <th>الحالة</th>
                        <th>الإجمالي</th>
                        <th>التاريخ</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $o)
                        <tr>
                            <td>{{ $o->id }}</td>
                            <td class="fw-bold">{{ $o->number }}</td>
                            <td><span class="badge bg-secondary">{{ $o->status }}</span></td>
                            <td class="fw-bold text-primary">{{ number_format((float)$o->total, 2) }} ج</td>
                            <td class="text-secondary">{{ $o->created_at?->format('Y-m-d H:i') }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $o) }}">عرض</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $orders->links() }}
        </div>
    </div>
@endsection

