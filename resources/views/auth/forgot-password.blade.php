<x-guest-layout>
    <h4 class="fw-bold mb-3">استعادة كلمة المرور</h4>
    <p class="text-secondary">أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة تعيين كلمة المرور.</p>

    @if (session('status'))
        <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="d-grid gap-3">
        @csrf
        <div>
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary rounded-pill">إرسال رابط الاستعادة</button>
    </form>
</x-guest-layout>
