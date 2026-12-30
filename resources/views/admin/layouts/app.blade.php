<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f5132">

    <title>@yield('title', 'پنل مدیریت کتاب‌مارکت')</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-shop.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logout-confirm.css') }}">
    <link rel="stylesheet" href="{{ asset('css/polish-final.css') }}">

    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>
<body>

<div class="admin-wrapper">

    <aside class="admin-sidebar" id="adminSidebar">

        <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="بستن منو">
            &times;
        </button>

        <div class="admin-logo">
            <span class="admin-logo-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12 6.5C10.4 5.3 8.3 4.7 5 4.7v13c3.3 0 5.4.6 7 1.8 1.6-1.2 3.7-1.8 7-1.8v-13c-3.3 0-5.4.6-7 1.8z"/>
                    <path d="M12 6.5v13"/>
                </svg>
            </span>
            کتاب‌مارکت
        </div>

        <div class="sidebar-title">مدیریت سایت</div>

        <a href="{{ route('admin.dashboard') }}"
   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <rect x="4" y="4" width="6.5" height="6.5" rx="1.6"/>
                    <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.6"/>
                    <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.6"/>
                    <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.6"/>
                </svg>
            </span>
            داشبورد
        </a>

        <a href="{{ route('admin.users.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <circle cx="9" cy="8" r="3.4"/>
                    <path d="M2.8 20a6.2 6.2 0 0 1 12.4 0"/>
                    <path d="M16 5.2a3.4 3.4 0 0 1 0 6.6"/>
                    <path d="M18.2 14.4a5.6 5.6 0 0 1 3 5.1"/>
                </svg>
            </span>
            مدیریت کاربران
        </a>

        <a href="{{ route('admin.books.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12 6.5C10.4 5.3 8.3 4.7 5 4.7v13c3.3 0 5.4.6 7 1.8 1.6-1.2 3.7-1.8 7-1.8v-13c-3.3 0-5.4.6-7 1.8z"/>
                    <path d="M12 6.5v13"/>
                </svg>
            </span>
            کتاب‌ها
        </a>

        <a href="{{ route('admin.orders.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M3 4h2.2l2 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 8H6"/>
                    <circle cx="9.5" cy="20" r="1.4"/>
                    <circle cx="17.5" cy="20" r="1.4"/>
                </svg>
            </span>
            سفارش‌ها
        </a>

        <a href="{{ route('admin.categories.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M3.5 7.2a2 2 0 0 1 2-2h4l2 2.4h7a2 2 0 0 1 2 2v8.8a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V7.2z"/>
                </svg>
            </span>
            دسته‌بندی‌ها
        </a>

        <a href="{{ route('admin.messages.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M20 11.4a7.6 7.6 0 0 1-11.2 6.8L4 19.6l1.5-4.2A7.6 7.6 0 1 1 20 11.4z"/>
                </svg>
            </span>
            پیام‌ها
        </a>

        <a href="{{ route('admin.settings.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.08a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.08a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </span>
            تنظیمات
        </a>

        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="sidebar-logout sidebar-site-link">
            <span class="sidebar-link-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M3 12h18"/>
                    <path d="M12 3a14.5 14.5 0 0 1 0 18a14.5 14.5 0 0 1 0-18z"/>
                </svg>
            </span>
            مشاهده سایت
        </a>

        <form action="{{ route('logout') }}" method="POST" data-logout-form>
            @csrf
            <button type="submit" class="sidebar-logout sidebar-logout-btn">
                <span class="sidebar-link-icon sidebar-logout-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/>
                        <path d="M15 8l4 4-4 4"/>
                        <path d="M19 12H9"/>
                    </svg>
                </span>
                خروج از حساب
            </button>
        </form>

    </aside>

    <div class="admin-sidebar-overlay" id="adminOverlay"></div>

    <main class="admin-main">

        <header class="admin-topbar">
            <button type="button"
                    class="admin-menu-btn"
                    id="adminMenuToggle"
                    aria-label="باز کردن منو"
                    aria-controls="adminSidebar"
                    aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h3>@yield('page-title', 'داشبورد مدیریت')</h3>

            <div class="admin-user">
                {{ auth()->user()->name }}
            </div>
        </header>

        @php
            $adminPageTitle = trim($__env->yieldContent('page-title', 'داشبورد مدیریت'));
            $adminParentCrumb = null;

            if (request()->routeIs('admin.books.show', 'admin.books.edit', 'admin.books.create')) {
                $adminParentCrumb = ['label' => 'مدیریت کتاب‌ها', 'url' => route('admin.books.index')];
            } elseif (request()->routeIs('admin.orders.show', 'admin.orders.edit')) {
                $adminParentCrumb = ['label' => 'مدیریت سفارش‌ها', 'url' => route('admin.orders.index')];
            } elseif (request()->routeIs('admin.categories.edit', 'admin.categories.create')) {
                $adminParentCrumb = ['label' => 'مدیریت دسته‌بندی‌ها', 'url' => route('admin.categories.index')];
            }
        @endphp

        <div class="admin-breadcrumb site-breadcrumb">
            <nav class="breadcrumb-nav" aria-label="نوار مسیر">
                <div class="breadcrumb-inner">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-house"></i>
                        داشبورد
                    </a>

                    @if($adminParentCrumb)
                        <span class="breadcrumb-sep" aria-hidden="true">/</span>
                        <a href="{{ $adminParentCrumb['url'] }}">{{ $adminParentCrumb['label'] }}</a>
                    @endif

                    @if($adminPageTitle && $adminPageTitle !== 'داشبورد مدیریت')
                        <span class="breadcrumb-sep" aria-hidden="true">/</span>
                        <span class="breadcrumb-current" aria-current="page">{{ $adminPageTitle }}</span>
                    @endif
                </div>
            </nav>
        </div>

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

