<x-guest-layout>
    <h4 class="fw-bold mb-3">تأكيد البريد الإلكتروني</h4>
    <p class="text-secondary">
        شكرًا لتسجيلك. قبل البدء، يرجى التحقق من بريدك الإلكتروني عبر الرابط الذي أرسلناه لك.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.
        </div>
    @endif

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
        <form method="POST" action="{{ route('verification.send') }}" class="m-0">
            @csrf
            <button class="btn btn-primary rounded-pill">إعادة إرسال رابط التحقق</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-secondary rounded-pill">تسجيل الخروج</button>
        </form>
    </div>
</x-guest-layout>
