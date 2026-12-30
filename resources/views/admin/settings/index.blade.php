@extends('admin.layouts.app')

@section('title', 'تنظیمات سایت')

@section('page-title', 'تنظیمات سایت')

@section('content')

<div class="users-page admin-form-page">

    <div class="users-header">
        <div>
            <h3>تنظیمات سایت کتاب‌مارکت</h3>
            <p>اطلاعات تماس و تنظیمات کلی فروشگاه را ویرایش کنید.</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="admin-settings-form" novalidate>
        @csrf
        @method('PUT')

        {{-- اطلاعات کلی --}}
        <div class="admin-form-card">
            <h3 class="admin-section-title">
                <i class="fa-solid fa-circle-info"></i>
                اطلاعات کلی سایت
            </h3>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="site_name">نام سایت *</label>
                    <input
                        type="text"
                        id="site_name"
                        name="site_name"
                        value="{{ old('site_name', $settings['site_name']) }}"
                        class="{{ $errors->has('site_name') ? 'is-invalid' : '' }}">

                    @error('site_name')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="site_email">ایمیل سایت</label>
                    <input
                        type="email"
                        id="site_email"
                        name="site_email"
                        dir="ltr"
                        value="{{ old('site_email', $settings['site_email']) }}"
                        class="{{ $errors->has('site_email') ? 'is-invalid' : '' }}">

                    @error('site_email')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="site_phone">شماره تماس</label>
                    <input
                        type="text"
                        id="site_phone"
                        name="site_phone"
                        dir="ltr"
                        value="{{ old('site_phone', $settings['site_phone']) }}"
                        class="{{ $errors->has('site_phone') ? 'is-invalid' : '' }}">

                    @error('site_phone')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="site_address">نشانی</label>
                    <input
                        type="text"
                        id="site_address"
                        name="site_address"
                        value="{{ old('site_address', $settings['site_address']) }}"
                        class="{{ $errors->has('site_address') ? 'is-invalid' : '' }}">

                    @error('site_address')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-group">
                <label for="footer_about">معرفی کوتاه سایت (متن فوتر)</label>
                <textarea
                    id="footer_about"
                    name="footer_about"
                    rows="4"
                    class="{{ $errors->has('footer_about') ? 'is-invalid' : '' }}">{{ old('footer_about', $settings['footer_about']) }}</textarea>

                @error('footer_about')
                    <span class="admin-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- شبکه‌های اجتماعی --}}
        <div class="admin-form-card">
            <h3 class="admin-section-title">
                <i class="fa-solid fa-share-nodes"></i>
                شبکه‌های اجتماعی
            </h3>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="instagram_url">آدرس اینستاگرام</label>
                    <input
                        type="url"
                        id="instagram_url"
                        name="instagram_url"
                        dir="ltr"
                        placeholder="https://instagram.com/..."
                        value="{{ old('instagram_url', $settings['instagram_url']) }}"
                        class="{{ $errors->has('instagram_url') ? 'is-invalid' : '' }}">

                    @error('instagram_url')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="telegram_url">آدرس تلگرام</label>
                    <input
                        type="url"
                        id="telegram_url"
                        name="telegram_url"
                        dir="ltr"
                        placeholder="https://t.me/..."
                        value="{{ old('telegram_url', $settings['telegram_url']) }}"
                        class="{{ $errors->has('telegram_url') ? 'is-invalid' : '' }}">

                    @error('telegram_url')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="whatsapp_url">آدرس واتساپ</label>
                    <input
                        type="url"
                        id="whatsapp_url"
                        name="whatsapp_url"
                        dir="ltr"
                        placeholder="https://wa.me/..."
                        value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}"
                        class="{{ $errors->has('whatsapp_url') ? 'is-invalid' : '' }}">

                    @error('whatsapp_url')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="bale_url">آدرس بله</label>
                    <input
                        type="url"
                        id="bale_url"
                        name="bale_url"
                        dir="ltr"
                        placeholder="https://ble.ir/..."
                        value="{{ old('bale_url', $settings['bale_url'] ?? '') }}"
                        class="{{ $errors->has('bale_url') ? 'is-invalid' : '' }}">

                    @error('bale_url')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="eitaa_url">آدرس ایتا</label>
                    <input
                        type="url"
                        id="eitaa_url"
                        name="eitaa_url"
                        dir="ltr"
                        placeholder="https://eitaa.com/..."
                        value="{{ old('eitaa_url', $settings['eitaa_url'] ?? '') }}"
                        class="{{ $errors->has('eitaa_url') ? 'is-invalid' : '' }}">

                    @error('eitaa_url')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-submit-btn">
                ذخیره تنظیمات
            </button>
        </div>
    </form>

</div>

@endsection
