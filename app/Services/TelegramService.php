<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected ?string $botToken;
    protected ?string $adminChatId;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->adminChatId = config('services.telegram.admin_chat_id');
    }

    /**
     * Kirim pesan teks ke chat_id admin yang sudah dikonfigurasi.
     * Mengembalikan true jika berhasil, false jika gagal (tidak melempar exception
     * supaya kegagalan Telegram tidak menggagalkan proses utama, misal submit pengajuan).
     */
    public function sendToAdmin(string $message): bool
    {
        if (empty($this->botToken) || empty($this->adminChatId)) {
            Log::warning('Telegram: bot_token atau admin_chat_id belum dikonfigurasi di .env');
            return false;
        }

        try {
            $response = Http::timeout(10)->post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
                'chat_id' => $this->adminChatId,
                'text' => $message,
                'parse_mode' => 'HTML',
            ]);

            if (!$response->successful()) {
                Log::error('Telegram gagal mengirim pesan: ' . $response->body());
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Telegram exception: ' . $e->getMessage());
            return false;
        }
    }
}