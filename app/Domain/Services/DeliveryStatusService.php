<?php

namespace App\Domain\Services;

use App\Models\User;
use App\DeliveryStatus;
use App\Models\Delivery;
use Illuminate\Support\Facades\DB;
use App\Models\DeliveryStatusHistory;
use Illuminate\Validation\ValidationException;

class DeliveryStatusService
{
    public function changeStatus(Delivery $delivery, DeliveryStatus $to, ?User $actor = null): void
    {
        if ($to === DeliveryStatus::DELIVERED) {
            throw new \RuntimeException('Use confirmDeliveredWithOtp() for DELIVERED.');
        }

        DB::transaction(function () use ($delivery, $to, $actor) {
            $from = $delivery->status;

            $delivery->update(['status' => $to->value]);

            DeliveryStatusHistory::create([
                'delivery_id' => $delivery->id,
                'from_status' => $from,
                'to_status' => $to->value,
                'changed_by' => $actor?->id,
                'changed_at' => now(),
            ]);
        });
    }

    public function confirmDeliveredWithOtp(
        Delivery $delivery,
        string $otp,
        User $courier,
        OtpService $otpService
    ): void {
        if (!$otpService->verifyForDelivery($delivery, $otp)) {
            throw ValidationException::withMessages([
                'otp' => 'OTP invalide/expiré ou non encore envoyé au destinataire.',
            ]);
        }

        DB::transaction(function () use ($delivery, $courier) {
            $from = $delivery->status;

            $delivery->update(['status' => DeliveryStatus::DELIVERED->value]);

            DeliveryStatusHistory::create([
                'delivery_id' => $delivery->id,
                'from_status' => $from,
                'to_status' => DeliveryStatus::DELIVERED->value,
                'changed_by' => $courier->id,
                'changed_at' => now(),
            ]);

            //rendre le livreur disponible

            $courier->is_available = 0;

            $courier->saveQuietly();
        });
    }

    public function recordInitialStatus(Delivery $delivery, ?User $actor = null): void
    {
        DeliveryStatusHistory::create([
            'delivery_id' => $delivery->id,
            'from_status' => null,
            'to_status' => $delivery->status,
            'changed_by' => $actor?->id,
            'changed_at' => now(),
        ]);
    }
}
