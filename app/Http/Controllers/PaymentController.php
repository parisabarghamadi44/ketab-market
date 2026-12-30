<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use App\Services\BaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // ارسال درخواست پرداخت به زرین‌پال

    // ارسال درخواست پرداخت به زرین‌پال
    public function pay(Order $order)
    {
        // بررسی مالکیت سفارش
        abort_unless($order->user_id === Auth::id(), 403);

        // دریافت آخرین اطلاعات سفارش
        $order->refresh();

        // جلوگیری از پرداخت مجدد
        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'این سفارش قبلاً پرداخت شده است.');
        }

        // جلوگیری از پرداخت سفارش لغوشده
        if ($order->status === 'cancelled') {
            return back()->with('error', 'این سفارش لغو شده است.');
        }

        // جلوگیری از پرداخت سفارش با وضعیت پرداخت منقضی‌شده
        if ($order->payment_status === 'expired') {
            return back()->with('error', 'مهلت پرداخت این سفارش به پایان رسیده است.');
        }

        // اطلاعات تحویل گیرنده باید کامل و ذخیره شده باشد
        $shippingComplete = filled($order->recipient_name)
            && filled($order->recipient_phone)
            && filled($order->province)
            && filled($order->city)
            && filled($order->address)
            && filled($order->postal_code);

        if (! $shippingComplete) {
            return back()->with(
                'error',
                'لطفاً ابتدا اطلاعات تحویل گیرنده را کامل کرده و ذخیره کنید.'
            );
        }

        // بررسی مهلت پرداخت
        if (
            $order->payment_expires_at &&
            $order->payment_expires_at->isPast()
        ) {
            return back()->with(
                'error',
                'مهلت پرداخت این سفارش به پایان رسیده است.'
            );
        }

        // بررسی مبلغ
        if ($order->total_price <= 0) {
            return back()->with('error', 'مبلغ سفارش معتبر نیست.');
        }

        $merchantId = config('zarinpal.merchant_id');

        if (empty($merchantId)) {
            return back()->with(
                'error',
                'تنظیمات درگاه پرداخت انجام نشده است.'
            );
        }

        // استفاده مجدد از درخواست پرداخت قبلی
        if (
            $order->payment_status === 'pending' &&
            $order->payment_authority
        ) {
            return redirect()->away(
                config('zarinpal.gateway_url').
                $order->payment_authority
            );
        }

        $amountInRial = (int) round(
            (float) $order->total_price * 10
        );

        try {

            $response = Http::acceptJson()
                ->asJson()
                ->timeout(20)
                ->post(config('zarinpal.request_url'), [
                    'merchant_id' => $merchantId,
                    'amount' => $amountInRial,
                    'currency' => 'IRR',
                    'description' => 'خرید کتاب - سفارش شماره '.$order->id,
                    'callback_url' => route('payment.callback'),
                    'metadata' => [
                        'email' => $order->user->email,
                    ],
                ]);

            $result = $response->json();

            if (
                $response->successful() &&
                ($result['data']['code'] ?? null) == 100 &&
                ! empty($result['data']['authority'])
            ) {

                $authority = $result['data']['authority'];

                DB::transaction(function () use ($order, $authority) {

                    $lockedOrder = Order::whereKey($order->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        $lockedOrder->payment_status !== 'pending' ||
                        $lockedOrder->status === 'cancelled' ||
                        (
                            $lockedOrder->payment_expires_at &&
                            $lockedOrder->payment_expires_at->isPast()
                        )
                    ) {
                        throw new \RuntimeException(
                            'مهلت پرداخت سفارش به پایان رسیده است.'
                        );
                    }

                    $lockedOrder->update([
                        'payment_authority' => $authority,
                    ]);
                });

                return redirect()->away(
                    config('zarinpal.gateway_url').$authority
                );
            }

            Log::warning('ZarinPal payment request failed', [
                'order_id' => $order->id,
                'response' => $result,
            ]);

            return back()->with(
                'error',
                'در ایجاد درخواست پرداخت مشکلی پیش آمد.'
            );

        } catch (\Throwable $e) {

            Log::error('ZarinPal connection error', [
                'order_id' => $order->id,
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'ارتباط با درگاه پرداخت برقرار نشد یا سفارش دیگر قابل پرداخت نیست.'
            );
        }
    }

    // بررسی نتیجه بازگشت از زرین‌پال

    // بررسی نتیجه بازگشت از زرین‌پال
    public function callback(Request $request)
    {
        $authority = $request->query('Authority');
        $status = $request->query('Status');

        if (! $authority) {
            return redirect()
                ->route('home')
                ->with('error', 'اطلاعات بازگشت از درگاه معتبر نیست.');
        }

        $order = Order::where('payment_authority', $authority)
            ->first();

        if (! $order) {
            return redirect()
                ->route('home')
                ->with('error', 'سفارش موردنظر پیدا نشد.');
        }

        // جلوگیری از تأیید مجدد پرداخت
        if ($order->payment_status === 'paid') {

            $this->notifySellers($order);

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'پرداخت این سفارش قبلاً تأیید شده است.');
        }

        // بررسی لغو پرداخت توسط خریدار
        if (strtoupper((string) $status) !== 'OK') {

            DB::transaction(function () use ($order, $authority) {

                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedOrder->payment_authority !== $authority ||
                    $lockedOrder->payment_status === 'paid'
                ) {
                    return;
                }

                $lockedOrder->update([
                    'payment_status' => 'failed',
                    'payment_authority' => null,
                ]);

                foreach ($lockedOrder->items()->get() as $item) {

                    if (! $item->book_id) {
                        continue;
                    }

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
            });

            return redirect()
                ->route('orders.show', $order->id)
                ->with('error', 'پرداخت انجام نشد یا توسط شما لغو شد.');
        }

        $merchantId = config('zarinpal.merchant_id');

        if (empty($merchantId)) {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('error', 'تنظیمات درگاه پرداخت انجام نشده است.');
        }

        // تبدیل تومان به ریال
        $amountInRial = (int) round(
            (float) $order->total_price * 10
        );

        try {

            // تأیید تراکنش توسط سرور زرین‌پال
            $response = Http::acceptJson()
                ->asJson()
                ->timeout(20)
                ->post(config('zarinpal.verify_url'), [
                    'merchant_id' => $merchantId,
                    'amount' => $amountInRial,
                    'authority' => $authority,
                ]);

            $result = $response->json();

            $code = $result['data']['code'] ?? null;
            $refId = $result['data']['ref_id'] ?? null;

            if (
                ! $response->successful() ||
                ! in_array($code, [100, 101]) ||
                empty($refId)
            ) {

                Log::warning('ZarinPal verification failed', [
                    'order_id' => $order->id,
                    'authority' => $authority,
                    'response' => $result,
                ]);

                return redirect()
                    ->route('orders.show', $order->id)
                    ->with(
                        'error',
                        'پرداخت هنوز توسط درگاه تأیید نشده است. لطفاً بعداً دوباره بررسی کنید.'
                    );
            }

            // ثبت نهایی پرداخت
            DB::transaction(function () use ($order, $result, $authority) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // جلوگیری از ثبت پرداخت تکراری

                if ($lockedOrder->payment_status === 'paid') {
                    return;
                }

                // اطمینان از یکسان بودن شناسه پرداخت
                if (
                    $lockedOrder->payment_authority !== $authority ||
                    $lockedOrder->payment_status !== 'pending'
                ) {
                    throw new \RuntimeException(
                        'وضعیت سفارش با درخواست پرداخت مطابقت ندارد.'
                    );
                }

                $lockedOrder->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                    'payment_ref_id' => (string) $result['data']['ref_id'],
                    'paid_at' => now(),
                ]);

            });

            $this->notifySellers($order->fresh());

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'پرداخت با موفقیت تأیید شد.');

        } catch (\Throwable $e) {

            Log::error('ZarinPal callback error', [
                'order_id' => $order->id,
                'authority' => $authority,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('orders.show', $order->id)
                ->with(
                    'error',
                    'در بررسی پرداخت مشکلی پیش آمد. وضعیت پرداخت را دوباره بررسی کنید.'
                );
        }
    }

    private function notifySellers(Order $order)
    {
        $bale = app(BaleService::class);

        $items = $order->items()
            ->with('book')
            ->whereNull('bale_notified_at')
            ->get();

        foreach ($items as $item) {

            if (! $item->book) {
                continue;
            }

            // پیدا کردن فروشنده کتاب
            $seller = User::find($item->book->user_id);

            if (! $seller || ! $seller->bale_chat_id) {
                continue;
            }

            $sellerPanelUrl = route('seller.orders.index');

            $message = "🔔 سفارش جدید دارید!\n\n".
                'شماره سفارش: '.$order->id."\n".
                'نام کتاب: '.$item->book->title."\n".
                'مبلغ: '.number_format($item->price * $item->quantity)." تومان\n".
                "لطفاً وارد پنل فروشندگی خود شوید و سفارش را بررسی کنید.\n";
            $sent = $bale->sendMessage(
                $seller->bale_chat_id,
                $message,
                $sellerPanelUrl
            );

            if ($sent) {
                $item->update([
                    'bale_notified_at' => now(),
                ]);
            }
        }
    }
}
