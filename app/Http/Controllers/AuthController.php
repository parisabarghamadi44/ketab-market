<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // نمایش فرم ثبت نام
    public function register()
    {
        return view('auth.register');
    }

    // ثبت نام کاربر
    public function storeRegister(Request $request)
    {
        $validated = $request->validateWithBag('register', [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',

        ], [
            'name.required' => 'وارد کردن نام و نام خانوادگی الزامی است.',
            'email.required' => 'وارد کردن ایمیل الزامی است.',
            'email.email' => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'email.unique' => 'این ایمیل قبلاً ثبت‌نام کرده است.',
            'password.required' => 'وارد کردن رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور با رمز اصلی مطابقت ندارد.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'ثبت نام شما با موفقیت انجام شد.');
    }

    // نمایش فرم ورود
    public function login()
    {

        return view('auth.login');
    }

    // ورود کاربر
    public function storeLogin(Request $request)
    {
        $credentials = $request->validateWithBag('login', [
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'وارد کردن ایمیل الزامی است.',
            'email.email' => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'password.required' => 'وارد کردن رمز عبور الزامی است.',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            /** @var User $user */
            $user = Auth::user();

            // دریافت سبد خرید قبلی از دیتابیس
            $savedCart = $user->cart ?? [];

            // دریافت سبد خرید فعلی Session
            $sessionCart = $request->session()->get('cart', []);

            // ادغام دو سبد خرید
            $cart = $savedCart;

            foreach ($sessionCart as $bookId => $quantity) {
                $cart[$bookId] = max(
                    $cart[$bookId] ?? 0,
                    $quantity
                );
            }

            // ذخیره سبد خرید در دیتابیس
            $user->cart = $cart;
            $user->save();

            // انتقال سبد خرید به Session
            $request->session()->put('cart', $cart);

            // افزودن کتاب‌هایی که کاربر مهمان قبل از ورود به علاقه‌مندی‌ها اضافه کرده است
            $pendingFavoriteIds = $request->session()->pull('pending_favorites', []);

            if (! empty($pendingFavoriteIds)) {
                $favoriteBookIds = Book::whereIn('id', $pendingFavoriteIds)->pluck('id');

                $user->favorites()->syncWithoutDetaching($favoriteBookIds);
            }

            return redirect()->intended('/')
                ->with('success', 'با موفقیت وارد حساب خود شدید.');
        }

        return back()
            ->withErrors([
                'login' => 'ایمیل یا رمز عبور اشتباه است.',
            ], 'login')
            ->onlyInput('email');
    }

    // خروج از حساب
    public function logout(Request $request)
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            $cart = $request->session()->get('cart', []);

            $user->cart = $cart;

            $user->save();
        }

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'با موفقیت از حساب خارج شدید.');
    }

    // نمایش صفحه فراموشی رمز عبور
    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    // ارسال لینک بازیابی به ایمیل
    public function sendResetLink(Request $request)
    {
        $request->validateWithBag('forgotPassword', [
            'email' => 'required|email',
        ], [
            'email.required' => 'لطفاً آدرس ایمیل خود را وارد کنید.',
            'email.email' => 'لطفاً یک ایمیل معتبر وارد کنید.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'لینک بازیابی رمز عبور به ایمیل شما ارسال شد.'
            );
        }

        return back()->with(
            'error',
            'ارسال لینک بازیابی انجام نشد. ایمیل واردشده را بررسی کنید.'
        );
    }

    // نمایش صفحه تعیین رمز عبور جدید
    public function resetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // ذخیره رمز عبور جدید
    public function updatePassword(Request $request)
    {
        $request->validateWithBag('resetPassword', [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'وارد کردن ایمیل الزامی است.',
            'email.email' => 'ایمیل واردشده معتبر نیست.',
            'password.required' => 'وارد کردن رمز عبور جدید الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور با رمز جدید مطابقت ندارد.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),

            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'رمز عبور شما با موفقیت تغییر کرد. اکنون وارد حساب خود شوید.');
        }

        return back()->with(
            'error',
            'لینک بازیابی نامعتبر یا منقضی شده است. دوباره درخواست بازیابی بدهید.',
        );
    }
}
