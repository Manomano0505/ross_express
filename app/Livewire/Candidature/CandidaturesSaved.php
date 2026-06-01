<?php

namespace App\Livewire\Candidature;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CourierApplication;

class CandidaturesSaved extends Component
{   
    use WithPagination;

    public $endDate;
    public $search="";
    public $startDate;   
    public $filterByPeriodTable=[];

    public function render()
    {   
        $candidatures = CourierApplication::where('saved_by',auth()->user()->id);

        $candidatures->when(!empty($this->search), function($candidatures){
            $this->resetPage();
            $candidatures->whereAny([
                'firstname',
                'lastname',
                'email',
                'phone',
            ],'LIKE','%'.$this->search.'%');
        });

        if(!empty($this->filterByPeriodTable)){
            
            $candidatures->whereDate('created_at','>=',$this->startDate)->whereDate('created_at','<=',$this->endDate);
        };

        return view('livewire.candidature.candidatures-saved',[
            'candidatures'=>$candidatures->latest()->paginate(15),
        ])
        ->extends('layouts.admin')
        ->title('Candidatures sauvegardées')
        ->section('content');
    }
}
