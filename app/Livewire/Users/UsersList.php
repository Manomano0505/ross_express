<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersList extends Component
{   
    use WithPagination;

    public $endDate;
    public $search="";
    public $startDate;
    public $categorie;    
    public $filterByPeriodTable=[];

    public function render()
    {   
        $users = User::with('roles:id,name');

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

        if(!empty($this->filterByPeriodTable)){
            
            $users->whereDate('created_at','>=',$this->startDate)->whereDate('created_at','<=',$this->endDate);
        };

        return view('livewire.users.users-list',[
            'users'=>$users->latest()->paginate(15),
        ])
        ->extends('layouts.admin')
        ->title('Liste des utilisateurs')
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
