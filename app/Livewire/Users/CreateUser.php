<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use App\Mail\UserWelcome;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CreateUser extends Component
{   
    use WithFileUploads;

    public $user =[];
    public $photo;
    public $password;
    public $password_confirmation;
    public $iteration = 0;

    public function render()
    {
        return view('livewire.users.create-user',[
            'roles'=>Role::all(),
        ])
        ->extends('layouts.admin')
        ->title("Ajout d'utilisateur")
        ->section('content');
    }

    public function rules(){
        return [
            'user.name'=>'required',
            'user.city'=>'nullable|string',
            'user.district'=>'nullable|string',
            'user.address'=>'nullable|string',
            'user.phone'=>'required|regex:/^\+22901\d{8}$/|unique:users,phone',
            'user.email'=>'required|email|unique:users,email',
            'photo'=>'required|file|mimes:jpeg,png,jpg,pdf',
            'user.role'=>'required|exists:roles,name',
        ];
    }

    public function messages(){
        return [

            // Nom
            'user.name.required' => "Le nom est obligatoire.",

            // Ville
            'user.city.string' => "La ville doit être une chaîne de caractères valide.",

            // Quartier
            'user.district.string' => "Le quartier doit être une chaîne de caractères valide.",

            // Adresse
            'user.address.string' => "L'adresse doit être une chaîne de caractères valide.",

            // Téléphone
            'user.phone.required' => "Le numéro de téléphone est obligatoire.",
            'user.phone.regex'    => "Le numéro doit être au format +229 01 XX XX XX XX.",
            'user.phone.unique'   => "Ce numéro de téléphone est déjà utilisé.",

            // Email
            'user.email.required' => "L'adresse email est obligatoire.",
            'user.email.email'    => "Veuillez entrer une adresse email valide.",
            'user.email.unique'   => "Cette adresse email est déjà utilisée.",

            // Photo
            'photo.required' => "La photo est obligatoire.",
            'photo.file'     => "Le fichier envoyé doit être valide.",
            'photo.mimes'    => "La photo doit être au format jpeg, png, jpg ou pdf.",

            // Rôle
            'user.role.required' => "Veuillez sélectionner un rôle.",
            'user.role.exists'   => "Le rôle sélectionné est invalide.",

        ];
    }

    public function save(){
        //dd($this->user);

        $this->validate();

        $photoDocument = $this->photo->storePublicly('photo','public');

        $userInfos = [
            'name'=>$this->user['name'],
            'email'=>$this->user['email'],
            'password'=>Str::random(8)
        ];

        $client = User::create([
            'name'=>$this->user['name'],
            'phone'=>$this->user['phone'],
            'email'=>$this->user['email'],
            'city'=>$this->user['city'] ?? null,
            'district'=>$this->user['district'] ?? null,
            'address'=>$this->user['address'] ?? null,
            'photo'=>$photoDocument,
            'password'=>Hash::make($userInfos['password']),
        ]);

        $client->assignRole($this->user['role']);

        //reset file input
        $this->iteration++;

        //reset form file
        $this->reset();

        //send connexion mail to the user

        Mail::to($userInfos['email'])->send(new UserWelcome($userInfos));

        //flash message
        session()->flash('success', 'Utilisateur crée avec succès');
        
        //$this->redirectRoute('admin.addUser');
    }

    
}
