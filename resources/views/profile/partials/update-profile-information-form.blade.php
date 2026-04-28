<section>
    <div class="mb-3">
        <h4 class="fw-bold mb-1">معلومات الحساب</h4>
        <p class="text-secondary mb-0">حدّث اسمك والبريد الإلكتروني الخاص بك.</p>
    </div>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="d-none">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}" class="d-grid gap-3">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="form-label">الاسم</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-3 mb-0">
                    بريدك الإلكتروني غير موثق.
                    <button form="send-verification" class="btn btn-link p-0 align-baseline">إعادة إرسال رسالة التحقق</button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="small mt-2 text-success">تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-primary rounded-pill px-4">حفظ التغييرات</button>
            @if (session('status') === 'profile-updated')
                <div class="text-success small">تم الحفظ بنجاح.</div>
            @endif
        </div>
    </form>
</section>
