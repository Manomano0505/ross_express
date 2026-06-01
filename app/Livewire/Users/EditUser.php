<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EditUser extends Component
{   

    use WithFileUploads;

    public User $user;

    public $photo;
    public $iteration = 0;
    public $password;
    public $password_confirmation;
    public $role;

    public function mount(){
        $this->role = $this->user->roles->first()->name;
    }

    public function render()
    {   
        $extension = strtolower(pathinfo($this->user->photo, PATHINFO_EXTENSION));

        return view('livewire.users.edit-user',[
            'roles'=>Role::all(),
            'extension'=>$extension,
        ])
        ->extends('layouts.admin')
        ->title('Modifier un utilisateur')
        ->section('content');
    }

    public function rules(){
        return [
            'user.name'=>'required',
            'user.district'=>'nullable|string',
            'user.city'=>'nullable|string',
            'user.address'=>'nullable|string',
            'user.is_active'=>'required|boolean',
            'photo'=>'nullable|file|mimes:jpeg,png,jpg,pdf',
            'role'=>'required|exists:roles,name',
            'user.phone'=>['required','regex:/^\+22901\d{8}$/',Rule::unique('users','phone')->ignore($this->user->id)],
            'user.email'=>['required','email',Rule::unique('users','email')->ignore($this->user->id)],
        ];
    }

    public function messages(){

        return [

            // Nom
            'user.name.required' => "Le nom est obligatoire.",

            // Statut
            'user.is_active.required' => "Veuillez indiquer si l'utilisateur est actif.",
            'user.is_active.boolean'  => "La valeur du statut est invalide.",

            // Photo
            'photo.file'  => "Le fichier envoyé doit être valide.",
            'photo.mimes' => "La photo doit être au format jpeg, png, jpg ou pdf.",

            // Rôle
            'role.required' => "Veuillez sélectionner un rôle.",
            'role.exists'   => "Le rôle sélectionné est invalide.",

            // Téléphone
            'user.phone.required' => "Le numéro de téléphone est obligatoire.",
            'user.phone.regex'    => "Le numéro doit être au format +22901 XX XX XX XX.",
            'user.phone.unique'   => "Ce numéro de téléphone est déjà utilisé.",

            // Email
            'user.email.required' => "L'adresse email est obligatoire.",
            'user.email.email'    => "Veuillez entrer une adresse email valide.",
            'user.email.unique'   => "Cette adresse email est déjà utilisée.",

        ];
    }

    public function UpdateUser(){

        //start traitement
        $this->validate();

        $userEditInfo = [
            'name'=>$this->user->name,
            'phone'=>$this->user->phone,
            'city'=>$this->user->city ?? null,
            'district'=>$this->user->district ?? null,
            'address'=>$this->user->address ?? null,
            'email'=>$this->user->email,
            'is_active'=>$this->user->is_active,
        ];

        if (!empty($this->photo)) {
            $photoDocument = $this->photo->storePublicly('photo','public');
            $userEditInfo=array_merge($userEditInfo,['photo'=>$photoDocument]);
        }

        //update user Information
        User::where('id',$this->user->id)->update($userEditInfo);

        //reset input file 
        $this->iteration++;

        //message flash
        session()->flash('success',"Utilisateur modifié avec succès");
    }

    public function resetPassword(){

        $this->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ]);

        //password updating
        User::where('id',$this->user->id)->update([
            'password'=>Hash::make($this->password),
        ]);

        //reset field
        $this->reset('password','password_confirmation');

        //message flash
        session()->flash('resetSuccess',"Mot de passe modifié avec succès");
    }
}
