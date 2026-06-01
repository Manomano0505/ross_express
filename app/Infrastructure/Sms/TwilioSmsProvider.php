<?php

namespace App\Infrastructure\Sms;

use App\Domain\Notifications\SmsProvider;
use Twilio\Rest\Client;

class TwilioSmsProvider implements SmsProvider
{
    public function __construct()
    {
        //
    }

    public function send(string $phone, string $message): void
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.from');

        $client = new Client($sid, $token);

        $client->messages->create($phone, [
            'from' => $from,
            'body' => $message,
        ]);
    }
}
