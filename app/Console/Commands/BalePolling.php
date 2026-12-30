<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class BalePolling extends Command
{
    protected $signature = 'bale:poll';

    protected $description = 'Receive Bale bot updates';

    public function handle()
    {
        $baseUrl = config('services.bale.url');
        $token = config('services.bale.token');

        if (!$token) {
            $this->error('توکن ربات تنظیم نشده است.');
            return self::FAILURE;
        }

$api = rtrim($baseUrl, '/') . $token;
        // حذف Webhook قبلی برای استفاده از Long Polling
        $delete = Http::timeout(20)
            ->post($api . '/deleteWebhook');

        if (!$delete->successful() ||
            !$delete->json('ok')) {
            $this->error('حذف Webhook قبلی ناموفق بود.');
            return self::FAILURE;
        }

        $this->info('Bale polling started...');

        $offset = 0;

        while (true) {
            try {

                $response = Http::timeout(45)
                    ->get($api . '/getUpdates', [
                        'offset' => $offset,
                        'timeout' => 30,
                    ]);

                if (!$response->successful() ||
                    !$response->json('ok')) {
                    sleep(3);
                    continue;
                }

                $updates = $response->json('result', []);

                foreach ($updates as $update) {

                    $offset = $update['update_id'] + 1;

                    $message = $update['message'] ?? null;

                    if (!$message) {
                        continue;
                    }

                    $chatId = $message['chat']['id'] ?? null;
                    $text = $message['text'] ?? '';

                    if (!$chatId) {
                        continue;
                    }

                    // بررسی دستور شروع ربات
                    if (!preg_match(
                        '/^\/start(?:\s+([A-Za-z0-9]+))?$/',
                        trim($text),
                        $matches
                    )) {
                        continue;
                    }

                    $connectToken = $matches[1] ?? null;

                    if (!$connectToken) {
                        $reply = 'برای اتصال حساب، ابتدا از داخل سایت روی دکمه اتصال به ربات بله بزنید.';

                        $this->sendMessage($api, $chatId, $reply);
                        continue;
                    }

                    $userId = Cache::get(
                        'bale_connect_' . $connectToken
                    );

                    if (!$userId) {
                        $this->sendMessage(
                            $api,
                            $chatId,
                            'لینک اتصال نامعتبر یا منقضی شده است. دوباره از سایت اقدام کنید.'
                        );

                        continue;
                    }

                    $user = User::find($userId);

                    if (!$user) {
                        continue;
                    }

                    // جلوگیری از اتصال یک چت به چند حساب
                    $alreadyConnected = User::where(
                        'bale_chat_id',
                        (string) $chatId
                    )->where('id', '!=', $user->id)->exists();

                    if ($alreadyConnected) {
                        $this->sendMessage(
                            $api,
                            $chatId,
                            'این حساب بله قبلاً به حساب دیگری متصل شده است.'
                        );

                        continue;
                    }

                    $user->update([
                        'bale_chat_id' => (string) $chatId,
                    ]);

                    Cache::forget(
                        'bale_connect_' . $connectToken
                    );

                    $this->sendMessage(
                        $api,
                        $chatId,
                        'اتصال حساب شما به کتاب‌مارکت با موفقیت انجام شد. از این پس اعلان های سایت را دریافت می‌کنید.'
                    );

                    $this->info(
                        'User ' . $user->id . ' connected.'
                    );
                }

            } catch (\Throwable $e) {

                $this->error('Polling error: ' . $e->getMessage());

                sleep(3);
            }
        }
    }

    private function sendMessage($api, $chatId, $text)
    {
        return Http::timeout(20)
            ->post($api . '/sendMessage', [
                'chat_id' => $chatId,
                'text' => $text,
            ]);
    }
}
