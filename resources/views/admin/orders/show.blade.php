@extends('admin.layouts.app')

@section('title', 'عرض طلب')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-0">طلب: {{ $order->number }}</h3>
            <div class="text-secondary">الإجمالي: <span class="fw-bold text-primary">{{ number_format((float)$order->total, 2) }} ج</span></div>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary rounded-pill">رجوع</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="fw-bold mb-2">بيانات الشحن</div>
                    @php($addr = $order->shipping_address ?? [])
                    <div class="text-secondary small d-grid gap-1">
                        <div><strong>الاسم:</strong> {{ $addr['full_name'] ?? '-' }}</div>
                        <div><strong>الهاتف:</strong> {{ $addr['phone'] ?? '-' }}</div>
                        <div><strong>المدينة:</strong> {{ $addr['city'] ?? '-' }}</div>
                        <div><strong>العنوان:</strong> {{ $addr['address'] ?? '-' }}</div>
                    </div>
                    <hr>
                    <div class="fw-bold mb-2">الحالة</div>
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select">
                            @foreach(['pending'=>'pending','paid'=>'paid','shipped'=>'shipped','delivered'=>'delivered','cancelled'=>'cancelled'] as $k=>$v)
                                <option value="{{ $k }}" {{ $order->status === $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary">تحديث</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="fw-bold mb-3">عناصر الطلب</div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th style="width:140px;">السعر</th>
                                    <th style="width:120px;">الكمية</th>
                                    <th style="width:160px;">الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $it)
                                    <tr>
                                        <td class="fw-bold">{{ $it->product_name }}</td>
                                        <td class="text-primary fw-bold">{{ number_format((float)$it->unit_price, 2) }} ج</td>
                                        <td>{{ $it->quantity }}</td>
                                        <td class="fw-bold">{{ number_format((float)$it->line_total, 2) }} ج</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end">
                        <div class="text-end">
                            <div class="text-secondary">Subtotal: {{ number_format((float)$order->subtotal, 2) }} ج</div>
                            <div class="text-secondary">Shipping: {{ number_format((float)$order->shipping, 2) }} ج</div>
                            <div class="fw-bold fs-5">Total: {{ number_format((float)$order->total, 2) }} ج</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

