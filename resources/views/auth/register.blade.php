<x-guest-layout>
    <h4 class="fw-bold mb-3">إنشاء حساب</h4>

    <form method="POST" action="{{ route('register') }}" class="d-grid gap-3">
        @csrf

        <div>
            <label class="form-label">الاسم</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus autocomplete="name">
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="form-label">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autocomplete="username">
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="form-label">كلمة المرور</label>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="form-label">تأكيد كلمة المرور</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
            @error('password_confirmation')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary rounded-pill">تسجيل</button>

        <div class="text-center">
            <a class="text-secondary" href="{{ route('login') }}">لديك حساب بالفعل؟ تسجيل الدخول</a>
        </div>
    </form>
</x-guest-layout>
