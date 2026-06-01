<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class ShowUser extends Component
{   
    public User $user;

    public function render()
    {   
        $extension = strtolower(pathinfo($this->user->photo, PATHINFO_EXTENSION));

        return view('livewire.users.show-user',[
                "extension"=>$extension,
            ])
        ->extends('layouts.admin')
        ->title('Infos utilisateur')
        ->section('content');
    }
}
