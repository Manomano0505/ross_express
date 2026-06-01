<?php

namespace App\Domain\Notifications;

interface SmsProvider {
    public function send(string $phone, string $message): void;
}
