@extends('layouts.app')

@section('title', 'تماس با ما')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'تماس با ما'],
    ]])
@endsection

@section('content')
<div class="contact-page">

    <div class="contact-header">
        <h2>تماس با کتاب‌مارکت</h2>
        <p>ما همیشه آماده شنیدن نظرات، پیشنهادها و پاسخ‌گویی به سوالات شما هستیم.</p>
    </div>

    <div class="contact-container">

        <div class="contact-info">
            <h2>راه‌های ارتباطی</h2>
            <p>برای ارتباط با تیم کتاب‌مارکت می‌توانید از راه‌های زیر استفاده کنید.</p>

            <div class="contact-item">
                <span>📞</span>
                <div>
                    <h3>شماره تماس</h3>
                    <p>{{ setting('site_phone', '۰۲۱-۱۲۳۴۵۶۷۸') }}</p>
                </div>
            </div>

            <div class="contact-item">
                <span>✉️</span>
                <div>
                    <h3>ایمیل</h3>
                    <p>{{ setting('site_email', 'info@ketabmarket.ir') }}</p>
                </div>
            </div>

            <div class="contact-item">
                <span>📍</span>
                <div>
                    <h3>آدرس</h3>
                    <p>{{ setting('site_address', 'تهران، تهرانپارس، بلوار پروین، ساختمان پردیس، واحد 2') }}</p>
                </div>
            </div>

            <div class="contact-item">
                <span>🕒</span>
                <div>
                    <h3>ساعات پاسخ‌گویی</h3>
                    <p>شنبه تا پنجشنبه، ساعت ۹ تا ۱۷</p>
                </div>
            </div>
        </div>

        <div class="contact-form">
            <h2>پیام خود را ارسال کنید</h2>

            
<form action="{{ route('contact.send') }}" method="POST">
    @csrf

    <div class="form-group">
    <label for="name">نام و نام خانوادگی *</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name') }}"
        class="@error('name') is-invalid @enderror">

    @error('name')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>
    <div class="form-group">
    <label for="email">ایمیل *</label>

    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email') }}"
        class="@error('email') is-invalid @enderror">

    @error('email')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

   <div class="form-group">
    <label for="subject">موضوع</label>

    <input
        type="text"
        id="subject"
        name="subject"
        value="{{ old('subject') }}">

</div>

   <div class="form-group">
    <label for="message">پیام شما *</label>

    <textarea
        id="message"
        name="message"
        placeholder="متن پیام خود را وارد کنید."
        class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>

    @error('message')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

    <button type="submit">ارسال پیام</button>
</form>

        </div>

    </div>
</div>
@endsection