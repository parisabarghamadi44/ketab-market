<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f5132">
    <title>@yield('title', 'کتاب‌فروشی تخصصی')</title>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/vazirmatn/Vazirmatn-Regular.woff2') }}" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-shop.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logout-confirm.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-final.css') }}">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<a href="#main-content" class="skip-link">رفتن به محتوای اصلی</a>

<header class="site-header" id="siteHeader">

    <div class="header-main">

        {{-- لوگو --}}
        <a href="{{ route('home') }}" class="site-logo" aria-label="کتاب‌مارکت - صفحه اصلی">
            <span class="logo-icon">
                <svg viewBox="0 0 48 48" fill="none">
                    <path d="M5 10C13 7 19 9 24 14V40C19 35 12 33 5 36V10Z"
                          fill="#198754"/>
                    <path d="M43 10C35 7 29 9 24 14V40C29 35 36 33 43 36V10Z"
                          fill="#DCEFE5"/>
                    <path d="M24 14V40" stroke="#146C43" stroke-width="2"/>
                </svg>
            </span>
            <span>کتاب‌مارکت</span>
        </a>

        {{-- جستجو --}}
        <form action="{{ route('books.index') }}"
              method="GET"
              class="header-search"
              role="search">

            <input type="text"
                   name="search"
                   placeholder="نام کتاب، نویسنده یا موضوع موردنظر..."
                   value="{{ request('search') }}"
                   aria-label="جستجوی کتاب">

            <button type="submit" aria-label="جستجو">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 5 5"/>
                </svg>
            </button>
        </form>

        {{-- دکمه‌های سمت چپ --}}
        @php
            $cartCount = count((array) session('cart', []));
            $cartBadge = $cartCount > 99 ? '۹۹+' : number_format($cartCount);
        @endphp

        <div class="header-actions">

            @auth

                {{-- علاقه‌مندی‌ها --}}
                <a href="{{ route('favorites.index') }}"
                   class="header-action header-fav"
                   aria-label="علاقه‌مندی‌ها">

                    <span class="header-action-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                        </svg>
                    </span>

                    <span class="header-action-label">علاقه‌مندی‌ها</span>
                </a>

                {{-- سبد خرید --}}
                <a href="{{ route('cart.index') }}"
                   class="header-action header-cart header-cart-primary"
                   aria-label="سبد خرید">

                    <span class="header-action-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="header-cart-count">{{ $cartBadge }}</span>
                        @endif
                    </span>

                    <span class="header-action-label">سبد خرید</span>
                </a>

                {{-- منوی کاربر --}}
                <div class="header-user-menu" data-user-menu>
                    <button type="button"
                            class="header-action header-user-trigger"
                            data-user-menu-toggle
                            aria-expanded="false"
                            aria-haspopup="true"
                            aria-label="منوی حساب کاربری">

                        <span class="header-user-avatar">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </span>

                        <span class="header-user-name">{{ auth()->user()->name }}</span>

                        <svg class="header-user-caret" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    <div class="header-user-dropdown">
                        <div class="header-user-info">
                            <span class="header-user-info-avatar">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="header-user-info-text">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->email }}</small>
                            </span>
                        </div>

                        <div class="header-user-links">
                            <a href="{{ route('profile.edit') }}">
                                <span class="header-user-link-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <circle cx="12" cy="8" r="3.6"/>
                                        <path d="M5 20.5a7 7 0 0 1 14 0"/>
                                    </svg>
                                </span>
                                حساب کاربری
                            </a>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">
                                    <span class="header-user-link-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                            <rect x="4" y="4" width="6.5" height="6.5" rx="1.6"/>
                                            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.6"/>
                                            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.6"/>
                                            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.6"/>
                                        </svg>
                                    </span>
                                    پنل مدیریت
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" data-logout-form>
                                @csrf
                                <button type="submit" class="header-user-logout">
                                    <span class="header-user-link-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                            <path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/>
                                            <path d="M15 8l4 4-4 4"/>
                                            <path d="M19 12H9"/>
                                        </svg>
                                    </span>
                                    خروج از حساب
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @else

                {{-- ورود / ثبت‌نام --}}
                <a href="{{ route('login') }}" class="header-action header-account" aria-label="ورود / ثبت‌نام">

                    <span class="header-action-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>
                    </span>

                    <span class="header-action-label">ورود / ثبت‌نام</span>
                </a>

                {{-- سبد خرید --}}
                <a href="{{ route('cart.index') }}"
                   class="header-action header-cart header-cart-primary"
                   aria-label="سبد خرید">

                    <span class="header-action-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="header-cart-count">{{ $cartBadge }}</span>
                        @endif
                    </span>

                    <span class="header-action-label">سبد خرید</span>
                </a>

            @endauth

        </div>

        {{-- دکمه منوی موبایل --}}
        <button type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="باز کردن منو"
                aria-controls="siteNav"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>

    {{-- منوی ناوبری --}}
    <nav class="header-nav" id="siteNav" aria-label="منوی اصلی">

        <div class="nav-mobile-head">
            <div class="nav-mobile-brand">
                <span class="nav-mobile-logo">
                    <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="M5 10C13 7 19 9 24 14V40C19 35 12 33 5 36V10Z" fill="#198754"/>
                        <path d="M43 10C35 7 29 9 24 14V40C29 35 36 33 43 36V10Z" fill="#DCEFE5"/>
                        <path d="M24 14V40" stroke="#146C43" stroke-width="2"/>
                    </svg>
                </span>
                <span class="nav-mobile-brand-text">
                    <strong>کتاب‌مارکت</strong>
                    <small>خرید و فروش کتاب دست‌دوم</small>
                </span>
            </div>
            <button type="button" class="nav-close" id="navClose" aria-label="بستن منو">&times;</button>
        </div>

        {{-- کارت حساب کاربری در منوی موبایل --}}
        <div class="nav-mobile-account">
            @auth
                <a href="{{ route('profile.edit') }}" class="nav-user-card">
                    <span class="nav-user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="nav-user-meta">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </span>
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            @else
                <div class="nav-user-card nav-user-card--guest">
                    <span class="nav-user-avatar"><i class="fa-solid fa-user"></i></span>
                    <span class="nav-user-meta">
                        <strong>مهمان کتاب‌مارکت</strong>
                        <small>برای خرید وارد حساب خود شوید</small>
                    </span>
                </div>
            @endauth
        </div>

        <div class="nav-links">

            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
                <span class="nav-link-title">
                    <span class="nav-link-icon"><i class="fa-solid fa-house"></i></span>
                    <span>صفحه اصلی</span>
                </span>
            </a>

            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.index') ? 'is-active' : '' }}">
                <span class="nav-link-title">
                    <span class="nav-link-icon"><i class="fa-solid fa-book-open"></i></span>
                    <span>کتاب‌های فروشگاه</span>
                </span>
            </a>

            @php
                $featuresActive = request()->routeIs('seller.*', 'books.create', 'my-orders');
            @endphp

            <div class="nav-dropdown {{ request()->routeIs('categories.*') ? 'is-current' : '' }}">

                <a href="/#categories" class="nav-dropdown-toggle" data-dropdown-toggle>
                    <span class="nav-link-title">
                        <span class="nav-link-icon"><i class="fa-solid fa-layer-group"></i></span>
                        <span>دسته‌بندی کتاب‌ها</span>
                    </span>
                    <svg class="nav-arrow" viewBox="0 0 24 24">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </a>

                <div class="nav-dropdown-content nav-dropdown-content--categories">
                    @forelse($categories->sortBy(fn($category) => trim($category->name) === 'سایر' ? 1 : 0) as $category)
                        <a href="{{ route('categories.show', ['slug' => $category->slug]) }}">
                            @switch($category->name)
                                @case('برنامه نویسی')
                                    <i class="nav-sub-icon fa-solid fa-code"></i>
                                    @break

                                @case('پایگاه داده')
                                    <i class="nav-sub-icon fa-solid fa-database"></i>
                                    @break

                                @case('شبکه و امنیت')
                                    <i class="nav-sub-icon fa-solid fa-shield-halved"></i>
                                    @break

                                @case('هوش مصنوعی')
                                    <i class="nav-sub-icon fa-solid fa-brain"></i>
                                    @break

                                @case('طراحی وب')
                                    <i class="nav-sub-icon fa-solid fa-laptop-code"></i>
                                    @break

                                @default
                                    <i class="nav-sub-icon fa-solid fa-book-open"></i>
                            @endswitch
                            <span>{{ $category->name }}</span>
                        </a>
                    @empty
                        <span class="nav-dropdown-empty">دسته‌بندی‌ای ثبت نشده است.</span>
                    @endforelse
                </div>

            </div>

            <div class="nav-dropdown {{ $featuresActive ? 'is-current' : '' }}">

                <a href="#" class="nav-dropdown-toggle" data-dropdown-toggle>
                    <span class="nav-link-title">
                        <span class="nav-link-icon"><i class="fa-solid fa-shapes"></i></span>
                        <span>امکانات سایت</span>
                    </span>
                    <svg class="nav-arrow" viewBox="0 0 24 24">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </a>

                <div class="nav-dropdown-content nav-dropdown-content--features">

                    <a href="{{ route('seller.dashboard') }}">
                        <i class="nav-sub-icon fa-solid fa-store"></i>
                        <span>پنل کاربری فروشنده</span>
                    </a>

                    <a href="{{ route('books.create') }}">
                        <i class="nav-sub-icon fa-solid fa-circle-plus"></i>
                        <span>ثبت کتاب</span>
                    </a>

                    <a href="{{ route('my-orders') }}">
                        <i class="nav-sub-icon fa-solid fa-truck-fast"></i>
                        <span>پیگیری سفارشات</span>
                    </a>

                    <a href="{{ route('seller.orders.index') }}">
                        <i class="nav-sub-icon fa-solid fa-basket-shopping"></i>
                        <span>سبد فروش</span>
                    </a>

                </div>

            </div>

        </div>

        {{-- دکمه‌های پایین منوی موبایل --}}
        <div class="nav-mobile-foot">
            @auth
                <a href="{{ route('favorites.index') }}" class="nm-ghost">
                    <i class="fa-solid fa-heart"></i>
                    علاقه‌مندی‌های من
                </a>
                <a href="{{ route('cart.index') }}" class="nm-ghost">
                    <i class="fa-solid fa-cart-shopping"></i>
                    سبد خرید
                    @if($cartCount > 0)
                        <span class="nm-badge">{{ $cartBadge }}</span>
                    @endif
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;" data-logout-form>
                    @csrf
                    <button type="submit" class="nm-danger">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        خروج از حساب
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nm-primary">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    ورود به حساب
                </a>
                <a href="{{ route('register') }}" class="nm-ghost">
                    <i class="fa-solid fa-user-plus"></i>
                    ثبت‌نام
                </a>
            @endauth
        </div>

    </nav>

    <div class="nav-overlay" id="navOverlay"></div>

