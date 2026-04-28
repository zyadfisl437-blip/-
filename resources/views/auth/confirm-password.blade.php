<x-guest-layout>
    <h4 class="fw-bold mb-3">تأكيد كلمة المرور</h4>
    <p class="text-secondary">هذه منطقة محمية. من فضلك أدخل كلمة المرور للمتابعة.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="d-grid gap-3">
        @csrf
        <div>
            <label for="password" class="form-label">كلمة المرور</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password">
            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary rounded-pill">تأكيد</button>
    </form>
</x-guest-layout>
