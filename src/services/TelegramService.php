<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

final class TelegramService
{
    public function send(string $message): void
    {
        $token = coffee_env('TELEGRAM_BOT_TOKEN');
        $chat = coffee_env('TELEGRAM_CHAT_ID');
        if (!preg_match('/^[0-9]+:[A-Za-z0-9_-]+$/D', $token) || $chat === '') {
            throw new RuntimeException('Telegram configuration is incomplete');
        }
        if (mb_strlen($message, 'UTF-8') > 4000) {
            throw new RuntimeException('Telegram message exceeds the supported length');
        }

        $curl = curl_init('https://api.telegram.org/bot' . $token . '/sendMessage');
        if ($curl === false) {
            throw new RuntimeException('Cannot initialize Telegram transport');
        }
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['chat_id' => $chat, 'text' => $message]),
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 8,
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $result = is_string($body) ? json_decode($body, true) : null;
        if ($status !== 200 || ($result['ok'] ?? false) !== true) {
            throw new RuntimeException('Telegram transmission failed');
        }
    }
}
