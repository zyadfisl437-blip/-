@extends('store.layouts.app')

@section('title', 'الرئيسية - '.config('app.name'))

@section('content')
    <div class="hero-layout mb-5">
        <div>
            @include('store.partials.category-sidebar', ['categories' => $categories, 'categorySlug' => ''])
        </div>

        <div>
            <div class="hero p-0 mb-4">
                <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators mb-2">
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="hero-frame">
                                <div class="hero-content h-100 d-flex align-items-center">
                                    <div class="row align-items-center g-4 w-100">
                                        <div class="col-md-7">
                                            <div class="hero-copy">
                                                <span class="badge bg-primary-subtle text-primary mb-3">عروض خاصة</span>
                                                <h2 class="fw-bold mb-2">كل احتياجاتك في مكان واحد</h2>
                                                <p class="mb-4 text-secondary">تسوق أفضل المنتجات العربية بتخفيضات يومية، شحن سريع، وتجربة استخدام عملية على كل الأجهزة.</p>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <a href="{{ route('shop.index') }}" class="btn btn-primary px-4">تسوق الآن</a>
                                                    <a href="{{ route('pages.about') }}" class="btn btn-outline-primary px-4">اعرف أكثر</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="ratio ratio-4x3 rounded-0 overflow-hidden bg-light border">
                                                <img src="https://ik.imagekit.io/vezmztvtq/%D8%B9%D8%B1%D9%88%D8%B6%20%D8%A7%D8%B3%D9%88%D8%A7%D9%82%20%D8%A7%D9%84%D9%85%D8%B2%D8%B1%D8%B9%D8%A9%20%D8%A7%D9%84%D9%85%D9%86%D8%B7%D9%82%D8%A9%20%D8%A7%D9%84%D8%B4%D8%B1%D9%82%D9%8A%D8%A9%20%D8%A7%D9%84%D8%AE%D9%85%D9%8A%D8%B3%2026%20%D8%AC%D9%85%D8%A7%D8%AF%20%D8%A7%D9%84%D8%A7%D9%88%D9%84%201443%20%D8%A7%D9%84%D9%8A%D9%88%D9%85%20%D9%81%D9%82%D8%B7.jfif" class="w-100 h-100" style="object-fit:cover" alt="Hero">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="hero-frame">
                                <div class="hero-content h-100 d-flex align-items-center">
                                    <div class="row align-items-center g-4 w-100">
                                        <div class="col-md-7">
                                            <div class="hero-copy">
                                                <span class="badge bg-warning-subtle text-warning-emphasis mb-3">خدمة أسرع</span>
                                                <h2 class="fw-bold mb-2">توصيل سريع وآمن</h2>
                                                <p class="mb-4 text-secondary">اطلب منتجاتك من الهاتف أو الكمبيوتر واستلمها بسرعة مع تغليف منظم ودعم متواصل.</p>
                                                <div class="hero-mini-card">
                                                    <div class="fw-bold">شحن داخلي سريع</div>
                                                    <div class="small text-secondary">خدمة موثوقة مع متابعة للطلب.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="ratio ratio-4x3 rounded-0 overflow-hidden bg-light border">
                                                <img src="https://ik.imagekit.io/vezmztvtq/351421577194901869.jfif" class="w-100 h-100" style="object-fit:cover" alt="Hero">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="hero-frame">
                                <div class="hero-content h-100 d-flex align-items-center">
                                    <div class="row align-items-center g-4 w-100">
                                        <div class="col-md-7">
                                            <div class="hero-copy">
                                                <span class="badge bg-danger-subtle text-danger-emphasis mb-3">أفضل الأسعار</span>
                                                <h2 class="fw-bold mb-2">أسعار يومية منافسة</h2>
                                                <p class="mb-4 text-secondary">العروض تتحدث باستمرار عبر الأقسام المختلفة: ملابس، أجهزة، كمبيوتر، هواتف، ألعاب وأكثر.</p>
                                                <div class="hero-mini-card">
                                                    <div class="fw-bold">خصومات مستمرة</div>
                                                    <div class="small text-secondary">تابع قسم الأكثر مبيعًا يوميًا.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="ratio ratio-4x3 rounded-0 overflow-hidden bg-light border">
                                                <img src="https://ik.imagekit.io/vezmztvtq/%D8%B3%D9%88%D9%82%20%D8%B1%D9%85%D8%A7%D9%86%20__%20%D9%85%D8%AD%D8%B7%D8%AA%D9%83%20%D9%84%D9%84_%D8%AA%D8%B3%D9%88%D9%82_%D8%A7%D9%88%D9%86%D9%84%D8%A7%D9%8A%D9%86%20%20%D9%85%D8%B9%20%D8%A7%D9%81%D8%B6%D9%84%20%D8%A7%D9%84%D9%85%D9%86%D8%AA%D8%AC%D8%A7%D8%AA%20%D9%85%D9%86%20%D8%B4%D8%B1%D9%82%20%D8%A7%D8%B3%D9%8A%D8%A7_%20__%20%E2%9C%B4%20_%D8%A7%D9%84%D8%B4%D8%AD%D9%86_%D9%85%D8%AC%D8%A7%D9%86%D9%8A%20%D8%B9%D9%86%D8%AF%20%D8%A7%D9%84%D8%B4%D8%B1%D8%A7%D8%A1%20%D8%A8%D9%85%D8%A8%D9%84%D8%BA%2095$%20%D9%88%D8%A7%D9%83%D8%AB%D8%B1%20_%20%E2%9C%B4%20_%D8%A7%D9%84%D8%AF%D9%81%D8%B9_%D8%B9%D9%86%D8%AF_%D8%A7%D9%84%D8%A7%D8%B3%D8%AA%D9%84%D8%A7%D9%85%20_%20%D9%84%D9%84%D8%AA%D8%B3%D9%88%D9%82%20%D9%85%D9%86%20%D8%AE%D9%84%D8%A7%D9%84%20%D8%A7%D9%84%D8%B1%D8%A7%D8%A8%D8%B7%20%20https___www_eromman.com_ar_" class="w-100 h-100" style="object-fit:cover" alt="Hero">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">السابق</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">التالي</span>
                    </button>
                </div>
            </div>

            <div class="py-3">
                <div class="section-title mb-2">الأكثر مبيعًا</div>
                <div class="text-center text-secondary mb-3">منتجات مختارة من أكثر الأقسام طلبًا</div>

                <ul class="nav section-tabs mb-4 gap-2">
                    @foreach($tabs as $i => $tab)
                        <li class="nav-item">
                            <button class="nav-link {{ $i === 0 ? 'active' : '' }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-{{ $tab->id }}"
                                    type="button">
                                {{ $tab->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="tab-content">
                @foreach($tabs as $i => $tab)
                    <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="tab-{{ $tab->id }}">
                        <div class="row g-4">
                            @foreach(($tabProducts[$tab->id] ?? collect()) as $product)
                                <div class="col-6 col-md-4 col-xl-3">
                                    @include('store.partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-0 mt-5 home-footer-links overflow-hidden">
                <div class="col-md-3">
                    <div class="feature h-100">
                        <div class="mb-2">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div class="fw-bold mb-2">توصيل سريع</div>
                        <div class="text-secondary">شحن سريع داخل وخارج المدينة.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature h-100">
                        <div class="mb-2">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="fw-bold mb-2">دفع آمن</div>
                        <div class="text-secondary">معلوماتك محفوظة ومعاملات موثوقة.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature h-100">
                        <div class="mb-2">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <div class="fw-bold mb-2">إرجاع مجاني</div>
                        <div class="text-secondary">استرجاع سهل خلال 14 يومًا.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature h-100">
                        <div class="mb-2">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div class="fw-bold mb-2">دعم 24/7</div>
                        <div class="text-secondary">موجودين دايمًا لمساعدتك.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

