<?php

namespace App\Livewire\Delivery;

use App\DeliveryStatus;
use Livewire\Component;
use App\Models\Delivery;
use Livewire\WithPagination;

class CourierDeliveriesList extends Component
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
        $deliveries = Delivery::where('courier_id',auth()->user()->id);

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

        return view('livewire.delivery.courier-deliveries-list',[
            'deliveries'=>$deliveries->latest()->paginate(15),
            'pending_deliveries'=>Delivery::where('status',DeliveryStatus::PENDING)->where('courier_id',auth()->user()->id)->count(),
            'delivered_deliveries'=>Delivery::where('status',DeliveryStatus::DELIVERED)->where('courier_id',auth()->user()->id)->count(),
            'canceled_deliveries'=>Delivery::where('status',DeliveryStatus::CANCELLED)->where('courier_id',auth()->user()->id)->count(),
            'assigned_deliveries'=>Delivery::where('status',DeliveryStatus::ASSIGNED)->where('courier_id',auth()->user()->id)->count(),
            'failed_deliveries'=>Delivery::where('status',DeliveryStatus::FAILED)->where('courier_id',auth()->user()->id)->count(),
        ])
        ->extends('layouts.admin')
        ->title("Liste des livraisons")
        ->section('content');
    }
}
