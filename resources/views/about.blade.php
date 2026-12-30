@extends('layouts.app')

@section('title', 'درباره ما | کتاب‌مارکت')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'درباره ما'],
    ]])
@endsection

@section('content')

<section class="about-hero" dir="rtl">
    <div class="about-hero-content">
        <span class="about-badge">درباره کتاب‌مارکت</span>

        <h1>دنیای کتاب‌ها، یک قدم نزدیک‌تر</h1>

        <p>
            کتاب‌مارکت بستری برای خرید و فروش کتاب‌های تخصصی دست‌دوم است؛
            جایی که کتاب‌ها فرصت دوباره‌ای برای یادگیری و رشد پیدا می‌کنند.
        </p>

        <a href="{{ route('books.index') }}" class="about-btn">
            مشاهده کتاب‌ها
        </a>
    </div>

    <div class="about-hero-icon">
        <i class="fa-solid fa-book-open-reader"></i>
    </div>
</section>


<section class="about-intro container" dir="rtl">

    <div class="about-section-title">
        <span>داستان ما</span>
        <h2>کتاب‌مارکت چیست؟</h2>
    </div>

    <p>
        کتاب‌مارکت با هدف ایجاد بستری ساده و کاربردی برای خرید و فروش
        کتاب‌های تخصصی راه‌اندازی شده است.
        در این فروشگاه کاربران می‌توانند کتاب‌های موردنیاز خود را پیدا کنند
        و کتاب‌هایی را که دیگر استفاده نمی‌کنند در اختیار دیگر علاقه‌مندان قرار دهند.
    </p>

    <p>
        هدف ما آسان‌تر کردن دسترسی به منابع آموزشی و تخصصی،
        کاهش هزینه تهیه کتاب و ایجاد فرصتی دوباره برای استفاده از کتاب‌هاست.
    </p>

</section>


<section class="about-features" dir="rtl">

    <div class="container">

        <div class="about-section-title">
            <span>چرا کتاب‌مارکت؟</span>
            <h2>مزایای استفاده از سایت</h2>
        </div>

        <div class="about-feature-grid">

            <div class="about-feature-card">
                <div class="about-feature-icon">
                    <i class="fa-solid fa-book"></i>
                </div>

                <h3>تنوع کتاب‌ها</h3>

                <p>
                    دسترسی به کتاب‌های تخصصی در دسته‌بندی‌های مختلف.
                </p>
            </div>


            <div class="about-feature-card">
                <div class="about-feature-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>

                <h3>خرید اقتصادی</h3>

                <p>
                    امکان تهیه کتاب‌های دست‌دوم با قیمت مناسب.
                </p>
            </div>


            <div class="about-feature-card">
                <div class="about-feature-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>

                <h3>فروش آسان</h3>

                <p>
                    امکان ثبت کتاب و معرفی آن به خریداران علاقه‌مند.
                </p>
            </div>


            <div class="about-feature-card">
                <div class="about-feature-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <h3>حمایت از یادگیری</h3>

                <p>
                    فراهم کردن فرصت دسترسی آسان‌تر به منابع آموزشی.
                </p>
            </div>

        </div>

    </div>

</section>


<section class="about-mission container" dir="rtl">

    <div class="about-mission-icon">
        <i class="fa-solid fa-lightbulb"></i>
    </div>

    <div>
        <span>هدف ما</span>

        <h2>هر کتاب، فرصتی دوباره برای یادگیری</h2>

        <p>
            باور داریم هر کتاب می‌تواند برای فرد دیگری منبعی ارزشمند
            برای یادگیری باشد. تلاش می‌کنیم با فراهم کردن فضایی مناسب
            برای خرید و فروش کتاب، مسیر یادگیری را ساده‌تر کنیم.
        </p>
    </div>

</section>


<section class="about-contact" dir="rtl">

    <h2>با ما در ارتباط باشید</h2>

    <p>
        اگر سؤال، پیشنهاد یا انتقادی دارید، خوشحال می‌شویم با ما در میان بگذارید.
    </p>

    <a href="{{ route('contact') }}" class="about-btn">
        تماس با ما
    </a>

</section>

@endsection
