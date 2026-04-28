<x-guest-layout>
    <h4 class="fw-bold mb-3">تسجيل الدخول</h4>

    @if (session('status'))
        <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="d-grid gap-3">
        @csrf

        <div>
            <label class="form-label">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="form-label">كلمة المرور</label>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="form-check">
            <input class="form-check-input" id="remember_me" type="checkbox" name="remember">
            <label class="form-check-label" for="remember_me">تذكرني</label>
        </div>

        <button class="btn btn-primary rounded-pill">دخول</button>

        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a class="text-secondary" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
            @endif
            <a class="text-secondary" href="{{ route('register') }}">إنشاء حساب</a>
        </div>
    </form>
</x-guest-layout>
