<?php

namespace App\Contracts;

/** Communication contract (WhatsApp Cloud API / Interakt / WATI / Amazon SES / SMS). */
interface NotificationChannel
{
    public function name(): string;

    /** Send a templated message to a recipient (phone/email). */
    public function send(string $to, string $template, array $data = []): bool;
}
