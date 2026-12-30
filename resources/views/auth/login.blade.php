@extends('layouts.app')

@section('title', 'ورود به حساب')

@section('content')

<div class="container section">

    <div class="form-card">

        <h2>ورود به حساب کاربری</h2>

        <p class="form-description"> برای ادامه فعالیت وارد حساب خود شوید.</p>
         
        <form action="{{ route('login.store') }}" method="POST"  novalidate>
            @csrf
        <div class="form-group">
            <label>ایمیل *</label>
            <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            class="{{ $errors->login->has('email') ? 'is-invalid' : '' }}">

        @if($errors->login->has('email'))
        <small class="field-error">
            {{ $errors->login->first('email') }}
        </small>
        @endif
        </div>

        <div class="form-group">
    <label>رمز عبور *</label>

    <div class="password-wrapper">
        <input
            type="password"
            name="password"
            id="password"
            class="{{ $errors->login->has('password') ? 'is-invalid' : '' }}"
            autocomplete="new-password">

        <button type="button"
                class="toggle-password"
                onclick="togglePassword('password', this)">

            <svg class="eye-open" viewBox="0 0 24 24">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>

            <svg class="eye-closed" viewBox="0 0 24 24">
                <path d="M3 3L21 21"/>
                <path d="M10.58 10.58a2 2 0 0 0 2.84 2.84"/>
                <path d="M9.88 5.09A10.94 10.94 0 0 1 12 4.9c6.5 0 10 7.1 10 7.1s-3.5 7.1-10 7.1S2 12 2 12a16.6 16.6 0 0 1 3.2-4.2"/>
            </svg>

        </button>
    </div>

    @if($errors->login->has('password'))
        <small class="field-error">
            {{ $errors->login->first('password') }}
        </small>
    @endif

    @if($errors->login->has('login'))
        <small class="field-error">
            {{ $errors->login->first('login') }}
        </small>
    @endif
</div>
            <button type="submit" class="btn form-submit"> ورود</button>

        </form>
        <div class="forgot-password-link">
            <a href="{{ route('password.request') }}"> رمز عبور خود را فراموش کرده‌اید؟</a>
        </div>
        <p class="form-description auth-switch-text"> حساب کاربری ندارید؟  <a href="{{ route('register') }}">ثبت نام کنید</a></p>

    </div>

</div>

@endsection