<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // نمایش صفحه اطلاعات حساب کاربری
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $validated = $request->validateWithBag('profile',[
        'name' => 'required|string|max:255',

        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],

        'phone' => 'required|string|max:20',

        'landline' => 'nullable|string|max:20',

        'province' => 'required|string|max:100',

        'city' => 'required|string|max:100',

        'postal_code' => [
            'required',
            'digits:10',
        ],

        'address' => 'required|string|max:1000',

        'account_number' => 'required|string|max:50',

        'account_holder' => 'required|string|max:255',

        'password' => 'nullable|string|min:8|confirmed',

    ], [
        'name.required' => 'لطفاً نام و نام خانوادگی را وارد کنید.',
        'email.required' => 'وارد کردن ایمیل الزامی است.',
        'email.email' => 'ایمیل وارد شده معتبر نیست.',
        'email.unique' => 'این ایمیل قبلاً ثبت شده است.',
        'phone.required' => 'وارد کردن شماره تلفن همراه الزامی است.',
        'province.required' => 'لطفاً استان خود را انتخاب کنید.',
        'city.required' => 'وارد کردن شهر الزامی است.',
        'postal_code.required' => 'وارد کردن کد پستی الزامی است.',
        'postal_code.digits' => 'کد پستی باید دقیقاً ۱۰ رقم باشد.',
        'address.required' => 'وارد کردن آدرس کامل الزامی است.',
        'account_number.required' => 'وارد کردن شماره حساب الزامی است.',
        'account_holder.required' => 'وارد کردن نام صاحب حساب الزامی است.',
        'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
        'password.confirmed' => 'تکرار رمز عبور با رمز جدید مطابقت ندارد.',
    ]);

    // رمز عبور را جداگانه پردازش می‌کنیم
    $newPassword = $validated['password'] ?? null;

    unset($validated['password']);

    // ذخیره اطلاعات حساب کاربری
    $user->fill($validated);

    // فقط در صورت وارد کردن رمز جدید، آن را تغییر می‌دهیم
    if (!empty($newPassword)) {
        $user->password = Hash::make($newPassword);
    }

    $user->save();

    return redirect()
        ->route('home')
        ->with('success', 'اطلاعات حساب کاربری با موفقیت ذخیره شد.');
}
}