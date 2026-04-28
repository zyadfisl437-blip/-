@extends('store.layouts.app')

@section('title', 'تم الطلب - '.config('app.name'))

@section('content')
    <div class="text-center py-5">
        <div class="display-6 fw-bold mb-2">تم إنشاء الطلب بنجاح</div>
        <p class="text-secondary mb-4">رقم الطلب: <strong>{{ $order->number }}</strong></p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('shop.index') }}" class="btn btn-primary rounded-pill px-4">متابعة التسوق</a>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary rounded-pill px-4">عرض الطلب في الأدمن</a>
                @endif
            @endauth
        </div>
    </div>
@endsection

