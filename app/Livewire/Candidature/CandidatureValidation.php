<?php

namespace App\Livewire\Candidature;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\CourierWelcome;
use App\Models\CourierApplication;
use Illuminate\Support\Facades\Hash;
use App\Models\CourierApplicationStatus;

class CandidatureValidation extends Component
{   
    public CourierApplication $courier_application;
    public $motif="";
    public $open = false;

    public function mount(){
        if ($this->courier_application->saved_by!=auth()->user()->id) {
            $this->redirectRoute('home');
        }
    }

    public function render()
    {   
        $identity_card_extension = strtolower(pathinfo($this->courier_application->identity_card, PATHINFO_EXTENSION));
        $driver_licence_extension = !empty($this->courier_application->driver_licence)?strtolower(pathinfo($this->courier_application->driver_licence, PATHINFO_EXTENSION)):'';

        return view('livewire.candidature.candidature-validation',[
            'identity_card_extension'=>$identity_card_extension,
            'driver_licence_extension'=>$driver_licence_extension,
        ])
        ->extends('layouts.admin')
        ->title('validation-candidat')
        ->section('content');
    }

    public function rejetCandidat(){
        $this->validate([
            "motif"=>"required|string|max:500"
        ]);

        if ($this->courier_application->status!="pending") {
            return $this->js(<<<'JS'
                Swal.fire({
                  icon: "error",
                  title: "Oops...",
                  text: "Une action a déjà été éffectué pour ce candidat!",
                });
            JS);

            return "";
        }


        $this->courier_application->update([
            'status'=>'rejected',
            'motif'=>$this->motif
        ]);

        //add the date of sauvegarde
        CourierApplicationStatus::create([
            'courier_application_id'=>$this->courier_application->id,
            'user_id'=>auth()->user()->id,
            'status'=>'rejected',
            'date'=>Carbon::now()
        ]);
        
        //close motif box in the view
        
        $this->open = false;

        $this->js(<<<'JS'
            Swal.fire({
              icon: "success",
              title: "Félicitation...",
              text: "Candidature rejeté avec succès!",
            });
        JS);

        //$this->redirectRoute('ccs.marchandsSaved',navigate: true);
    }

    public function confirmationValidationCandidat(){
        return $this->js(<<<'JS'

            Swal.fire({
                title: "Confirmation de validation",
                text: "Voulez-vous vraiment valider ce candidat ?",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, validé!',
                cancelButtonText: 'Annuler',
                showLoaderOnConfirm: true,
                preConfirm: async () => {
                    try {
                        // Exécution de la fonction validateCandidat()
                        const response = await $wire.validateCandidat();
                        // Une fois la fonction résolue avec succès, fermez la modal
                        Swal.close();
                        if (!response.success) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message,
                            });
        
                            //Empêche le succès
                            return false;
                        }
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer:5000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })
                        Toast.fire({
                          icon: 'success',
                          title:'Candidat validé avec succès'
                        })
                    } catch (error) {
                        // En cas d'erreur on afficher un message
                        Swal.fire({
                          title: 'Erreur!',
                          text: 'Une erreur s\'est produite.',
                          icon: 'error',
                        });
                    }
                },
            });
        JS);
        
    }

    public function validateCandidat(){
        if ($this->courier_application->status!="pending") {
        
            //js response
            return [
                'success' => false,
                'message' => "Une action a déjà été éffectué pour ce candidat!",
            ];

        }

        $this->courier_application->update([
            'status'=>'approved',
            'approved_at'=>Carbon::now()
        ]);
        
        //add the date of sauvegarde
        CourierApplicationStatus::create([
            'courier_application_id'=>$this->courier_application->id,
            'user_id'=>auth()->user()->id,
            'status'=>'approved',
            'date'=>Carbon::now()
        ]);

        //create courier account
        $userInfos = [
            'firstname'=>$this->courier_application->firstname,
            'lastname'=>$this->courier_application->lastname,
            'phone'=>$this->courier_application->phone,
            'email'=>$this->courier_application->email,
            'password'=>Str::random(8)
        ];

        $client = User::Create(
            [
                'name' => $userInfos['firstname'],
                'email' => $userInfos['email'],
                'phone' => $userInfos['phone'],
                'password' => Hash::make($userInfos['password']),
            ]
        );

        $client->assignRole('Courier');

        //send email to the courier

        Mail::to($userInfos['email'])->send(new CourierWelcome($userInfos));
        
        //js response
        return [
            'success' => true,
            'message' => 'Candidat validé avec succès',
        ];

        //$this->redirectRoute('cc.marchandsSaved',navigate: true);
    }
}
