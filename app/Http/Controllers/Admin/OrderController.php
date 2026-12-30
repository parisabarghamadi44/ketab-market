<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public const ORDER_STATUSES = [
        'pending' => 'در حال بررسی',
        'processing' => 'در حال آماده‌سازی',
        'completed' => 'ارسال شد',
        'cancelled' => 'لغو شد',
    ];

    public const PAYMENT_STATUSES = [
        'pending' => 'در انتظار پرداخت',
        'paid' => 'پرداخت موفق',
        'failed' => 'پرداخت ناموفق',
        'cancelled' => 'لغو شده',
        'expired' => 'منقضی شده',
    ];

    /**
     * نمایش لیست سفارش‌ها در پنل مدیریت
     */
    public function index(Request $request)
    {
        $query = Order::with('user')->withCount('items');

        // جستجو بر اساس شماره سفارش، نام یا ایمیل خریدار
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->withTrashed()
                            ->where(function ($u) use ($search) {
                                $u->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('phone', 'like', "%{$search}%");
                            });
                    });
            });
        }

        // فیلتر وضعیت سفارش
        if ($request->filled('status') && array_key_exists($request->status, self::ORDER_STATUSES)) {
            $query->where('status', $request->status);
        }

        // فیلتر وضعیت پرداخت
        if ($request->filled('payment_status') && array_key_exists($request->payment_status, self::PAYMENT_STATUSES)) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $orderStatuses = self::ORDER_STATUSES;
        $paymentStatuses = self::PAYMENT_STATUSES;

        return view('admin.orders.index', compact(
            'orders',
            'orderStatuses',
            'paymentStatuses'
        ));
    }

    /**
     * نمایش جزئیات سفارش
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'shipments.seller',
            'items.book' => function ($query) {
                $query->withTrashed()->with('images');
            },
        ]);

        $orderStatuses = self::ORDER_STATUSES;
        $paymentStatuses = self::PAYMENT_STATUSES;

        return view('admin.orders.show', compact(
            'order',
            'orderStatuses',
            'paymentStatuses'
        ));
    }

    /**
     * نمایش فرم ویرایش وضعیت سفارش
     */
    public function edit(Order $order)
    {
        $order->load(['user', 'items.book' => function ($query) {
            $query->withTrashed();
        }]);

        $orderStatuses = self::ORDER_STATUSES;
        $paymentStatuses = self::PAYMENT_STATUSES;

        return view('admin.orders.edit', compact(
            'order',
            'orderStatuses',
            'paymentStatuses'
        ));
    }

    /**
     * ذخیره تغییرات وضعیت سفارش
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:'.implode(',', array_keys(self::ORDER_STATUSES)),
            'payment_status' => 'required|in:'.implode(',', array_keys(self::PAYMENT_STATUSES)),
        ], [
            'status.required' => 'انتخاب وضعیت سفارش الزامی است.',
            'status.in' => 'وضعیت سفارش انتخاب‌شده معتبر نیست.',
            'payment_status.required' => 'انتخاب وضعیت پرداخت الزامی است.',
            'payment_status.in' => 'وضعیت پرداخت انتخاب‌شده معتبر نیست.',
        ]);

        $data = [
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
        ];

        if ($validated['payment_status'] === 'paid' && ! $order->paid_at) {
            $data['paid_at'] = now();
        }

        $order->update($data);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'وضعیت سفارش با موفقیت به‌روزرسانی شد.');
    }
}
