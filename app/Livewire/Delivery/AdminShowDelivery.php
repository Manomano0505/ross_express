<?php

namespace App\Livewire\Delivery;

use App\Models\User;
use App\DeliveryStatus;
use Livewire\Component;
use App\Models\Delivery;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;
use App\Domain\Services\DeliveryStatusService;

class AdminShowDelivery extends Component
{   
    public Delivery $delivery;
    public $courier_id;

    public function render()
    {
        return view('livewire.delivery.admin-show-delivery',[
            'available_couriers'=>User::role('Courier')->where('is_active',1)->where('is_available',1)->get()
        ])
        ->extends('layouts.admin')
        ->title("Infos de la livraison")
        ->section('content');
    }

    public function assign(DeliveryStatusService $statusService)
    {
        $this->validate([
            'courier_id' => ['required','exists:users,id']
        ],[
            'courier_id.exists'=>"Veuillez choisir un utilisateur valide"
        ]);

       //Charger et vérifier le livreur sélectionné
        $courier = User::role('Courier')
            ->where('id', $this->courier_id)
            ->first();

        if (!$courier) {
            $this->addError('courier_id', "Ce compte n'est pas un livreur.");
            return;
        }

        if ((int)$courier->is_available !== 1) {
            $this->addError('courier_id', "Ce livreur n'est pas disponible pour le moment.");
            return;
        }

        // empêcher assignation si déjà assignée
        if ($this->delivery->courier_id !== null) {
            $this->addError('courier_id', "Cette livraison est déjà assignée à un autre livreur.");
           return;
        }

        // assigner le livreur
        $this->delivery->update([
            'courier_id' => $this->courier_id,
        ]);

        // rendre le livreur indisponible
        $courier->is_available = 0;
        $courier->saveQuietly();

        // changer le statut + enregistrer l'historique
        $statusService->changeStatus(
            $this->delivery,
            DeliveryStatus::ASSIGNED,
            auth()->user()
        );

        session()->flash('success','Livreur assigné avec succès.');

        // redirect vers la même page
        return redirect()->route('administration.deliveries.adminShowDelivery', $this->delivery->id);
    }

    #[Computed] 
    public function stepperDatas(): array
    {
        $allSteps = [
            'PENDING' => [
                'title' => 'Demande créée',
                'desc'  => 'Le client a soumis la course.',
            ],
            'AWAITING_PAYMENT' => [
                'title' => 'En attente de paiement',
                'desc'  => 'Le lien de paiement a été généré et envoyé au payeur.',
            ],
            'VALIDATED' => [
                'title' => 'Validée',
                'desc'  => 'Paiement confirmé. La livraison peut être traitée.',
            ],
            'ASSIGNED' => [
                'title' => 'Assignée',
                'desc'  => 'Coursier sélectionné et notifié.',
            ],
            'PICKUP_EN_ROUTE' => [
                'title' => 'Vers le point de départ',
                'desc'  => 'Le livreur se dirige vers le lieu de récupération.',
            ],
            'PICKED_UP' => [
                'title' => 'Colis récupéré',
                'desc'  => 'Le colis a bien été pris en charge par le livreur.',
            ],
            'IN_TRANSIT' => [
                'title' => 'En transit',
                'desc'  => 'Le colis est en route vers sa destination.',
            ],
            'ARRIVED' => [
                'title' => 'Arrivé à destination',
                'desc'  => 'Le livreur est arrivé chez le destinataire.',
            ],
            'DELIVERED' => [
                'title' => 'Livrée',
                'desc'  => 'Livraison confirmée par saisie du code OTP.',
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
            ->get()
            ->keyBy('to_status');

        $currentStatus = $this->delivery->status;

        $terminalStatuses = ['DELIVERED', 'FAILED', 'CANCELLED'];

        $reachedStatuses = $histories->keys()->toArray();

        $steps = [];

        foreach ($allSteps as $status => $config) {
            $history = $histories->get($status);

            $class = '';
            if (in_array($status, $reachedStatuses, true)) {
                $class = 'done';
            }

            if ($status === $currentStatus) {
                $class = 'current';
            }

            if ($status === 'DELIVERED' && in_array('DELIVERED', $reachedStatuses, true)) {
                $class = 'delivered';
            }

            if ($status === 'FAILED' && in_array('FAILED', $reachedStatuses, true)) {
                $class = 'failed';
            }

            if ($status === 'CANCELLED' && in_array('CANCELLED', $reachedStatuses, true)) {
                $class = 'cancelled';
            }

            // Si un statut terminal est atteint, les étapes suivantes restent neutres
            if (in_array($currentStatus, $terminalStatuses, true) && !in_array($status, $reachedStatuses, true)) {
                $class = '';
            }

            $steps[] = [
                'status' => $status,
                'title' => $config['title'],
                'desc' => $config['desc'],
                'meta' => $history?->changed_at?->format('d-m-Y • H:i') ?? '—',
                'class' => $class,
            ];
        }

        return $steps;
    }

}
