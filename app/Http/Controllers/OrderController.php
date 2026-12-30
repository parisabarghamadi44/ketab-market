<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // نمایش سفارش‌های خریدار
    public function myOrders()
    {
        $orders = Order::with('items.book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // نمایش جزئیات سفارش
    public function show($id)
    {
        $order = Order::with(['items.book', 'shipments.seller'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // ذخیره اطلاعات تحویل گیرنده برای همین سفارش
    public function updateShipping(Request $request, Order $order)
    {
        abort_unless($order->user_id == Auth::id(), 403);

        if ($order->payment_status === 'paid' || $order->status === 'cancelled') {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('error', 'برای این سفارش امکان ویرایش اطلاعات تحویل گیرنده وجود ندارد.');
        }

        $validated = $request->validateWithBag('shipping', [
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:1000',
            'postal_code' => [
                'required',
                'digits:10',
            ],
        ], [
            'recipient_name.required' => 'لطفاً نام تحویل گیرنده را وارد کنید.',
            'recipient_phone.required' => 'لطفاً شماره تماس تحویل گیرنده را وارد کنید.',
            'province.required' => 'لطفاً استان را انتخاب کنید.',
            'city.required' => 'لطفاً شهر را وارد کنید.',
            'address.required' => 'لطفاً آدرس کامل را وارد کنید.',
            'postal_code.required' => 'لطفاً کد پستی را وارد کنید.',
            'postal_code.digits' => 'کد پستی باید دقیقاً ۱۰ رقم باشد.',
        ]);

        DB::transaction(function () use ($order, $validated) {
            $order->update($validated);

            app(ShippingService::class)
                ->recalculateForOrder($order, $validated['province']);
        });

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'اطلاعات تحویل گیرنده با موفقیت ذخیره شد.');
    }

    public function cancel(Order $order)
    {
        abort_unless($order->user_id == Auth::id(), 403);

        $result = DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status === 'paid') {
                return 'paid';
            }

            if ($lockedOrder->status === 'cancelled') {
                return 'already_cancelled';
            }

            if (! empty($lockedOrder->payment_authority)) {
                return 'payment_pending';
            }

            // فقط وضعیت سفارش را لغو می‌کنیم
            // سفارش و آیتم‌های آن از دیتابیس حذف نمی‌شوند
            $lockedOrder->update([
                'status' => 'cancelled',
                'payment_status' => 'cancelled',
                'payment_authority' => null,
            ]);

            $items = $lockedOrder->items()
                ->whereNotNull('book_id')
                ->get();

            foreach ($items as $item) {
                $book = Book::whereKey($item->book_id)
                    ->lockForUpdate()
                    ->first();

                if (! $book) {
                    continue;
                }

                $hasOtherActiveOrder = DB::table('order_items')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->where('order_items.book_id', $book->id)
                    ->where('orders.id', '!=', $lockedOrder->id)
                    ->whereIn('orders.payment_status', ['pending', 'paid'])
                    ->where('orders.status', '!=', 'cancelled')
                    ->exists();

                if (! $hasOtherActiveOrder) {
                    $book->update([
                        'is_available' => true,
                    ]);
                }
            }

            return 'cancelled';
        });

        if ($result === 'paid') {
            return back()->with('error', 'سفارش پرداخت‌شده قابل لغو نیست.');
        }

        if ($result === 'payment_pending') {
            return back()->with('error', 'درخواست پرداخت این سفارش هنوز فعال است.');
        }

        if ($result === 'already_cancelled') {
            return back()->with('error', 'این سفارش قبلاً لغو شده است.');
        }

        return redirect()->route('my-orders')
            ->with('success', 'سفارش با موفقیت لغو شد.');
    }
}
