<?php
namespace App\Infrastructure\Sms;

use App\Domain\Notifications\SmsProvider;
use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProvider
{
    public function send(string $phone, string $message): void
    {
        Log::info("[SMS] {$phone} => {$message}");
    }
}
