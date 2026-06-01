<?php

namespace App\Livewire\Candidature;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use App\Models\CourierApplication;
use App\Models\CourierApplicationStatus;
use App\Livewire\Counter\CandidatureCounter;
use App\Livewire\Candidature\CandidatureList;

class CandidatureList extends Component
{   
    use WithPagination;

    public $endDate;
    public $search="";
    public $startDate;   
    public $filterByPeriodTable=[];
    
    #[On('refreshAdministrationCandidatureListComponent')]
    public function render()
    {   
        $candidatures = CourierApplication::whereNull('saved_by');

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

        return view('livewire.candidature.candidature-list',[
            'candidatures'=>$candidatures->latest()->paginate(15),
        ])
        ->extends('layouts.admin')
        ->title('Liste des candidatures')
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

    public function saveCandidature(CourierApplication $courier_application){
        if ($courier_application->saved_by != null) {

            //refresh component
            $this->dispatch('refreshAdministrationCandidatureListComponent')->to(CandidatureList::class); 

            //sweet alert 
            $this->js(<<<'JS'
                Swal.fire({
                  title: "Erreur de sauvegarde",
                  text: "Cette candidature est déjà enrégistrée par un autre administrateur",
                  icon: "error"
                });
            JS);
        }else{

            $courier_application->update([
                'saved_by'=>auth()->user()->id,
            ]);

            //add the date of sauvegarde
            CourierApplicationStatus::create([
                'courier_application_id'=>$courier_application->id,
                'user_id'=>auth()->user()->id,
                'status'=>'halfValidation',
                'date'=>Carbon::now()
            ]);

            /*refresh admin validation list counter component
            $this->dispatch('adminValidationListCounterComponent')->to(AdminValidationListCounterComp::class); 

            //refresh only admin card list validation  counter component
            $this->dispatch('adminCardListValidationCounterComponent')->to(AdminCardListValidationCounterComp::class); 

            //refresh only admin recharge list validation counter component
            $this->dispatch('adminRechargeListValidationCounterComponent')->to(AdminRechargeListValidationCounterComp::class); */

            //sweet alert
            $this->js(<<<'JS'
                const Toast = Swal.mixin({
                  toast: true,
                  position: "top-end",
                  showConfirmButton: false,
                  timer: 4000,
                  timerProgressBar: true,
                  didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                  }
                });
                Toast.fire({
                  icon: "success",
                  title: "Candidature enrégistrée avec succès"
                });
            JS);

            //refresh counter in the nav
            $this->dispatch('refreshCandidatureCounter')->to(CandidatureCounter::class);
        }
    }
}
