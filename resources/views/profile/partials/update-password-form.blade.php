<section>
    <div class="mb-3">
        <h4 class="fw-bold mb-1">تغيير كلمة المرور</h4>
        <p class="text-secondary mb-0">استخدم كلمة مرور قوية وطويلة للحفاظ على أمان حسابك.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3">
        @csrf
        @method('PUT')

        <div>
            <label for="update_password_current_password" class="form-label">كلمة المرور الحالية</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
            @if($errors->updatePassword->has('current_password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="form-label">كلمة المرور الجديدة</label>
            <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
            @if($errors->updatePassword->has('password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="form-label">تأكيد كلمة المرور</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            @if($errors->updatePassword->has('password_confirmation'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-primary rounded-pill px-4">حفظ كلمة المرور</button>
            @if (session('status') === 'password-updated')
                <div class="text-success small">تم تحديث كلمة المرور.</div>
            @endif
        </div>
    </form>
</section>
