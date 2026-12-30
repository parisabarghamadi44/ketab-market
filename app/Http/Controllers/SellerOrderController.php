<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Services\BaleService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class SellerOrderController extends Controller
{
    // نمایش سفارش‌های فروشنده
    public function index(Request $request)
    {
        $query = OrderItem::with(['order.user', 'order.shipments', 'book'])
            ->whereHas('order', function ($orderQuery) {
                $orderQuery->where('payment_status', 'paid');
            })
            ->whereHas('book', function ($bookQuery) {
                $bookQuery->where('user_id', Auth::id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($bookQuery) use ($request) {
                $bookQuery->where('user_id', Auth::id())
                    ->where('title', 'like', '%'.$request->search.'%');
            });
        }

        // صفحه‌بندی بر اساس سفارش‌ها (هر ۵ سفارش یک صفحه)
        $perPage = 5;

        $orderIds = (clone $query)
            ->selectRaw('order_id, MAX(created_at) as latest_at')
            ->groupBy('order_id')
            ->orderByDesc('latest_at')
            ->pluck('order_id');

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentOrderIds = $orderIds->forPage($currentPage, $perPage)->values();

        $groupedItems = $currentOrderIds->isEmpty()
            ? collect()
            : (clone $query)
                ->whereIn('order_id', $currentOrderIds)
                ->latest()
                ->get()
                ->groupBy('order_id');

        // حفظ ترتیب سفارش‌ها مطابق جدیدترین سفارش
        $sortedItems = collect();
        foreach ($currentOrderIds as $orderId) {
            if ($groupedItems->has($orderId)) {
                $sortedItems->put($orderId, $groupedItems->get($orderId));
            }
        }

        $orderItems = new LengthAwarePaginator(
            $sortedItems,
            $orderIds->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        // آمار سفارش‌ها
        $statsQuery = OrderItem::whereHas('order', function ($orderQuery) {
            $orderQuery->where('payment_status', 'paid');
        })
            ->whereHas('book', function ($bookQuery) {
                $bookQuery->where('user_id', Auth::id());
            });

        $totalOrders = (clone $statsQuery)
            ->distinct()
            ->count('order_id');

        $totalBooksSold = (clone $statsQuery)
            ->sum('quantity');

        $totalSales = (clone $statsQuery)
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as total')
            ->value('total');

        return view('seller.orders.index', compact(
            'orderItems',
            'totalOrders',
            'totalBooksSold',
            'totalSales'
        ));
    }

    // تغییر وضعیت و ثبت کد رهگیری
    public function update(Request $request, OrderItem $orderItem)
    {
        // بررسی مالکیت کتاب
        abort_unless(
            $orderItem->book &&
            $orderItem->book->user_id == Auth::id(),
            403
        );

        // بررسی پرداخت سفارش
        abort_unless(
            $orderItem->order &&
            $orderItem->order->payment_status === 'paid',
            403,
            'این سفارش هنوز پرداخت نشده است.'
        );

        // جلوگیری از تغییر سفارش ارسال‌شده
        if (
            $orderItem->status === 'shipped' &&
            ! empty($orderItem->tracking_code)
        ) {
            return back()->with(
                'error',
                'این سفارش قبلاً ارسال شده و امکان ویرایش ندارد.'
            );
        }
        // اعتبارسنجی اولیه
        $validated = $request->validateWithBag('sellerOrder', [
            'status' => [
                'required',
                'in:pending,processing,shipped',
            ],

            'tracking_code' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $trackingCode = trim($validated['tracking_code'] ?? '');

        // فقط برای وضعیت ارسال شده کد رهگیری اجباری است
        if ($validated['status'] === 'shipped' && $trackingCode === '') {

            return back()
                ->withErrors([
                    'tracking_code_'.$orderItem->id => 'برای تغییر وضعیت سفارش ابتدا کد رهگیری را وارد کنید.',
                ], 'sellerOrder')
                ->withInput();
        }

        $oldTrackingCode = trim($orderItem->tracking_code ?? '');

        $newTrackingCode = trim($validated['tracking_code'] ?? '');

        $isFirstTrackingRegistration =
        $oldTrackingCode === '' && $newTrackingCode !== '';

        // ذخیره اطلاعات
        $orderItem->update([
            'status' => $validated['status'],
            'tracking_code' => $trackingCode !== ''
                ? $trackingCode
                : $orderItem->tracking_code,
        ]);

        // ارسال پیام فقط هنگام ثبت اولیه کد رهگیری
        if ($isFirstTrackingRegistration) {

            $buyer = $orderItem->order->user;

            if ($buyer && $buyer->bale_chat_id) {

                $buttonUrl = route('bale.order', $orderItem->order_id);

                $message =
    '🔔 سفارش شماره '.$orderItem->order_id."\n\n".
    "فروشنده کد رهگیری سفارش شما را ثبت کرده است.\n\n".
    'کد رهگیری: '.$newTrackingCode;

                app(BaleService::class)->sendTrackingNotification(
                    $buyer->bale_chat_id,
                    $message,
                    $buttonUrl
                );
            }
        }

        return redirect()
            ->route('seller.orders.index')
            ->with('success', 'با موفقیت ذخیره شد.');
    }
}
