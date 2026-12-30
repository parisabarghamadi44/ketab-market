@extends('layouts.app')

@section('title', 'صفحه اصلی | کتاب‌مارکت')

@section('content')



<section class="main-slider" dir="rtl">

    <div class="slider-track">

        {{-- اسلاید اول --}}
        @php
    $slider1 = asset('images/slider/slider1.png');
@endphp

<div class="slide slide-one"
     style="background-image: url('{{ $slider1 }}');">

            <div class="slide-content">
                <span class="slide-label">به کتاب‌مارکت خوش آمدید</span>

                <h2>کتاب تخصصی مورد نظرت را پیدا کن!</h2>

                <p>
                    خرید و فروش کتاب‌های تخصصی دست‌دوم با قیمت مناسب
                </p>

                <a href="{{ route('books.index') }}" class="slide-btn">
                    مشاهده کتاب‌ها
                </a>
            </div>

        </div>


        {{-- اسلاید دوم --}}
       @php
    $slider2 = asset('images/slider/slider2.png');
@endphp

<div class="slide slide-two"
     style="background-image: url('{{ $slider2 }}');">

            <div class="slide-content">
                <span class="slide-label">خرید هوشمندانه</span>

                <h2>کتاب‌های مورد علاقه‌ات را ارزان‌تر بخر!</h2>

                <p>
                    با قیمت مناسب، کتاب‌های مورد نیازت را پیدا کن.
                </p>

                <a href="{{ route('books.index') }}" class="slide-btn">
                    شروع جستجو
                </a>
            </div>

        </div>


        {{-- اسلاید سوم --}}
       @php
    $slider3 = asset('images/slider/slider3.png');
@endphp

<div class="slide slide-three"
     style="background-image: url('{{ $slider3 }}');">

            <div class="slide-content">
                <span class="slide-label">فروش آسان</span>

                <h2>کتاب‌های بدون استفاده‌ات را بفروش!</h2>

                <p>
                    کتاب‌هایت را ثبت کن و به خریداران علاقه‌مند معرفی کن.
                </p>

                <a href="{{ route('books.create') }}" class="slide-btn">
                    ثبت کتاب
                </a>
            </div>

        </div>

    </div>


    {{-- فلش قبلی و بعدی --}}
    <button class="slider-arrow prev"
            type="button"
            aria-label="اسلاید قبلی">
        &#10094;
    </button>

    <button class="slider-arrow next"
            type="button"
            aria-label="اسلاید بعدی">
        &#10095;
    </button>

    {{-- نقطه‌های پایین --}}
    <div class="slider-dots"></div>

</section>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const slider = document.querySelector('.main-slider');

    if (!slider) return;

    const slides = slider.querySelectorAll('.slide');
    const dotsContainer = slider.querySelector('.slider-dots');
    const nextBtn = slider.querySelector('.slider-arrow.next');
    const prevBtn = slider.querySelector('.slider-arrow.prev');

    if (!slides.length || !dotsContainer || !nextBtn || !prevBtn) {
        return;
    }

    let currentIndex = 0;
    let timer;

    // ساخت نقطه‌های پایین اسلایدر
    slides.forEach((slide, index) => {

        const dot = document.createElement('button');

        dot.type = 'button';
        dot.className = 'slider-dot';
        dot.setAttribute('aria-label', 'اسلاید ' + (index + 1));

        dot.addEventListener('click', function () {
            showSlide(index);
            startTimer();
        });

        dotsContainer.appendChild(dot);

    });

    const dots = dotsContainer.querySelectorAll('.slider-dot');


    // نمایش اسلاید
    function showSlide(index) {

        currentIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === currentIndex);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });

    }


    function nextSlide() {
        showSlide(currentIndex + 1);
    }

    function prevSlide() {
        showSlide(currentIndex - 1);
    }


    // حرکت خودکار
    function startTimer() {

        clearInterval(timer);

        timer = setInterval(function () {
            nextSlide();
        }, 7000);

    }


    nextBtn.addEventListener(

'click', function () {
        nextSlide();
        startTimer();
    });

    prevBtn.addEventListener('click', function () {
        prevSlide();
        startTimer();
    });


    // توقف حرکت هنگام رفتن موس روی اسلایدر
    slider.addEventListener('mouseenter', function () {
        clearInterval(timer);
    });

    slider.addEventListener('mouseleave', function () {
        startTimer();
    });


    showSlide(0);
    startTimer();

});
</script>




{{-- نوار مزیت‌های فروشگاه --}}
<section class="container trust-strip" aria-label="مزیت‌های کتاب‌مارکت">
    <div class="trust-strip-inner">

        <div class="trust-item">
            <span class="trust-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </span>
            <span class="trust-text">
                <strong>پرداخت امن</strong>
                <small>اتصال به درگاه معتبر زرین‌پال</small>
            </span>
        </div>

        <div class="trust-item">
            <span class="trust-icon">
                <i class="fa-solid fa-truck-fast"></i>
            </span>
            <span class="trust-text">
                <strong>پیگیری مرسوله</strong>
                <small>ثبت کد رهگیری برای هر سفارش</small>
            </span>
        </div>

        <div class="trust-item">
            <span class="trust-icon">
                <i class="fa-solid fa-tags"></i>
            </span>
            <span class="trust-text">
                <strong>قیمت منصفانه</strong>
                <small>کتاب دست‌دوم، هزینه کمتر</small>
            </span>
        </div>

        <div class="trust-item">
            <span class="trust-icon">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </span>
            <span class="trust-text">
                <strong>فروش آسان</strong>
                <small>ثبت کتاب در چند دقیقه</small>
            </span>
        </div>

    </div>
