<?php
namespace App\Domain\Services;

use App\Models\Delivery;
use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function __construct(private NotificationService $notificationService) {}

    public function generateAndSendToRecipient(Delivery $delivery): void
    {
        $plainOtp = (string) random_int(100000, 999999);

        $otp = $delivery->otp;
        if (!$otp) {
            $otp = new OtpCode(['delivery_id' => $delivery->id]);
        }

        $otp->code_hash = Hash::make($plainOtp);
        $otp->expires_at = now()->addHours(24);
        $otp->sent_to_recipient = true;
        $otp->sent_at = now();
        $otp->used_at = null;
        $otp->save();

        $message = "Ross Express — Code de confirmation: {$plainOtp}. "
            . "Ne le communiquez au livreur qu’à la réception du colis.";

        $this->notificationService->sendOtpToRecipient($delivery->recipient_phone, $message);
    }

    public function verifyForDelivery(Delivery $delivery, string $plainOtp): bool
    {
        $otp = $delivery->otp;
        if (!$otp) return false;
        if (!$otp->sent_to_recipient) return false;
        if ($otp->used_at) return false;
        if ($otp->expires_at && now()->greaterThan($otp->expires_at)) return false;

        if (!Hash::check($plainOtp, $otp->code_hash)) return false;

        $otp->update(['used_at' => now()]);
        return true;
    }
}
