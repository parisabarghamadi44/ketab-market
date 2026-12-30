@extends('layouts.app')
@section('title', ' تعیین رمز عبور جدید ')
@section('content')

<div class="auth-container">
    <div class="auth-box">

        <h2>تعیین رمز عبور جدید</h2>
    @if(session('reset_error'))
        <div class="error-message">
            {{ session('reset_error') }}
        </div>
    @endif
        <form method="POST" action="{{ route('password.update') }}"  novalidate>
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <label>آدرس ایمیل *</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                dir="ltr"
                required
                class="{{ $errors->resetPassword->has('email') ? 'is-invalid' : '' }}">
            @error('email', 'resetPassword')
                    <span class="field-error">{{ $message }}</span>
            @enderror
            
<label>رمز عبور جدید *</label>

<div class="password-wrapper">
    <input
        type="password"
        name="password"
        id="password"
        required
        autocomplete="new-password"
        class="{{ $errors->resetPassword->has('password') ? 'is-invalid' : '' }}">

    <button type="button" class="toggle-password"
        onclick="togglePassword('password', this)">

        <!-- چشم باز -->
        <svg class="eye-open" viewBox="0 0 24 24">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>

        <!-- چشم بسته -->
        <svg class="eye-closed" viewBox="0 0 24 24">
            <path d="M3 3L21 21"/>
            <path d="M10.58 10.58a2 2 0 0 0 2.84 2.84"/>
            <path d="M9.88 5.09A10.94 10.94 0 0 1 12 4.9c6.5 0 10 7.1 10 7.1s-3.5 7.1-10 7.1S2 12 2 12a16.6 16.6 0 0 1 3.2-4.2"/>
        </svg>
    </button>
</div>
            @error('password', 'resetPassword')
                    <span class="field-error">{{ $message }}</span>
            @enderror
<label>تکرار رمز عبور جدید *</label>

<div class="password-wrapper">
    <input
        type="password"
        name="password_confirmation"
        id="password_confirmation"
        required
        autocomplete="new-password"
        class="{{ $errors->resetPassword->has('password') ? 'is-invalid' : '' }}">

    <button type="button" class="toggle-password"
        onclick="togglePassword('password_confirmation', this)">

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
            @error('password', 'resetPassword')
                    <span class="field-error">{{ $message }}</span>
            @enderror
            <button type="submit" class="btn form-submit"> ذخیره رمز عبور جدید</button>

        </form>

    </div>
</div>



@endsection