</div>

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
@endif

{{-- پاپ‌آپ تأیید حذف (مشترک در همه بخش‌های پنل مدیریت) --}}
<div id="adminDeletePopup" class="custom-popup" role="dialog" aria-modal="true" aria-labelledby="adminDeletePopupTitle">
    <div class="popup-content">
        <h3 id="adminDeletePopupTitle">آیا از حذف این مورد مطمئن هستید؟</h3>

        <div class="popup-buttons">
            <button type="button" class="popup-confirm" id="adminDeleteConfirm">
                تأیید حذف
            </button>

            <button type="button" class="popup-cancel" id="adminDeleteCancel">
                انصراف
            </button>
        </div>
    </div>
</div>

@include('partials.logout-confirm-modal')

<script src="{{ asset('js/ui.js') }}" defer></script>
<script src="{{ asset('js/fa-digits.js') }}" defer></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('adminDeletePopup');
    const popupTitle = document.getElementById('adminDeletePopupTitle');
    const confirmButton = document.getElementById('adminDeleteConfirm');
    const cancelButton = document.getElementById('adminDeleteCancel');

    if (!popup || !confirmButton || !cancelButton) {
        return;
    }

    let selectedForm = null;

    function closeDeletePopup() {
        popup.classList.remove('show');
        selectedForm = null;
    }

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-admin-delete]');

        if (trigger) {
            event.preventDefault();

            selectedForm = trigger.closest('form');

            if (!selectedForm) {
                return;
            }

            if (popupTitle) {
                popupTitle.textContent = trigger.dataset.deleteMessage || 'آیا از حذف این مورد مطمئن هستید؟';
            }

            confirmButton.textContent = trigger.dataset.deleteConfirm || 'تأیید حذف';
            popup.classList.add('show');

            return;
        }

        if (event.target === popup) {
            closeDeletePopup();
        }
    });

    cancelButton.addEventListener('click', closeDeletePopup);

    confirmButton.addEventListener('click', function () {
        if (selectedForm) {
            selectedForm.submit();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && popup.classList.contains('show')) {
            closeDeletePopup();
        }
    });
});
</script>

</body>
</html>
