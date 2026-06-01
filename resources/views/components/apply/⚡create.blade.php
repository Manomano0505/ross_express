<?php

use App\Models\CourierApplication;

    use Livewire\Component;
    use Livewire\WithFileUploads;

    new class extends Component
    {   
        use WithFileUploads;

        public $apply=[];
        public $iteration=0;
        public $driver_licence;
        public $cni;

        public function rules(){
            return [
                'apply.firstname'=>'required',
                'apply.lastname'=>'required',
                'apply.phone'=>'required|regex:/^\+22901\d{8}$/|unique:users,phone',//make the validation directly in users table to easier the courier account creation
                'apply.city'=>'required',
                'cni'=>'required|file|mimes:jpeg,png,jpg,pdf|max:10480', // 10 mo
                'driver_licence'=>'nullable|file|mimes:jpeg,png,jpg,pdf|max:20480', // 20 mo
                'apply.birthday'=>['required','date','before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
                'apply.notes'=>'required|string|max:500|min:20',
                'apply.email'=>'required|email|unique:users,email', //make the validation directly in users table to easier the courier account creation
                'apply.address'=>'nullable|string',
                'apply.experience'=>'required|string',
                'apply.source'=>'required|string',
            ];
        }

        public function messages()
        {
            return [
                // Prénom / Nom / City / Phone
                'apply.firstname.required' => 'Le prénom est obligatoire.',
                'apply.lastname.required'  => 'Le nom est obligatoire.',
                'apply.city.required'  => 'La ville est obligatoire.',
                'apply.phone.required'  => 'Le téléphone est obligatoire.',
                'apply.phone.unique'  => 'Ce numéro de téléphone existe déjà.',
                'apply.phone.regex'  => 'Le numéro doit être au format +229 01 XX XX XX XX.',

                // CNI
                'cni.required' => 'La pièce d’identité (CNI) est obligatoire.',
                'cni.file'     => 'La CNI doit être un fichier valide.',
                'cni.mimes'    => 'La CNI doit être au format jpeg, png, jpg ou pdf.',
                'cni.max'      => 'La taille de la CNI ne doit pas dépasser 10 Mo.',

                // Permis de conduire
                'driver_licence.file'  => 'Le permis de conduire doit être un fichier valide.',
                'driver_licence.mimes' => 'Le permis de conduire doit être au format jpeg, png, jpg ou pdf.',
                'driver_licence.max'   => 'La taille du permis de conduire ne doit pas dépasser 20 Mo.',

                // Date de naissance
                'apply.birthday.required' => 'La date de naissance est obligatoire.',
                'apply.birthday.date'     => 'La date de naissance doit être une date valide.',
                'apply.birthday.before_or_equal' =>
                    'Vous devez avoir au moins 18 ans pour postuler.',

                // Notes / motivation
                'apply.notes.required' => 'La motivation est obligatoire.',
                'apply.notes.string'   => 'La motivation doit être un texte valide.',
                'apply.notes.min'      => 'La motivation doit contenir au moins 20 caractères.',
                'apply.notes.max'      => 'La motivation ne doit pas dépasser 500 caractères.',

                // Email
                'apply.email.required' => 'L’adresse email est obligatoire.',
                'apply.email.email'    => 'Veuillez saisir une adresse email valide.',
                'apply.email.unique'   => 'Cette adresse email a déjà été utilisée pour une candidature.',

                // Adresse
                'apply.address.string' => 'L’adresse doit être un texte valide.',

                // Expérience
                'apply.experience.required' => 'L’expérience est obligatoire.',
                'apply.experience.string' => 'L’expérience doit être un texte valide.',

                // Source
                'apply.source.required' => 'Le champ "Comment avez-vous connu notre service ?" est obligatoire.',
                'apply.source.string' => 'Le champ "Comment avez-vous connu notre service ?" doit être un texte valide.',
            ];
        }

        public function save(){

            $this->validate();

            //cni link
            $cni_link= $this->cni->storePublicly('courier_applications','public');

            //driver_licence link
            if (!empty($this->driver_licence)) {

                $driver_licence_link= $this->driver_licence->storePublicly('courier_applications','public');
            }

            //dd($this->apply,$cni_link,$driver_licence_link);

            CourierApplication::create([
                'firstname'=>$this->apply['firstname'],
                'lastname'=>$this->apply['lastname'],
                'phone'=>$this->apply['phone'],
                'city'=>$this->apply['city'],
                'notes'=>$this->apply['notes'],
                'email'=>$this->apply['email'],
                'source'=>$this->apply['source'],
                'birthday'=>$this->apply['birthday'],
                'address'=>$this->apply['address'] ?? null,
                'experience'=>$this->apply['experience'] ?? null,
                'driver_licence'=>$driver_licence_link ?? null,
                'identity_card'=>$cni_link,
            ]);

            $this->js(<<<'JS'
                Swal.fire({
                  icon: "success",
                  title: "Félicitation",
                  text: "Votre candidature a été envoyé avec succès , une équipe se chargera de l'analyser et de vous faire un retour dans les 48H",
                });
            JS);

            //reset file input
            $this->iteration++;

            //reset others inputs

            $this->reset();

        }

    };
?>

<div>
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-rx-primary mb-2">Candidature</span>
            <h2 class="fw-bold">Postulez maintenant</h2>
            <p class="text-muted">Remplissez le formulaire ci-dessous et rejoignez-nous</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="rx-card">
                    <div class="card-body p-4 p-lg-5">
                        <form wire:submit="save" >

                            <!-- Informations personnelles -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3 text-rx-primary">
                                    <i class="bi bi-person-circle me-2"></i>Informations personnelles
                                </h5>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Nom</label>

                                        <input type="text" class="form-control @error('apply.lastname') is-invalid @enderror" wire:model="apply.lastname" placeholder="Votre nom" required>
                                        
                                        @error('apply.lastname')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Prénom</label>
                                        <input type="text" class="form-control @error('apply.firstname') is-invalid @enderror" wire:model="apply.firstname" placeholder="Votre prénom" required>
                                        @error('apply.firstname')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Email</label>
                                        <input type="email" class="form-control @error('apply.email') is-invalid @enderror" wire:model="apply.email" placeholder="votremail@exemple.com" required>
                                        @error('apply.lastname')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Téléphone</label>
                                        <input type="text" class="form-control @error('apply.phone') is-invalid @enderror" wire:model="apply.phone" placeholder="229 01 XX XX XX XX" required>
                                        @error('apply.phone')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Date de naissance</label>
                                        <input type="date" class="form-control @error('apply.birthday') is-invalid @enderror" wire:model="apply.birthday" required>
                                        @error('apply.birthday')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Ville de résidence</label>
                                        <input type="text" class="form-control @error('apply.city') is-invalid @enderror" wire:model="apply.city" placeholder="Cotonou, Calavi, Godomey…" required>
                                        @error('apply.city')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label rx-required">Adresse complète</label>
                                        <textarea class="form-control @error('apply.address') is-invalid @enderror" rows="2" wire:model="apply.address" required></textarea>
                                        @error('apply.address')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Documents -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3 text-rx-secondary">
                                    <i class="bi bi-file-earmark-text me-2"></i>Documents à fournir
                                </h5>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">CNI ou Passeport</label>
                                        <input type="file" class="form-control @error('cni') is-invalid @enderror" wire:model="cni" accept=".pdf,.jpg,.jpeg,.png" id="{{$iteration}}" required>
                                        @error('cni')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                        <small class="text-muted">Format PDF, JPG, JPEG ou PNG - Max 10 Mo</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Permis de conduire</label>
                                        <input type="file" class="form-control @error('driver_licence') is-invalid @enderror" wire:model="driver_licence" accept=".pdf,.jpg,.jpeg,.png" id="{{$iteration}}">
                                        @error('driver_licence')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                        <small class="text-muted">Format PDF, JPG , JPEG ou PNG - Max 20 Mo</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations complémentaires -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3 text-rx-primary">
                                    <i class="bi bi-chat-left-text me-2"></i>Informations complémentaires
                                </h5>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label rx-required">Expérience dans la livraison</label>
                                        <select class="form-select @error('apply.experience') is-invalid @enderror" wire:model="apply.experience">
                                            <option value="">-- Sélectionnez --</option>
                                            <option value="aucune">Aucune expérience</option>
                                            <option value="moins_1an">Moins d'1 an</option>
                                            <option value="1_3ans">1 à 3 ans</option>
                                            <option value="plus_3ans">Plus de 3 ans</option>
                                        </select>
                                        @error('apply.experience')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label rx-required">Pourquoi souhaitez-vous nous rejoindre ?</label>
                                        <textarea class="form-control @error('apply.notes') is-invalid @enderror" rows="4" wire:model="apply.notes"></textarea>
                                        @error('apply.notes')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label rx-required">Comment avez-vous connu ROSS EXPRESS ?</label>
                                        <select class="form-select @error('apply.source') is-invalid @enderror" wire:model="apply.source" required>
                                            <option value="">-- Sélectionnez --</option>
                                            <option value="internet">Recherche internet</option>
                                            <option value="reseaux_sociaux">Réseaux sociaux</option>
                                            <option value="bouche_oreille">Bouche à oreille</option>
                                            <option value="annonce">Annonce emploi</option>
                                            <option value="autre">Autre</option>
                                        </select>
                                        @error('apply.source')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-rx-secondary btn-lg px-5">
                                    <i class="bi bi-send me-2"></i>Envoyer ma candidature
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>