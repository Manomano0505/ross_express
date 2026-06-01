<?php

namespace App\Livewire\Courier;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class CourierShow extends Component
{
    use WithPagination;

    public User $user;
    public $endDate;
    public $search="";
    public $startDate;
    public $categorie;    
    public $is_available;    
    public $filterByPeriodTable=[];

    public function render()
    {   
        $extension = strtolower(pathinfo($this->user->photo, PATHINFO_EXTENSION));

        $deliveries = $this->user->deliveries();


        $deliveries->when(!empty($this->search), function($deliveries){
            $this->resetPage();
            $deliveries->whereAny([
                'firstname',
                'lastname',
                'phone',
                'email'
            ],'LIKE','%'.$this->search.'%');
        });

        if (!empty($this->categorie)) {
            
        }

        if(!empty($this->filterByPeriodTable)){
            
            $deliveries->whereDate('created_at','>=',$this->startDate)->whereDate('created_at','<=',$this->endDate);
        };

        return view('livewire.courier.courier-show',[
                "extension"=>$extension,
                'deliveries'=>$deliveries->latest()->paginate(15),
            ])
        ->extends('layouts.admin')
        ->title('Infos livreur')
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

    public function actionToggle(){

        $this->user->is_active = !$this->user->is_active;

        $this->user->saveQuietly();
    }
}
