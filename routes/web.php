<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerOrderController;
use Illuminate\Support\Facades\Route;

// صفحه اصلی
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ثبت نام
Route::get('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'storeRegister'])
    ->middleware('guest')
    ->name('register.store');

// ورود
Route::get('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'storeLogin'])
    ->middleware('guest')
    ->name('login.store');

// فراموشی رمز عبور
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->middleware('guest')
    ->name('password.request');
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

// تغییر رمز عبور از طریق لینک ایمیل
Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'updatePassword'])
    ->middleware('guest')
    ->name('password.update');

// خروج از حساب
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ثبت کتاب فقط برای کاربران واردشده
Route::middleware('auth')->group(function () {

    Route::get('/books/create', [BookController::class, 'create'])
        ->middleware('auth')
        ->name('books.create');

    Route::post('/books', [BookController::class, 'store'])
        ->middleware('auth')
        ->name('books.store');

    Route::middleware('auth')->group(function () {

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.password');

    });

    // مسیرهای مدیریت کتاب توسط فروشنده
    Route::middleware('auth')->prefix('seller')->name('seller.')->group(function () {

        // داشبورد
        Route::get('/dashboard', [SellerController::class, 'index'])
            ->name('dashboard');

        // فرم ویرایش
        Route::get('/books/{id}/edit', [SellerController::class, 'edit'])
            ->name('books.edit');

        // ذخیره ویرایش
        Route::put('/books/{id}', [SellerController::class, 'update'])
            ->name('books.update');

        // حذف کتاب
        Route::delete('/books/{id}', [SellerController::class, 'destroy'])
            ->name('books.destroy');

        // تغییر وضعیت موجودی
        Route::patch('/books/{id}/availability', [SellerController::class, 'toggleAvailability'])
            ->name('books.availability');

        // نمایش سفارش‌های فروشنده
        Route::get('/orders', [SellerOrderController::class, 'index'])
            ->name('orders.index');

        // تغییر وضعیت سفارش
        Route::patch('/order-items/{orderItem}/status', [SellerOrderController::class, 'update'])
            ->name('orders.update');
    });

    // پروفایل عمومی فروشنده
    Route::get('/seller/{id}', [SellerController::class, 'profile'])
        ->name('seller.profile');

    // مسیرهای علاقه مندی کاربران
    Route::middleware('auth')->prefix('favorites')->name('favorites.')->group(function () {

        // نمایش لیست علاقه مندی ها
        Route::get('/', [FavoriteController::class, 'index'])
            ->name('index');

    });

    // مسیرهای سبد خرید
    Route::delete('/my-orders/{order}', [OrderController::class, 'cancel'])
        ->middleware('auth')
        ->name('orders.cancel');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::delete('/cart/clear', [CartController::class, 'clear'])
        ->name('cart.clear');

    Route::post('/cart/checkout', [CartController::class, 'checkout'])
        ->middleware('auth')
        ->name('cart.checkout');
    Route::get('/my-orders', [OrderController::class, 'index'])
        ->middleware('auth')
        ->name('orders.index');

    Route::middleware('auth')->group(function () {
        Route::get('/my-orders', [OrderController::class, 'myOrders'])
            ->name('my-orders');

        Route::get('/my-orders/{id}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::post('/my-orders/{order}/shipping', [OrderController::class, 'updateShipping'])
            ->name('orders.shipping.update');

        // درخواست پرداخت زرین‌پال
        Route::post('/payment/{order}/pay', [
            PaymentController::class,
            'pay',
        ])->name('payment.pay');

        // بازگشت از درگاه
        Route::get('/payment/callback', [
            PaymentController::class,
            'callback',
        ])->name('payment.callback');

        Route::post('/payment/{order}/pay', [PaymentController::class, 'pay'])
            ->name('payment.pay');
    });

    Route::get('/payment/callback', [PaymentController::class, 'callback'])
        ->name('payment.callback');
});

// افزودن کتاب به سبد خرید برای کاربران مهمان و واردشده
Route::post('/cart/add/{book}', [CartController::class, 'add'])
    ->name('cart.add');

// افزودن یا حذف کتاب از علاقه‌مندی‌ها برای کاربران مهمان و واردشده
Route::post('/favorites/{id}/toggle', [FavoriteController::class, 'toggle'])
    ->name('favorites.toggle');

Route::middleware('auth')->group(function () {
    Route::get('/bale/connect', [BaleController::class, 'connect'])
        ->name('bale.connect');
});

Route::get('/bale/order/{orderId}', [BaleController::class, 'order'])
    ->name('bale.order');

// تمام کتاب‌ها
Route::get('/books', [BookController::class, 'allBooks'])
    ->name('books.index');

Route::get('/books/{book}', [BookController::class, 'show'])
    ->name('books.show');

// دسته‌بندی کتاب‌ها
Route::get('/categories/{slug}', [BookController::class, 'category'])
    ->name('categories.show');

Route::get('/contact-us', [ContactController::class, 'index'])
    ->name('contact');
Route::post('/contact-us', [ContactController::class, 'send'])
    ->name('contact.send');

Route::view('/about-us', 'about')->name('about');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // مدیریت کتاب‌ها
        Route::resource('books', AdminBookController::class)
            ->only(['index', 'show', 'edit', 'update', 'destroy']);

        // مدیریت سفارش‌ها
        Route::resource('orders', AdminOrderController::class)
            ->only(['index', 'show', 'edit', 'update']);

        // مدیریت دسته‌بندی‌ها
        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);

        // پیام‌های دریافتی
        Route::get('/messages', [ContactMessageController::class, 'index'])
            ->name('messages.index');

        Route::get('/messages/{message}', [ContactMessageController::class, 'show'])
            ->name('messages.show');

        Route::delete('/messages/{message}', [ContactMessageController::class, 'destroy'])
            ->name('messages.destroy');

        // تنظیمات سایت
        Route::get('/settings', [AdminSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [AdminSettingController::class, 'update'])
            ->name('settings.update');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('users.updateRole');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

    });
