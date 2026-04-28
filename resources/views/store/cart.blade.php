@extends('store.layouts.app')

@section('title', 'السلة - '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h3 class="fw-bold mb-0">سلة التسوق</h3>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-primary rounded-pill">متابعة التسوق</a>
    </div>

    @if($items->isEmpty())
        <div class="alert alert-info">السلة فارغة.</div>
    @else
        <form method="POST" action="{{ route('cart.update') }}">
            @csrf
            @method('PATCH')

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th style="width:140px;">الكمية</th>
                            <th style="width:150px;">السعر</th>
                            <th style="width:160px;">الإجمالي</th>
                            <th style="width:90px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $row)
                            @php($p = $row['product'])
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $p->image_path ?: 'https://picsum.photos/seed/'.$p->id.'/200/200' }}"
                                             alt="{{ $p->name }}"
                                             style="width:64px;height:64px;object-fit:cover;border-radius:12px;">
                                        <div>
                                            <div class="fw-bold">{{ $p->name }}</div>
                                            <div class="text-secondary small">{{ $p->category?->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="number"
                                           class="form-control"
                                           min="0"
                                           name="items[{{ $p->id }}]"
                                           value="{{ $row['quantity'] }}">
                                    <div class="text-secondary small mt-1">ضع 0 للحذف</div>
                                </td>
                                <td class="fw-bold text-primary">{{ number_format((float)$p->price, 2) }} ج</td>
                                <td class="fw-bold">{{ number_format((float)$row['line_total'], 2) }} ج</td>
                                <td class="text-secondary small">—</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between gap-3">
                <button class="btn btn-primary rounded-pill px-4">تحديث السلة</button>
                <div class="card border-0 bg-light rounded-4" style="min-width:280px;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <div class="text-secondary">المجموع</div>
                            <div class="fw-bold">{{ number_format((float)$subtotal, 2) }} ج</div>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-accent w-100 rounded-pill">
                            إتمام الشراء
                        </a>
                        @guest
                            <div class="text-secondary small mt-2">ملاحظة: يلزم تسجيل الدخول لإتمام الطلب.</div>
                        @endguest
                    </div>
                </div>
            </div>
        </form>
    @endif
@endsection

