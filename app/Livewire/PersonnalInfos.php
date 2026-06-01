<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Validation\Rule;

class PersonnalInfos extends Component
{   
    public $user_info = [];    
    public $user_photo;
    public $iteration = 0;

    public function mount(){
        $this->user_info = auth()->user()->toArray();
    }

    public function rules(){

        return [
            'user_info.name'=>'required',
            'user_info.address'=>'required',
            'user_info.city'=>'required',
            'user_photo'=>'nullable|file|mimes:jpeg,png,jpg,pdf|max:20480', // 20 Mo
            'user_info.district'=>'required',
            'user_info.email'=>['required','email',Rule::unique('users','email')->ignore(auth()->user()->id)],
            'user_info.phone'=>['required','regex:/^\+22901\d{8}$/',Rule::unique('users','phone')->ignore(auth()->user()->id)],
        ];
    }

    public function messages(){
        return [

            // Nom
            'user_info.name.required' => "Le nom est obligatoire.",

            // Adresse
            'user_info.address.required' => "L'adresse est obligatoire.",

            // Ville
            'user_info.city.required' => "La ville est obligatoire.",

            // Quartier / District
            'user_info.district.required' => "Le quartier est obligatoire.",

            // Email
            'user_info.email.required' => "L'adresse email est obligatoire.",
            'user_info.email.email'    => "Veuillez entrer une adresse email valide.",
            'user_info.email.unique'   => "Cette adresse email est déjà utilisée.",

            // Téléphone
            'user_info.phone.required' => "Le numéro de téléphone est obligatoire.",
            'user_info.phone.regex'    => "Le numéro doit être au format +229 01 XX XX XX XX.",
            'user_info.phone.unique'   => "Ce numéro de téléphone est déjà utilisé.",

            // Photo / Document
            'user_photo.file'  => "Le fichier doit être valide.",
            'user_photo.mimes' => "Le fichier doit être au format jpeg, png, jpg ou pdf.",
            'user_photo.max'   => "Le fichier ne doit pas dépasser 20 Mo.",
        ];
    }

    public function render()
    {
        return view('livewire.personnal-infos')
        ->extends('layouts.admin')
        ->title('Modifier infos')
        ->section('content');
    }

    public function save(){        

        $this->validate();dd('ok');

        $userInfos = [
            'name'=>$this->user_info['name'],
            'phone'=>$this->user_info['phone'],
            'email'=>$this->user_info['email'],
            'city'=>$this->user_info['city'],
            'address'=>$this->user_info['address'],
            'district'=>$this->user_info['district'],
        ];

        if (!empty($this->user_photo)) {
            //photo link user_photo
            $photoLink = $this->user_photo->storePublicly('user','public');    
            $userInfos=array_merge($userInfos,['photo'=>$photoLink]);   
        }

        //update marchand Information
        User::where('id',auth()->user()->id)->update($userInfos);

        $this->iteration++;

        session()->flash('success',"Informations modifiée avec succès");

        //reset file

        $this->reset('user_info');

    }
}
