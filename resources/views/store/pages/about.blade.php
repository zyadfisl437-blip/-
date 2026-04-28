@extends('store.layouts.app')

@section('title', 'عن المتجر - '.config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h2 class="fw-bold mb-3">عن المتجر</h2>
                    <p class="text-secondary mb-0">
                        {{ config('app.name') }} منصة تجارة إلكترونية عربية حديثة مبنية بـ Laravel وBootstrap RTL
                        لتقديم تجربة تسوق سهلة وسريعة ومتوافقة مع جميع الأجهزة.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

