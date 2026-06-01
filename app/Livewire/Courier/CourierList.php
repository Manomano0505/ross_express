<?php

namespace App\Livewire\Courier;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class CourierList extends Component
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
        $users = User::role('Courier');

        $users->when(!empty($this->search), function($users){
            $this->resetPage();
            $users->whereAny([
                'firstname',
                'lastname',
                'phone',
                'email'
            ],'LIKE','%'.$this->search.'%');
        });

        if (!empty($this->categorie)) {
            if ($this->categorie == 'false') {
                $users->where('is_active',0);
            }else{
                $users->where('is_active',1); 
            }
        }

        if (!empty($this->is_available)) {
            if ($this->is_available == 'false') {
                $users->where('is_available',0);
            }else{
                $users->where('is_available',1); 
            }
        }

        if(!empty($this->filterByPeriodTable)){
            
            $users->whereDate('created_at','>=',$this->startDate)->whereDate('created_at','<=',$this->endDate);
        };

        return view('livewire.courier.courier-list',[
            'users'=>$users->latest()->paginate(15),
            'total_users'=>User::role('Courier')->count(),
            'active_users'=>User::role('Courier')->where('is_active',1)->count(),
            'inactive_users'=>User::role('Courier')->where('is_active',0)->count(),
            'available_users'=>User::role('Courier')->where('is_active',1)->where('is_available',1)->count(),
            'inavailable_users'=>User::role('Courier')->where('is_active',1)->where('is_available',0)->count(),
        ])
        ->extends('layouts.admin')
        ->title("Liste des livreurs")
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
