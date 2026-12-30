<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BaleService
{
    
public function sendMessage($chatId, $message, $buttonUrl = null)
{
    $token = config('services.bale.token');
    $baseUrl = rtrim(config('services.bale.url'), '/');

    if (!$token || !$chatId) {
        return false;
    }

    $data = [
        'chat_id' => (string) $chatId,
        'text' => $message,
    ];

    if ($buttonUrl) {
        $data['reply_markup'] = [
            'inline_keyboard' => [
                [
                    [
                        'text' => 'مشاهده سفارش‌های دریافتی',
                        'url' => $buttonUrl,
                    ],
                ],
            ],
        ];
    }

    try {
        $response = Http::timeout(20)->post(
            $baseUrl . $token . '/sendMessage',
            $data
        );

        return $response->successful()
            && $response->json('ok') === true;

    } catch (\Throwable $e) {
        Log::error('Bale send message error', [
            'message' => $e->getMessage(),
        ]);

        return false;
    }
}


public function sendTrackingNotification($chatId, $message, $buttonUrl)
{
    $token = config('services.bale.token');
    $baseUrl = rtrim(config('services.bale.url'), '/');

    if (!$token || !$chatId) {
        return false;
    }

    try {
        $response = Http::timeout(20)->post(
            $baseUrl . $token . '/sendMessage',
            [
                'chat_id' => (string) $chatId,
                'text' => $message,
                'reply_markup' => [
                    'inline_keyboard' => [
                        [
                            [
                                'text' => 'مشاهده جزئیات سفارش',
                                'url' => $buttonUrl,
                            ],
                        ],
                    ],
                ],
            ]
        );

        return $response->successful()
            && $response->json('ok') === true;

    } catch (\Throwable $e) {

        Log::error('Bale tracking notification error', [
            'message' => $e->getMessage(),
        ]);

        return false;
    }
}


}