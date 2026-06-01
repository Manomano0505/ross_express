@assets
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>   
@endassets

<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Info Livraison</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <ul>
                        <li>{{$error}}</li>
                    </ul>
                @endforeach
                {{-- expr --}}
            @endif
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong >Félicitation !</strong> {{session('success')}} .
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="rx-pagehead mb-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div class="mb-2">
                            <h1 class="h4 mb-1" style="font-weight:900;">Nouvelle demande</h1>
                            <div class="text-muted">Formulaire de demande de livraison
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-4">
                <!-- Carte Résumé -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Besoin d'aide?</h5>
                        <div>Support et zones de service.</div>
                        
                        <hr>
                        
                        <button class="btn btn-rx-primary btn-block mb-2" type="button" >
                            <i class="fab fa-whatsapp mr-2"></i>Whatsapp
                        </button>

                        <button class="btn btn-rx-outline btn-block" style="border: 1px solid rgba(6,78,182,.25);">
                            <i class="fas fa-phone mr-2"></i>Appeler
                        </button>

                        <hr>

                        <h5 class="card-title">Villes couverte</h5>
                        <span class="badge text-bg-light border ml-1 mb-1">Cotonou</span>
                        <span class="badge text-bg-light border ml-1 mb-1">Abomey-Calavi</span>
                        <span class="badge text-bg-light border ml-1 mb-1">Porto-Novo</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Trajet</h5>
                        <hr>
                        <form method="POST" action="{{ route('delivery.store') }}">
                        @csrf
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">Adresse de départ</label><span style="color:red;">*</span>
                                    <input type="text" name="pickup_address"
                                    class="form-control @error('pickup_address') is-invalid @enderror"
                                    value="{{ old('pickup_address') }}"
                                    placeholder="Ex: Cotonou , Etoile rouge" required>

                                    @error('pickup_address')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                                <div class="form-group col-md-6">
                                    <label for="email">Adresse d'arrivée</label><span style="color:red;">*</span>
                                    <input type="text" name="dropoff_address"
                                        class="form-control @error('dropoff_address') is-invalid @enderror"
                                        value="{{ old('dropoff_address') }}"
                                        placeholder="Ex: Calavi , Clôture UAC" required>

                                    @error('dropoff_address')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div><hr class="my-1"></div>
                            <div><div class="font-weight-bold mb-4">COLIS</div></div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="rx-required">Type de colis</label><span style="color:red;">*</span>
                                    <select name="package_type"
                                        class="form-control @error('package_type') is-invalid @enderror" required>

                                        <option value="">-- Choisir --</option>
                                        <option value="documents" {{ old('package_type') == 'documents' ? 'selected' : '' }}>Documents</option>
                                        <option value="nourriture" {{ old('package_type') == 'nourriture' ? 'selected' : '' }}>Nourriture</option>
                                        <option value="fragile" {{ old('package_type') == 'fragile' ? 'selected' : '' }}>Fragile</option>
                                        <option value="autre" {{ old('package_type') == 'autre' ? 'selected' : '' }}>Autre</option>
                                    </select>

                                    @error('package_type')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="package_description">Description du colis</label>
                                    <textarea name="package_description"
                                        class="form-control @error('package_description') is-invalid @enderror"
                                        rows="2">{{ old('package_description') }}</textarea>

                                    @error('package_description')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div><hr class="my-1"></div>
                            <div><div class="font-weight-bold mb-4">DESTINATAIRE</div></div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="recipient_name" class="rx-required">Nom complet</label><span style="color:red;">*</span>
                                        <input type="text" name="recipient_name" class="form-control @error('recipient_name') is-invalid @enderror" placeholder="Prénom NOM" value="{{ old('recipient_name') }}" required>
                                    @error('recipient_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                               
                                <div class="form-group col-md-6">
                                    <label for="recipient_email" class="form-label rx-required">Email</label><span style="color:red;">*</span>
                                    <input type="email" name="recipient_email" class="form-control @error('recipient_email') is-invalid @enderror" value="{{ old('recipient_email') }}" placeholder="email.destinataire@exemple.com" required >

                                    @error('recipient_email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                               
                                <div class="form-group col-md-6">
                                    <label for="recipient_phone" class="rx-required">Téléphone</label><span style="color:red;">*</span>
                                    <input type="text" value="{{ old('recipient_phone') }}" name="recipient_phone" class="form-control @error('recipient_phone') is-invalid @enderror" placeholder="+229 01 XX XX XX XX XX" required>

                                    @error('recipient_phone')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                               
                                <div class="form-group col-md-6">
                                    <label for="recipient_address" class="form-label">Adresse</label>
                                    <input type="text" name="recipient_address" class="form-control @error('recipient_address') is-invalid @enderror" value="{{ old('recipient_address') }}" placeholder="Adresse complète du destinataire">

                                    @error('recipient_address')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            
                            <div><hr class="my-1"></div>
                            <div><div class="font-weight-bold mb-4">PAIEMENT</div></div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="payer" class="rx-required">Qui paie la livraison ?</label> <span style="color:red;">*</span>
                                    <select name="payer"
                                        class="form-control @error('payer') is-invalid @enderror" required>

                                        <option value="">-- Choisir --</option>
                                        <option value="SENDER" {{ old('payer') == 'SENDER' ? 'selected' : '' }}>Expéditeur</option>
                                        <option value="RECIPIENT" {{ old('payer') == 'RECIPIENT' ? 'selected' : '' }}>Destinataire</option>
                                    </select>

                                    @error('payer')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                                <div class="form-group col-md-6">
                                    <label for="reason">Motif de la livraison</label>
                                        <input type="text" name="reason" class="form-control @error('reason') is-invalid @enderror" placeholder="Urgence, cadeau, express..." value="{{ old('reason') }}">

                                    @error('reason')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <!-- Conditions -->
                                <div class="form-check">
                                    <input class="form-check-input @error('accept_terms') is-invalid @enderror" type="checkbox" name="accept_terms" id="acceptTerms">
                                    <label class="form-check-label rx-required" for="acceptTerms">
                                        J'accepte les <a href="#" class="text-rx-primary">conditions générales de livraison</a> et la <a href="#" class="text-rx-primary">politique de confidentialité</a>
                                    </label> <span style="color: red;">*</span>
                                </div>
                                @error('accept_terms')
                                    <span class="text-danger d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <a href="javascript:history.back()" class="btn btn-danger"><i class="fas fa-arrow-left mr-1"></i> Retour</a>
                                <button type="submit" class="btn btn-primary ml-2" wire:loading.attr="disabled"><i class="fas fa-save mr-1"></i> Enrégistrer</button> 
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>      
    </div>
</div>
