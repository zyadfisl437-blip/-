<div class="mainbar py-3">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-lg-3 col-md-4">
                <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
                    <span class="brand-badge">
                        <i class="bi bi-cart-fill fs-5"></i>
                    </span>
                    <span class="brand fs-4">{{ config('app.name') }}</span>
                </a>
            </div>

            <div class="col-lg-5 col-md-8">
                <form action="{{ route('shop.index') }}" method="GET" class="search-pill d-flex align-items-center gap-2">
                    <i class="bi bi-search text-secondary"></i>
                    <input type="text" name="q" value="{{ request('q') }}" class="flex-grow-1" placeholder="ابحث عن منتج...">
                    <button class="btn btn-sm btn-primary px-4">بحث</button>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="d-flex justify-content-lg-end align-items-center gap-3 flex-wrap main-nav-links">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
                    <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}">تسوق</a>
                    <a href="{{ route('pages.about') }}" class="{{ request()->routeIs('pages.about') ? 'active' : '' }}">عن المتجر</a>
                    <a href="{{ route('pages.contact') }}" class="{{ request()->routeIs('pages.contact') ? 'active' : '' }}">التواصل</a>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill btn-sm">الأدمن</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

