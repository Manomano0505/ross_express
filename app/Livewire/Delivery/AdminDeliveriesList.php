<?php

namespace App\Livewire\Delivery;

use App\DeliveryStatus;
use Livewire\Component;
use App\Models\Delivery;
use Livewire\WithPagination;

class AdminDeliveriesList extends Component
{   
    use WithPagination;

    public $endDate;
    public $search="";
    public $startDate;
    public $categorie;    
    public $is_available;    
    public $filterByPeriodTable=[];

    public function render()
    {   
        $deliveries = Delivery::with('courier:id,name');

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
        return view('livewire.delivery.admin-deliveries-list',[
            'deliveries'=>$deliveries->latest()->paginate(15),
            'pending_deliveries'=>Delivery::where('status',DeliveryStatus::PENDING)->count(),
            'delivered_deliveries'=>Delivery::where('status',DeliveryStatus::DELIVERED)->count(),
            'canceled_deliveries'=>Delivery::where('status',DeliveryStatus::CANCELLED)->count(),
            'assigned_deliveries'=>Delivery::where('status',DeliveryStatus::ASSIGNED)->count(),
            'failed_deliveries'=>Delivery::where('status',DeliveryStatus::FAILED)->count(),
        ])
        ->extends('layouts.admin')
        ->title("Liste des livraisons")
        ->section('content');
    }

    public function filterByPeriod(){
        $this->validate([
            'startDate'=>'required|date',
            'endDate'=>'required|date|after:startDate'
        ],[

            'startDate.required'=>'Veuillez entrer la date de début',
            'startDate.date'=>'La date de début doit être une date',
            'endDate.required'=>'Veuillez entrer la date de fin',
            'endDate.date'=>'La date de fin doit être une date',
            'endDate.after'=>'La date de fin doit être inférieur ou égale à la date de début',

        ]);

        array_push($this->filterByPeriodTable,$this->startDate,$this->endDate);
    }

    public function resetFilterByDate(){
        
        $this->reset('filterByPeriodTable','endDate','startDate');
    }
}
