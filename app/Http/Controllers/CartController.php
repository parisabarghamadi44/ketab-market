<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // نمایش سبد خرید
    public function index()
    {
        $cart = session()->get('cart', []);

        // دریافت تمام کتاب‌ها حتی کتاب‌های حذف‌شده
        $books = Book::withTrashed()
            ->with('images')
            ->whereIn('id', array_keys($cart))
            ->get();

        $total = 0;

        foreach ($books as $book) {

            // کتاب حذف‌شده توسط فروشنده
            if ($book->trashed()) {
                $book->cart_status = 'deleted';

                continue;
            }

            // بررسی اینکه کتاب قبلاً فروخته شده یا خیر
            $isSold = $book->orderItems()
                ->whereHas('order', function ($query) {
                    $query->where('payment_status', 'paid')
                        ->where('status', '!=', 'cancelled');
                })
                ->exists();

            if ($isSold) {
                $book->cart_status = 'sold';

                continue;
            }

            // کتاب رزرو شده یا غیرقابل خرید
            if (! $book->is_available) {
                $book->cart_status = 'reserved';

                continue;
            }

            $book->cart_status = 'available';

            $total += $book->price;
        }

        return view('cart.index', compact(
            'books',
            'total',
            'cart'
        ));
    }

    // افزودن کتاب به سبد خرید
    public function add(Book $book)
    {
        if (! $book->is_available) {
            return back()->with('error', 'این کتاب موجود نیست.');
        }

        $cart = session()->get('cart', []);

        if (! isset($cart[$book->id])) {
            $cart[$book->id] = 1;
        }

        session()->put('cart', $cart);

        if (! Auth::check()) {
            session()->put('url.intended', route('cart.index'));

            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();
        $user->cart = $cart;
        $user->save();

        return redirect()->route('cart.index')
            ->with('success', 'کتاب به سبد خرید اضافه شد.');
    }

    // حذف کتاب از سبد خرید
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);
        /** @var User $user */
        $user = Auth::user();
        $user->cart = $cart;
        $user->save();

        return redirect()->route('cart.index')
            ->with('success', 'کتاب از سبد خرید حذف شد.');
    }

    // خالی کردن سبد خرید
    public function clear()
    {
        session()->forget('cart');

        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            $user->cart = [];

            $user->save();
        }

        return redirect()->route('cart.index')
            ->with('success', 'سبد خرید خالی شد.');
    }

    // ثبت نهایی سفارش

    public function checkout()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('cart_error', 'سبد خرید شما خالی است.');
        }

        $userId = Auth::id();

        try {

            // بررسی وضعیت تمام کتاب‌های سبد خرید
            $cartBooks = Book::withTrashed()
                ->whereIn('id', array_keys($cart))
                ->get()
                ->keyBy('id');

            foreach ($cart as $bookId => $quantity) {

                $book = $cartBooks->get($bookId);

                // کتاب از دیتابیس حذف شده است
                if (! $book || $book->trashed()) {

                    throw new \Exception(
                        'این کتاب توسط فروشنده حذف شده است و دیگر در دسترس نیست.'
                    );
                }

                // بررسی فروش کتاب به خریدار دیگر
                $isSold = $book->orderItems()
                    ->whereHas('order', function ($query) {
                        $query->where('payment_status', 'paid')
                            ->where('status', '!=', 'cancelled');
                    })
                    ->exists();

                if ($isSold) {
                    throw new \Exception(
                        'این کتاب توسط فرد دیگری خریداری شده است و دیگر در دسترس نیست.'
                    );
                }

                if (! $book->is_available) {

                    throw new \Exception(
                        'این کتاب در حال حاضر رزرو شده و قابل خرید نیست.'
                    );
                }

                if ($book->user_id == $userId) {

                    throw new \Exception(
                        'شما نمی‌توانید کتاب خودتان را خریداری کنید.'
                    );
                }
            }

            // ثبت سفارش
            $order = DB::transaction(function () use ($cart, $userId) {

                $books = Book::whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get();

                if ($books->count() !== count($cart)) {

                    throw new \Exception(
                        'یکی از کتاب‌ها حذف شده یا دیگر در دسترس نیست.'
                    );
                }

                $total = 0;

                foreach ($books as $book) {

                    $isSold = $book->orderItems()
                        ->whereHas('order', function ($query) {
                            $query->where('payment_status', 'paid')
                                ->where('status', '!=', 'cancelled');
                        })
                        ->exists();

                    if ($isSold || ! $book->is_available) {

                        throw new \Exception(
                            'یکی از کتاب‌ها دیگر در دسترس نیست و فروخته شده یا رزرو شده است.'
                        );
                    }

                    if ($book->user_id == $userId) {

                        throw new \Exception(
                            'شما نمی‌توانید کتاب خودتان را خریداری کنید.'
                        );
                    }

                    $total += $book->price;
                }

                $order = Order::create([
                    'user_id' => $userId,
                    'total_price' => $total,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'payment_expires_at' => now()->addDays(3),
                ]);

                foreach ($books as $book) {

                    $order->items()->create([
                        'book_id' => $book->id,
                        'quantity' => 1,
                        'price' => $book->price,
                    ]);

                    $book->update([
                        'is_available' => false,
                    ]);
                }

                return $order;
            });

            // فقط بعد از ثبت موفق سفارش سبد خرید خالی شود
            session()->forget('cart');
            /** @var User $user */
            $user = Auth::user();
            $user->cart = [];
            $user->save();

            return redirect()
                ->route('orders.show', $order->id)
                ->with(
                    'success',
                    'سفارش شما ثبت شد. برای تکمیل سفارش، پرداخت را انجام دهید.'
                );

        } catch (\Throwable $e) {

            // سبد خرید پاک نمی‌شود
            return redirect()
                ->route('cart.index')
                ->with('cart_error', $e->getMessage());
        }
    }
}