</header>

@hasSection('breadcrumb')
    <div class="site-breadcrumb">
        @yield('breadcrumb')
    </div>
@endif


<main id="main-content">

    @yield('content')

</main>


<footer class="site-footer" dir="rtl">

    <div class="footer-container">

        {{-- معرفی کتاب مارکت --}}
        <div class="footer-column footer-brand">

            <a href="{{ url('/') }}" class="footer-logo">
                <i class="fa-solid fa-book-open"></i>
                <span>{{ setting('site_name', 'کتاب‌مارکت') }}</span>
            </a>

            <p>
                {{ setting('footer_about', 'کتاب‌مارکت بستری برای خرید و فروش کتاب‌های تخصصی دست‌دوم است. با ما کتاب‌های مورد نظرت را پیدا کن و به کتاب‌ها فرصت دوباره بده.') }}
            </p>

        </div>

        {{-- دسترسی سریع --}}
        <div class="footer-column">

            <h3>دسترسی سریع</h3>

            <span class="footer-line"></span>

            <ul>

                <li><a href="{{ route('books.index') }}">همه کتاب‌ها</a></li>

                <li><a href="{{ route('home') }}#categories">دسته‌بندی کتاب‌ها</a></li>

                {{-- آدرس پنل فروشنده را مطابق پروژه تنظیم کن --}}
                <li><a href="{{ url('/seller/dashboard') }}">پنل کاربری فروشنده</a></li>

                <li>
                    <a href="{{ route('about') }}">
                        درباره ما
                    </a>
                </li>
            </ul>

        </div>

        {{-- خدمات کتاب مارکت --}}
        <div class="footer-column">

            <h3>خدمات کتاب‌مارکت</h3>

            <span class="footer-line"></span>

            <ul>
                <li>
                    <a href="{{ route('books.create') }}">
                        ثبت کتاب
                    </a>
                </li>

                <li>
                    <a href="{{ url('/cart') }}">
                        سبد خرید
                    </a>
                </li>

                <li>
                    <a href="{{ route('seller.orders.index') }}">سبد فروش</a>
                </li>

                <li>
                    <a href="{{ url('my-orders') }}">
                        پیگیری سفارشات
                    </a>
                </li>

            </ul>

        </div>

        {{-- ارتباط با ما --}}
        <div class="footer-column footer-contact">

            <h3>ارتباط با ما</h3>

            <span class="footer-line"></span>

            <div class="footer-contact-item">
                <i class="fa-solid fa-envelope"></i>
                <span>ایمیل: {{ setting('site_email', 'info@ketabmarket.ir') }}</span>
            </div>

            <div class="footer-contact-item">
                <i class="fa-solid fa-phone"></i>
                <span>تلفن: {{ setting('site_phone', '02112345678') }}</span>
            </div>

            <div class="footer-contact-bottom">

                <a href="{{ route('contact') }}" class="footer-contact-btn">
                    تماس با ما
                </a>

            </div>

            {{-- شبکه های اجتماعی --}}
            <div class="footer-socials">

                @php
                    $instagramUrl = setting('instagram_url') ?: '#';
                    $telegramUrl = setting('telegram_url') ?: '#';
                    $whatsappUrl = setting('whatsapp_url') ?: '#';
                @endphp

                <a href="{{ $instagramUrl }}" aria-label="Instagram" @if($instagramUrl !== '#') target="_blank" rel="noopener" @endif>
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="{{ $telegramUrl }}" aria-label="Telegram" @if($telegramUrl !== '#') target="_blank" rel="noopener" @endif>
                    <i class="fa-brands fa-telegram"></i>
                </a>

                <a href="{{ $whatsappUrl }}" aria-label="WhatsApp" @if($whatsappUrl !== '#') target="_blank" rel="noopener" @endif>
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

            </div>

        </div>

    </div>

    {{-- پایین فوتر --}}
    <div class="footer-bottom">

        <p>
            ©️ تمامی حقوق مادی و معنوی این سایت متعلق به کتاب‌مارکت است.
        </p>

    </div>

