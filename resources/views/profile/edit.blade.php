@extends('layouts.app')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'حساب کاربری'],
    ]])
@endsection

@section('content')

<div class="profile-page">
    <div class="form-card">

        <h2 class="profile-main-title">اطلاعات حساب کاربری</h2>

        <form action="{{ route('profile.update') }}" method="POST" novalidate>
        
        @csrf
        @method('PATCH')

            {{-- اطلاعات هویتی --}}
            <div class="profile-section">
                <h3 class="section-title">اطلاعات هویتی</h3>

                <div class="profile-field">
                    <label>نام و نام خانوادگی *</label>
                    <input type="text" name="name"
                        value="{{ old('name', $user->name) }}"
                        class="form-control {{ $errors->profile->has('name') ? 'is-invalid' : '' }}"
                        required>
                    @if($errors->profile->has('name'))
                        <small class="field-error">
                            {{ $errors->profile->first('name') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>شماره تلفن همراه *</label>
                    <input type="text" name="phone" dir="ltr" style="text-align: right;" value="{{ old('phone', $user->phone) }}" 
                    class="form-control {{ $errors->profile->has('phone') ? 'is-invalid' : '' }}">
                    @if($errors->profile->has('phone'))
                        <small class="field-error">
                            {{ $errors->profile->first('phone') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>آدرس ایمیل *</label>
                    <input type="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        class="form-control {{ $errors->profile->has('email') ? 'is-invalid' : '' }}"
                        required>
                    @if($errors->profile->has('email'))
                        <small class="field-error">
                            {{ $errors->profile->first('email') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>رمز عبور جدید</label>
                    <input type="password" name="password"
                    placeholder="در صورت تمایل رمز جدید وارد کنید" autocomplete="new-password">
                    @if($errors->profile->has('password'))
                        <small class="field-error">
                            {{ $errors->profile->first('password') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>تکرار رمز عبور جدید</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password">
                </div>

                <div class="profile-field">
                    <label>شماره تلفن ثابت</label>
                    <input type="text" name="landline"
                    value="{{ old('landline', $user->landline) }}">
                    @if($errors->profile->has('password_confirmation'))
                        <small class="field-error">
                            {{ $errors->profile->first('password_confirmation') }}
                        </small>
                    @endif
                </div>
            </div>

            {{-- اطلاعات پستی --}}
            <div class="profile-section">
                <h3 class="section-title">اطلاعات پستی</h3>

                <div class="profile-field">
                    <label>استان *</label>
                    <select name="province" class="form-control {{ $errors->profile->has('province') ? 'is-invalid' : '' }}" required>
                        <option value=""  selected disabled>انتخاب استان ...</option>
                        @foreach([
                            'تهران', 'اصفهان', 'فارس', 'خراسان رضوی',
                            'آذربایجان شرقی', 'آذربایجان غربی',
                            'البرز', 'گیلان', 'مازندران', 'قم',
                            'کرمان', 'یزد', 'خوزستان', 'کرمانشاه',
                            'همدان', 'مرکزی', 'قزوین', 'زنجان',
                            'لرستان', 'گلستان', 'سمنان', 'کردستان',
                            'اردبیل', 'بوشهر', 'هرمزگان',
                            'چهارمحال و بختیاری', 'کهگیلویه و بویراحمد',
                            'ایلام', 'خراسان شمالی', 'خراسان جنوبی',
                            'سیستان و بلوچستان'] as $province)
                        <option value="{{ $province }}" @selected(old('province', $user->province) == $province)>
                                {{ $province }}
                        </option>
                        @endforeach
                    </select>
                    @if($errors->profile->has('province'))
                        <small class="field-error">
                            {{ $errors->profile->first('province') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>شهر *</label>
                    <input type="text" name="city"
                    value="{{ old('city', $user->city) }}"
                    class="form-control {{ $errors->profile->has('city') ? 'is-invalid' : '' }}" required>
                    @if($errors->profile->has('city'))
                        <small class="field-error">
                            {{ $errors->profile->first('city') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>کد پستی *</label>
                    <input type="text" name="postal_code"
                    value="{{ old('postal_code', $user->postal_code) }}"
                    maxlength="10"
                    class="form-control {{ $errors->profile->has('postal_code') ? 'is-invalid' : '' }}" required>
                    @if($errors->profile->has('postal_code'))
                        <small class="field-error">
                            {{ $errors->profile->first('postal_code') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>آدرس کامل *</label>
                    <textarea name="address" rows="5"
                    class="form-control {{ $errors->profile->has('address') ? 'is-invalid' : '' }}" required>{{ old('address', $user->address) }}</textarea>
                    @if($errors->profile->has('address'))
                        <small class="field-error">
                            {{ $errors->profile->first('address') }}
                        </small>
                    @endif
                </div>
            </div>

            {{-- اطلاعات بانکی --}}
            <div class="profile-section">
                <h3 class="section-title"> اطلاعات بانکی جهت واریز مبلغ کتاب</h3>

                <div class="profile-field">
                    <label>شماره حساب *</label>
                    <input type="text" name="account_number"
                    value="{{ old('account_number', $user->account_number) }}"
                    class="form-control {{ $errors->profile->has('account_number') ? 'is-invalid' : '' }}" required>
                    @if($errors->profile->has('account_number'))
                        <small class="field-error">
                            {{ $errors->profile->first('account_number') }}
                        </small>
                    @endif
                </div>

                <div class="profile-field">
                    <label>نام صاحب حساب *</label>
                    <input type="text" name="account_holder"
                    value="{{ old('account_holder', $user->account_holder) }}"
                   class="form-control {{ $errors->profile->has('account_holder') ? 'is-invalid' : '' }}" required>
                    @if($errors->profile->has('account_holder'))
                        <small class="field-error">
                            {{ $errors->profile->first('account_holder') }}
                        </small>
                    @endif
                </div>
                <div class="profile-section">

                <div class="section-title">
                 اتصال به پیام‌رسان بله
                </div>

                <div class="profile-field">

                <p>
                 برای دریافت اعلان های سایت،
                 حساب بله خود را متصل کنید.
                </p>

                @if(auth()->user()->bale_chat_id)

                <div class="bale-connected">
                حساب بله شما با موفقیت متصل شده است.
                </div>

                @else

                <a href="{{ route('bale.connect') }}" class="bale-connect-btn">
                 اتصال به ربات بله
                </a>

                @endif

                </div>
            </div>
            </div>
            <div class="profile-submit-wrap">
                <button type="submit" class="profile-submit"> ذخیره اطلاعات حساب کاربری</button>
            </div>

        </form>

    </div>
</div>

@endsection

