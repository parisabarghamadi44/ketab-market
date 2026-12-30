@extends('layouts.app')
@section('title', ' فراموشی رمز عبور ')
@section('content')
<div class="auth-container">
    <div class="auth-box">

        <h2>فراموشی رمز عبور</h2>

        <p>آدرس ایمیلی که با آن ثبت‌نام کرده‌اید وارد کنید تا لینک بازیابی رمز عبور برایتان ارسال شود.</p>
        
        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf

            <label>آدرس ایمیل *</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                dir="ltr"
                class="@error('email', 'forgotPassword') is-invalid @enderror"
                required>
            @error('email','forgotPassword')
                <span class="field-error">{{ $message }}</span>
            @enderror
            <div class="btn-back4">
            <button type="submit" class="btn"> ارسال لینک بازیابی</button>

        <a href="{{ route('login') }}" class="btn">بازگشت به صفحه ورود</a>
        </div>
        </form>
    </div>
</div>

@endsection