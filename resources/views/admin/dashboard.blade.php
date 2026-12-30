@extends('admin.layouts.app')

@section('title', 'داشبورد مدیریت')

@section('page-title', 'داشبورد مدیریت')

@section('content')

<section class="admin-dashboard" dir="rtl">

    <div class="dashboard-heading">
        <h2>پنل مدیریت کتاب‌مارکت</h2>
        <p>خلاصه‌ای از وضعیت فروشگاه کتاب‌مارکت</p>
    </div>

    <div class="dashboard-stats">

        {{-- تعداد کاربران --}}
        <a href="{{ route('admin.users.index') }}"
           class="dashboard-stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h3>مدیریت کاربران</h3>

            <div class="stat-number">
                {{ number_format($usersCount) }}
            </div>

            

            <span class="stat-link">
                مشاهده کاربران
                <i class="fa-solid fa-arrow-left"></i>
            </span>

        </a>


        {{-- تعداد کتاب‌ها --}}
        <a href="{{ route('admin.books.index') }}"
           class="dashboard-stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-book-open"></i>
            </div>

            <h3>مدیریت کتاب‌ها</h3>

            <div class="stat-number">
                {{ number_format($booksCount) }}
            </div>

            

            <span class="stat-link">
                مشاهده کتاب‌ها
                <i class="fa-solid fa-arrow-left"></i>
            </span>

        </a>


        {{-- تعداد سفارش‌ها --}}
        <a href="{{ route('admin.orders.index') }}"
           class="dashboard-stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <h3>مدیریت سفارش‌ها</h3>

            <div class="stat-number">
                {{ number_format($ordersCount) }}
            </div>

            

            <span class="stat-link">
                مشاهده سفارش‌ها
                <i class="fa-solid fa-arrow-left"></i>
            </span>

        </a>


        {{-- پیام‌های دریافتی --}}
        <a href="{{ route('admin.messages.index') }}"
           class="dashboard-stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <h3>پیام‌های دریافتی</h3>

            <div class="stat-number">
                {{ number_format($messagesCount) }}
            </div>

            

            <span class="stat-link">
                مشاهده پیام‌ها
                <i class="fa-solid fa-arrow-left"></i>
            </span>

        </a>

    </div>

</section>

@endsection
