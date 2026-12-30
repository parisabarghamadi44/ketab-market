<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;


class BaleController extends Controller
{
    // انتقال کاربر به ربات بله
    public function connect()
    {
        $user = Auth::user();

        $token = Str::random(40);

        Cache::put(
            'bale_connect_' . $token,
            $user->id,
            now()->addMinutes(10)
        );

        $url = 'https://ble.ir/BookStorebot?start=' . $token;

        return redirect()->away($url);
    }

    // انتقال خریدار به جزئیات سفارش از طریق دکمه بله
    public function order($orderId)
{
    if (Auth::check()) {
        return redirect()->route('orders.show', $orderId);
    }

    session([
        'url.intended' => route('orders.show', $orderId)
    ]);

    return redirect()->route('login');
}
}