<?php

namespace App\Livewire\Delivery;

use Livewire\Component;
use App\Models\Delivery;
use Livewire\Attributes\Computed;
use App\Domain\Services\OtpService;
use App\Domain\Services\DeliveryStatusService;

class CourierShowDelivery extends Component
{   
    public Delivery $delivery;
    public $otp;

    public function mount(Delivery $delivery){

        $this->authorize('view', $this->delivery); 

        $this->delivery = $delivery;
    }
    public function render()
    {
        return view('livewire.delivery.courier-show-delivery')
        ->extends('layouts.admin')
        ->title("Infos de la livraison")
        ->section('content');
    }

    #[Computed] 
    public function courierStepperDatas(): array
    {
        $labels = [
            'PENDING' => [
                'title' => 'Demande créée',
                'desc'  => 'La demande de livraison a été enregistrée.',
            ],
            'AWAITING_PAYMENT' => [
                'title' => 'En attente de paiement',
                'desc'  => 'Le paiement est en attente de confirmation.',
            ],
            'VALIDATED' => [
                'title' => 'Validée',
                'desc'  => 'Le paiement a été confirmé.',
            ],
            'ASSIGNED' => [
                'title' => 'Assignée',
                'desc'  => 'La livraison vous a été attribuée.',
            ],
            'PICKUP_EN_ROUTE' => [
                'title' => 'Vers le point de départ',
                'desc'  => 'Vous vous dirigez vers le lieu de récupération.',
            ],
            'PICKED_UP' => [
                'title' => 'Colis récupéré',
                'desc'  => 'Le colis a bien été pris en charge.',
            ],
            'IN_TRANSIT' => [
                'title' => 'En transit',
                'desc'  => 'Le colis est en route vers sa destination.',
            ],
            'ARRIVED' => [
                'title' => 'Arrivé à destination',
                'desc'  => 'Vous êtes arrivé au lieu de remise.',
            ],
            'DELIVERED' => [
                'title' => 'Livrée',
                'desc'  => 'Livraison confirmée par code OTP.',
            ],
            'FAILED' => [
                'title' => 'Échec',
                'desc'  => 'La livraison a échoué.',
            ],
            'CANCELLED' => [
                'title' => 'Annulée',
                'desc'  => 'La livraison a été annulée.',
            ],
        ];

        $histories = $this->delivery->history()
            ->orderBy('changed_at')
            ->get();

        $lastStatus = $histories->last()?->to_status;

        return $histories->map(function ($history) use ($labels, $lastStatus) {
            $status = $history->to_status;

            $class = 'done';

            if ($status === $lastStatus) {
                $class = 'current';
            }

            if ($status === 'DELIVERED') {
                $class = 'delivered';
            }

            if ($status === 'FAILED') {
                $class = 'failed';
            }

            if ($status === 'CANCELLED') {
                $class = 'cancelled';
            }

            return [
                'status' => $status,
                'title'  => $labels[$status]['title'] ?? $status,
                'desc'   => $labels[$status]['desc'] ?? 'Statut mis à jour.',
                'meta'   => optional($history->changed_at)->format('d-m-Y • H:i'),
                'class'  => $class,
            ];
        })->toArray();
    }

    public function confirmOtp(Delivery $delivery, DeliveryStatusService $statusService, OtpService $otpService){

        $this->authorize('confirmOtp', $delivery);

        $this->validate(['otp' => ['required']]);

        $statusService->confirmDeliveredWithOtp($delivery, $this->otp, auth()->user(), $otpService);

        return session()->with('success', 'Livraison confirmée (OTP valide).');
    }
}
