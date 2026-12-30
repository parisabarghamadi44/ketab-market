@extends('layouts.app')

@section('title', 'ثبت نام')

@section('content')

<div class="container section">

    <div class="form-card">

        <h2>ساخت حساب کاربری</h2>

        <p class="form-description">
            برای خرید و فروش کتاب ثبت نام کنید.
        </p>

        <form action="{{ route('register.store') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label>نام و نام خانوادگی *</label>

                <input type="text" name="name"
                    value="{{ old('name') }}"
                    class="{{ $errors->register->has('name') ? 'is-invalid' : '' }}">

                @if($errors->register->has('name'))
                    <small class="field-error">
                        {{ $errors->register->first('name') }}
                    </small>
                @endif
            </div>

            <div class="form-group">
                <label>ایمیل *</label>

                <input type="email" name="email"
                    value="{{ old('email') }}"
                    class="{{ $errors->register->has('email') ? 'is-invalid' : '' }}">

                @if($errors->register->has('email'))
                    <small class="field-error">
                        {{ $errors->register->first('email') }}
                    </small>
                @endif
            </div>

            <div class="form-group">
                <label>رمز عبور *</label>

                <div class="password-wrapper">
                    <input type="password"
                        name="password"
                        id="password"
                        autocomplete="new-password"
                        class="{{ $errors->register->has('password') ? 'is-invalid' : '' }}">

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)">

                        <svg class="eye-open" viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <svg class="eye-closed" viewBox="0 0 24 24">
                            <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
                        </svg>

                    </button>
                </div>

                @if($errors->register->has('password'))
                    <small class="field-error">
                        {{ $errors->register->first('password') }}
                    </small>
                @endif
            </div>

            <div class="form-group">
                <label>تکرار رمز عبور *</label>

                <div class="password-wrapper">
                    <input type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        autocomplete="new-password"
                        class="{{ $errors->register->has('password') ? 'is-invalid' : '' }}">

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)">

                        <svg class="eye-open" viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <svg class="eye-closed" viewBox="0 0 24 24">
                            <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
                        </svg>

                    </button>
                </div>

                @if($errors->register->has('password'))
                    <small class="field-error">
                        {{ $errors->register->first('password') }}
                    </small>
                @endif
            </div>

            <button type="submit" class="btn form-submit">
                ثبت نام
            </button>

        </form>

        <p class="form-description auth-switch-text">
            قبلاً ثبت نام کرده‌اید؟
            <a href="{{ route('login') }}">ورود به حساب</a>
        </p>

    </div>

</div>

@endsection