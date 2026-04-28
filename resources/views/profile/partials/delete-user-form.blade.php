<section>
    <div class="mb-3">
        <h4 class="fw-bold text-danger mb-1">حذف الحساب</h4>
        <p class="text-secondary mb-0">
            عند حذف الحساب سيتم حذف بياناتك نهائيًا. أدخل كلمة المرور للتأكيد.
        </p>
    </div>

    <form method="POST" action="{{ route('profile.destroy') }}" class="d-grid gap-3">
        @csrf
        @method('DELETE')

        <div>
            <label for="password" class="form-label">كلمة المرور الحالية</label>
            <input id="password" name="password" type="password" class="form-control" placeholder="أدخل كلمة المرور">
            @if($errors->userDeletion->has('password'))
                <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
            @endif
        </div>

        <div>
            <button class="btn btn-outline-danger rounded-pill px-4" onclick="return confirm('هل أنت متأكد من حذف الحساب نهائيًا؟')">
                حذف الحساب نهائيًا
            </button>
        </div>
    </form>
</section>
