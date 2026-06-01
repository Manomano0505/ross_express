<?php
namespace App\Domain\Services;

use App\Models\User;
use App\DeliveryStatus;
use App\Models\Delivery;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Domain\Services\DeliveryStatusService;

class DeliveryService
{   
    public function __construct(
        private DeliveryStatusService $statusService
    ) {}

    public function createDelivery(array $data, ?User $client): Delivery
    {   
        return DB::transaction(function () use ($data, $client) {
            $delivery = Delivery::create([
                ...$data,
                'client_id' => $client?->id,
                'reference' => $this->generateReference(),
                'status' => DeliveryStatus::PENDING->value,
                'payment_status' => 'PENDING',
            ]);

            // Historiser le statut initial (PENDING)
            // from_status = null car c'est la création
            $this->statusService->recordInitialStatus($delivery, null);

            return $delivery;
        });
    }

    private function generateReference(): string
    {
        return 'RX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));
    }
}
