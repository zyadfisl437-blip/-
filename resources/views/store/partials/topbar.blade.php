<div class="topbar py-2">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
            <span>أهلاً بك في <strong>{{ config('app.name') }}</strong></span>
            <span class="d-none d-md-inline">|</span>
            <span class="d-none d-md-inline offer-chip">يوجد اليوم تخفيضات على كـل موقع</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <a href="#" class="d-inline-flex align-items-center gap-1">
                <i class="bi bi-translate"></i>
                <span>العربية</span>
            </a>

            @auth
                <a href="{{ route('profile.edit') }}" class="d-inline-flex align-items-center gap-1">
                    <i class="bi bi-person"></i>
                    <span>{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">تسجيل خروج</button>
                </form>
            @else
                <a href="{{ route('login') }}">تسجيل الدخول</a>
                <a href="{{ route('register') }}">إنشاء حساب</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="position-relative d-inline-flex align-items-center gap-1">
                <i class="bi bi-cart3 fs-6 text-primary"></i>
                <span>السلة</span>
                @php($count = app(\App\Services\Cart::class)->count())
                @if($count > 0)
                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-warning text-dark">
                        {{ $count }}
                    </span>
                @endif
            </a>
        </div>
    </div>
</div>

