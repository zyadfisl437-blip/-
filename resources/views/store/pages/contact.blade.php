@extends('store.layouts.app')

@section('title', 'التواصل - '.config('app.name'))

@section('content')
    <div class="row justify-content-center g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">تواصل معنا</h3>
                    <div class="text-secondary mb-3">سنرد عليك في أقرب وقت.</div>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">الاسم</label>
                            <input class="form-control" placeholder="اكتب اسمك">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input class="form-control" placeholder="name@example.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الرسالة</label>
                            <textarea class="form-control" rows="4" placeholder="اكتب رسالتك"></textarea>
                        </div>
                        <button type="button" class="btn btn-primary rounded-pill px-4">إرسال</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 bg-light rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">معلومات الاتصال</h5>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li class="d-flex gap-2"><i class="bi bi-geo-alt text-primary"></i><span>القاهرة - مصر</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-telephone text-primary"></i><span>+20 010 0000 0000</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-envelope text-primary"></i><span>support@soqe.test</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-clock text-primary"></i><span>الدعم: 24/7</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

