<?php

namespace App\Livewire;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ChangePassword extends Component
{   
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function rules()
    {
        return [
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(){
        return [
            'current_password.required' => "Veuillez entrer votre mot de passe actuel.",

            'new_password.required'  => "Veuillez entrer un nouveau mot de passe.",
            'new_password.string'    => "Le nouveau mot de passe doit être une chaîne de caractères valide.",
            'new_password.min'       => "Le nouveau mot de passe doit contenir au moins :min caractères.",
            'new_password.confirmed' => "La confirmation du nouveau mot de passe ne correspond pas.",
        ];
    }

    public function render()
    {
        return view('livewire.change-password')
        ->extends('layouts.admin')
        ->title('Modifier mot de passe')
        ->section('content');
    }

    public function save()
    {
        $this->validate();

        $user = Auth::user();

        // Vérifier l'ancien mot de passe
        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'L’ancien mot de passe est incorrect.');
            return;
        }

        // Mettre à jour le mot de passe
        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        // Réinitialiser les champs
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        // Message de succès
        session()->flash('success', 'Mot de passe mis à jour avec succès ✅');
    }
}
