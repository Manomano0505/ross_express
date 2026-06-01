<?php

namespace App\Livewire\Delivery;

use App\DeliveryStatus;
use Livewire\Component;
use App\Models\Delivery;
use Livewire\Attributes\Computed;
use App\Domain\Services\DeliveryStatusService;

class CustomerShowDelivery extends Component
{   

    public Delivery $delivery;

    public function mount(Delivery $delivery){

        $this->authorize('view', $this->delivery); 

        $this->delivery = $delivery;
    }

    public function render()
    {
        return view('livewire.delivery.customer-show-delivery')
        ->extends('layouts.admin')
        ->title("Infos de la livraison")
        ->section('content');
    }

    #[Computed] 
    public function clientStepperDatas(): array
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

    public function confirmationStopDelivery(){
        return $this->js(<<<'JS'

            Swal.fire({
                title: "Confirmation de suspension",
                text: "Voulez-vous vraiment suspendre cette livraison?",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, suspendre!',
                cancelButtonText: 'Annuler',
                showLoaderOnConfirm: true,
                preConfirm: async () => {
                    try {
                        // Exécution de la fonction stopDelivery()
                        const response = await $wire.stopDelivery();
                        // Une fois la fonction résolue avec succès, fermez la modal
                        Swal.close();
                        if (!response.success) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message,
                            });
        
                            //Empêche le succès
                            return false;
                        }
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer:5000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })
                        Toast.fire({
                          icon: 'success',
                          title:'Livraison suspendue avec succès'
                        })
                    } catch (error) {
                        // En cas d'erreur, vous pouvez afficher un message d'erreur si nécessaire
                        Swal.fire({
                          title: 'Erreur!',
                          text: 'Une erreur s\'est produite.',
                          icon: 'error',
                        });
                    }
                },
            });
        JS);
        
    }

    public function stopDelivery(DeliveryStatusService $statusService){

        if ($this->delivery->status != DeliveryStatus::ASSIGNED || $this->delivery->status != DeliveryStatus::AWAITING_PAYMENT) {
            
            //js response
            return [
                'success' => false,
                'message' => "Cette livraison ne peut plus être suspendu car elle est déjà en cours de livraison",
            ];
        }

        // rendre le livreur disponible a nouveau
        $courier = $this->delivery->courier;

        $courier->is_available = 1;
        $courier->saveQuietly();

        // changer le statut + enregistrer l'historique
        $statusService->changeStatus(
            $this->delivery,
            DeliveryStatus::CANCELLED,
            auth()->user()
        );

        //js response
        return [
            'success' => true,
            'message' => 'Livraison suspendue avec succès',
        ];
    }
}
