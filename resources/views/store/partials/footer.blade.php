<footer class="pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-bag-check-fill fs-4"></i>
                    <span class="fw-bold fs-4">{{ config('app.name') }}</span>
                </div>
                <p class="mb-3 opacity-75">
                    تجربة تسوق عربية حديثة مع أفضل العروض والمنتجات المختارة بعناية.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">روابط الموقع</h5>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="{{ route('home') }}">الرئيسية</a></li>
                    <li><a href="{{ route('shop.index') }}">تسوق</a></li>
                    <li><a href="{{ route('pages.about') }}">عن المتجر</a></li>
                    <li><a href="{{ route('pages.contact') }}">التواصل</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">تواصل معنا</h5>
                <ul class="list-unstyled d-grid gap-2 opacity-90">
                    <li class="d-flex gap-2"><i class="bi bi-geo-alt"></i><span>القاهرة - مصر</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-telephone"></i><span>+20 010 0000 0000</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-envelope"></i><span>support@soqe.test</span></li>
                </ul>
            </div>
        </div>

        <hr class="border-light opacity-25 my-4">
        <div class="d-flex flex-wrap justify-content-between gap-2 opacity-75">
            <div>© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.</div>
            <div>تصميم RTL Bootstrap 5</div>
        </div>
    </div>
</footer>