</section>


<section class="container section categories-section" id="categories">

    <div class="categories-section-header">
        <span class="categories-eyebrow">دسته‌بندی‌ها</span>
        <h2>از کدام موضوع شروع می‌کنی؟</h2>
        <p class="categories-description">کتاب‌های تخصصی را بر اساس حوزه مورد علاقه‌ات پیدا کن.</p>
    </div>

    <div class="category-list">

        @forelse($categories as $category)

            <a href="{{ route('categories.show', ['slug' => $category->slug]) }}"
               class="category-card">

                <div class="category-icon">

                    @switch($category->name)

                        @case('برنامه نویسی')
                            <i class="fa-solid fa-code"></i>
                            @break

                        @case('پایگاه داده')
                            <i class="fa-solid fa-database"></i>
                            @break

                        @case('شبکه و امنیت')
                            <i class="fa-solid fa-shield-halved"></i>
                            @break

                        @case('هوش مصنوعی')
                            <i class="fa-solid fa-brain"></i>
                            @break

                        @case('طراحی وب')
                            <i class="fa-solid fa-laptop-code"></i>
                            @break

                        @default
                            <i class="fa-solid fa-book-open"></i>

                    @endswitch

                </div>

                <span class="category-name">
                    {{ $category->name }}
                </span>

            </a>

        @empty

            <p>هنوز دسته‌بندی‌ای ثبت نشده است.</p>

        @endforelse

    </div>

</section>




<section class="container section" id="books">

    <div class="books-section-header">

        <h2>کتاب‌های فروشگاه</h2>

        <a href="{{ route('books.index') }}" class="view-all-books">
            مشاهده همه
            <span>←</span>
        </a>

    </div>

    <div class="book-list">

        @forelse($books as $book)

            <div class="book-card">

                @php
                    $bookImage = $book->images->firstWhere('is_primary', true)
                        ?? $book->images->first();
                @endphp

                @if ($bookImage && $bookImage->image)

                    <img
                        src="{{ asset('storage/' . $bookImage->image) }}"
                        alt="{{ $book->title }}"
                        class="book-image">

                @else

                    <div class="book-no-image">
                        تصویر موجود نیست
                    </div>

                @endif

                <div class="book-card-badges">
                    @include('partials.condition-badge', ['condition' => $book->condition])
                </div>

                <h3 class="book-title">
                    {{ $book->title }}
                </h3>

                <p class="book-author">
                    نویسنده: {{ $book->author }}
                </p>

                <p>
                    دسته‌بندی:
                    {{ $book->category->name ?? 'بدون دسته‌بندی' }}
                </p>

                <p class="price">
                    {{ fa_num(number_format($book->price)) }} تومان
                </p>

                <a href="{{ route('books.show', $book->id) }}"
                   class="back-button">
                    مشاهده جزئیات
                </a>

            </div>

        @empty

            <p class="empty-message">
                هنوز کتابی برای فروش ثبت نشده است.
            </p>

        @endforelse

    </div>

</section>


{{-- بخش فروش کتاب --}}
<section class="container sell-cta-section" id="sell-book" dir="rtl">

    <div class="sell-cta">

        <div class="sell-cta-glow sell-cta-glow-one" aria-hidden="true"></div>
        <div class="sell-cta-glow sell-cta-glow-two" aria-hidden="true"></div>

        <div class="sell-cta-content">

            <span class="sell-cta-eyebrow">فروش کتاب، ساده‌تر از همیشه</span>

            <h2>
                کتاب‌های بی‌استفاده‌ات را به دست
                <span>یک خواننده تازه</span>
                برسان.
            </h2>

            <p>
                عکس بگیر، مشخصات را وارد کن و کتابت را در فروشگاه قرار بده؛
                بقیه مسیر را با خیال راحت دنبال کن.
            </p>

            <div class="sell-cta-actions">
                <a href="{{ route('books.create') }}" class="sell-cta-btn sell-cta-btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    ثبت کتاب جدید
                </a>

                <a href="{{ route('seller.dashboard') }}" class="sell-cta-btn sell-cta-btn-outline">
                    پنل فروشنده
                </a>
            </div>

        </div>

        <ol class="sell-cta-steps">

            <li class="sell-cta-step">
                <span class="sell-cta-step-number">۱</span>
                <span class="sell-cta-step-text">
                    <strong>حساب کاربری بساز</strong>
                    <small>در چند لحظه وارد شو یا ثبت‌نام کن.</small>
                </span>
            </li>

            <li class="sell-cta-step">
                <span class="sell-cta-step-number">۲</span>
                <span class="sell-cta-step-text">
                    <strong>مشخصات کتاب را وارد کن</strong>
                    <small>عنوان، نویسنده، قیمت و تصویر جلد.</small>
                </span>
            </li>

            <li class="sell-cta-step">
                <span class="sell-cta-step-number">۳</span>
                <span class="sell-cta-step-text">
                    <strong>سفارش را آماده کن</strong>
                    <small>پس از پرداخت خریدار، کتاب را ارسال کن.</small>
                </span>
            </li>

        </ol>

    </div>

</section>


@endsection