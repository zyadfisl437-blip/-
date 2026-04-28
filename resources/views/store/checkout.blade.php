@extends('store.layouts.app')

@section('title', 'إتمام الشراء - '.config('app.name'))

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <h3 class="fw-bold mb-3">بيانات الشحن</h3>

            <form method="POST" action="{{ route('checkout.place') }}" class="card border-0 bg-light rounded-4">
                @csrf
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">الاسم بالكامل</label>
                            <input name="full_name" class="form-control" required value="{{ old('full_name', auth()->user()->name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الهاتف</label>
                            <input name="phone" class="form-control" required value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">المدينة</label>
                            <input name="city" class="form-control" required value="{{ old('city') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">طريقة الدفع</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cod" selected>الدفع عند الاستلام</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">العنوان</label>
                            <input name="address" class="form-control" required value="{{ old('address') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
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

                    <div class="mt-3 d-flex justify-content-end">
                        <button class="btn btn-accent rounded-pill px-4">تأكيد الطلب</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <h3 class="fw-bold mb-3">ملخص الطلب</h3>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-grid gap-2 mb-3">
                        @foreach($items as $row)
                            <div class="d-flex justify-content-between">
                                <div class="text-truncate" style="max-width:75%;">
                                    {{ $row['product']->name }} <span class="text-secondary">× {{ $row['quantity'] }}</span>
                                </div>
                                <div class="fw-bold">{{ number_format((float)$row['line_total'], 2) }} ج</div>
                            </div>
                        @endforeach
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <div class="text-secondary">المجموع</div>
                        <div class="fw-bold">{{ number_format((float)$subtotal, 2) }} ج</div>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <div class="text-secondary">الشحن</div>
                        <div class="fw-bold">{{ number_format((float)$shipping, 2) }} ج</div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div class="fw-bold">الإجمالي</div>
                        <div class="fw-bold text-primary">{{ number_format((float)$total, 2) }} ج</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

