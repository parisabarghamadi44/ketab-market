<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Expire unpaid orders after their payment deadline';

    public function handle(): int
    {
        $orders = Order::with('items.book')
    ->where('payment_status', 'pending')
    ->whereNull('payment_authority')
    ->whereNotNull('payment_expires_at')
    ->where('payment_expires_at', '<=', now())
    ->get();
            

        foreach ($orders as $order) {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$lockedOrder ||
                    $lockedOrder->payment_status !== 'pending' ||
                    !$lockedOrder->payment_expires_at ||
                    $lockedOrder->payment_expires_at->isFuture()
                ) {
                    return;
                }

                $lockedOrder->update([
                    'payment_status' => 'expired',
                    'status' => 'cancelled',
                ]);

                foreach ($lockedOrder->items as $item) {
                    if ($item->book) {
                        $item->book->update([
                            'is_available' => true,
                        ]);
                    }
                }
            });
        }

        $this->info('بررسی سفارش‌های منقضی‌شده انجام شد.');

        return self::SUCCESS;
    }
}