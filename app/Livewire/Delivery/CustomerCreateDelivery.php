<?php

namespace App\Livewire\Delivery;

use Livewire\Component;

class CustomerCreateDelivery extends Component
{
    public function render()
    {
        return view('livewire.delivery.customer-create-delivery')
        ->extends('layouts.admin')
        ->title("Demander livraison")
        ->section('content');
    }
}