</footer>

{{-- ناوبری سریع پایین صفحه در موبایل --}}
<nav class="mobile-bottom-nav" aria-label="دسترسی سریع موبایل">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>خانه</span>
    </a>
    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.index') ? 'active' : '' }}">
        <i class="fa-solid fa-book-open"></i>
        <span>کتاب‌ها</span>
    </a>
    <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.index') ? 'active' : '' }}">
        <i class="fa-solid fa-cart-shopping"></i>
        @if($cartCount > 0)
            <span class="mbn-badge">{{ $cartBadge }}</span>
        @endif
        <span>سبد خرید</span>
    </a>
    @auth
        <a href="{{ route('favorites.index') }}" class="{{ request()->routeIs('favorites.*') ? 'active' : '' }}">
            <i class="fa-solid fa-heart"></i>
            <span>علاقه‌مندی</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user"></i>
            <span>حساب من</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
            <i class="fa-solid fa-right-to-bracket"></i>
            <span>ورود</span>
        </a>
    @endauth
</nav>

<button type="button" class="back-to-top" id="backToTop" aria-label="بازگشت به بالا">
    <i class="fa-solid fa-arrow-up"></i>
</button>

@if(session('success'))
    <div class="toast toast-success" role="status">
        <span class="toast-icon">✓</span>
        <span class="toast-text">{{ session('success') }}</span>
    </div>
@elseif(session('error'))
    <div class="toast toast-error" role="alert">
        <span class="toast-icon">!</span>
        <span class="toast-text">{{ session('error') }}</span>
    </div>
@elseif($errors->default->any())
    <div class="toast toast-error" role="alert">
        <span class="toast-icon">!</span>
        <span class="toast-text">{{ $errors->default->first() }}</span>
    </div>
@endif

@include('partials.logout-confirm-modal')

<script>
function togglePassword(id, button) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        button.classList.add('active');
    } else {
        input.type = 'password';
        button.classList.remove('active');
    }
}
</script>
<script src="{{ asset('js/ui.js') }}" defer></script>
<script src="{{ asset('js/fa-digits.js') }}" defer></script>
</body>
</html>
