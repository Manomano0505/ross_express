<?php
namespace App\Domain\Services;

use App\Domain\Notifications\SmsProvider;

class NotificationService
{
    public function __construct(private SmsProvider $sms) {}

    public function sendPaymentLink(string $phone, string $url): void
    {
        $this->sms->send($phone, "Ross Express — Lien de paiement: {$url}");
    }

    public function sendOtpToRecipient(string $phone, string $message): void
    {
        $this->sms->send($phone, $message);
    }
}
