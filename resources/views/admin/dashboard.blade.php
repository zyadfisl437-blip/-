@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-secondary">عدد المنتجات</div>
                    <div class="fw-bold fs-3">{{ $stats['products'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-secondary">إجمالي الطلبات</div>
                    <div class="fw-bold fs-3">{{ $stats['orders'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-secondary">طلبات قيد الانتظار</div>
                    <div class="fw-bold fs-3">{{ $stats['pending_orders'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">آخر الطلبات</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الرقم</th>
                            <th>الحالة</th>
                            <th>الإجمالي</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestOrders as $o)
                            <tr>
                                <td>{{ $o->id }}</td>
                                <td class="fw-bold">{{ $o->number }}</td>
                                <td><span class="badge bg-secondary">{{ $o->status }}</span></td>
                                <td class="fw-bold text-primary">{{ number_format((float)$o->total, 2) }} ج</td>
                                <td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">عرض</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary">لا توجد طلبات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

