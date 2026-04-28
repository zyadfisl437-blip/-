@extends('store.layouts.app')

@section('title', 'حسابي - '.config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-2">مرحبًا {{ auth()->user()->name }}</h3>
                    <p class="text-secondary mb-4">تم تسجيل دخولك بنجاح ويمكنك الآن إدارة حسابك أو متابعة التسوق.</p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary rounded-pill px-4">إعدادات الحساب</a>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-primary rounded-pill px-4">تصفح المنتجات</a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark rounded-pill px-4">لوحة الأدمن</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
