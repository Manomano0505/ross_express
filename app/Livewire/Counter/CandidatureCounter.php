<?php

namespace App\Livewire\Counter;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\CourierApplication;

class CandidatureCounter extends Component
{   
    #[On('refreshCandidatureCounter')]
    public function render()
    {   
        $untreatedCandidature = CourierApplication::whereNull('saved_by')->count();
        return view('livewire.counter.candidature-counter',[
            'untreatedCandidature'=>$untreatedCandidature
        ]);
    }
}
