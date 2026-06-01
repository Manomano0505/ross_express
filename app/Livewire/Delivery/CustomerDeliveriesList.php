<?php

namespace App\Livewire\Delivery;

use Livewire\Component;
use App\Models\Delivery;

class CustomerDeliveriesList extends Component
{   
    public $endDate;
    public $search="";
    public $startDate;
    public $categorie;    
    public $filterByPeriodTable=[];

    public function render()
    {   
        $deliveries = auth()->user()->deliveries()->with('courier:id,name');

        $deliveries->when(!empty($this->search), function($deliveries){
            $this->resetPage();
            $deliveries->whereAny([
                'reference',
                'pickup_address',
                'dropoff_address',
                'sender_phone',
                'recipient_phone',
            ],'LIKE','%'.$this->search.'%');
        });

        if (!empty($this->categorie)) {
            $deliveries->where('status',$this->categorie);
        }

        return view('livewire.delivery.customer-deliveries-list',[
            'deliveries'=>$deliveries->latest()->paginate(15),
        ])
        ->extends('layouts.admin')
        ->title("Liste des livraisons")
        ->section('content');
    }
}
