<?php

namespace App\Services\Integrations;

use App\Contracts\NotificationChannel;
use Illuminate\Support\Facades\Log;

/**
 * Stub for WhatsApp Cloud API / Interakt / WATI / Amazon SES / SMS.
 * Logs the message so flows are testable without external credentials.
 */
class LogNotificationChannel implements NotificationChannel
{
    public function __construct(private readonly string $channel = 'whatsapp') {}

    public function name(): string
    {
        return $this->channel;
    }

    public function send(string $to, string $template, array $data = []): bool
    {
        Log::info("[notify:{$this->channel}] {$template} -> {$to}", $data);

        return true;
    }
}
