@assets
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  
@endassets

<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Informations candidature</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informations candidature</h5>
                        <div>Les informations du candidat se trouvent ici.</div>
                        <hr>
                        <form>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="lastname">Nom</label>
                                    <input type="text" value="{{$courier_application->lastname}}" class="form-control" id="lastname" placeholder="Nom" readonly>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="firstname">Prénom</label>
                                    <input type="text" value="{{$courier_application->firstname}}" class="form-control " id="firstname" readonly>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="email">Email</label>
                                    <input type="text" value="{{$courier_application->email}}" class="form-control" id="email" readonly>
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="phone">Téléphone</label>
                                    <input type="text" value="{{$courier_application->phone}}" class="form-control" id="phone" readonly>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="birthday">Date de naissance</label>
                                    <input type="date" class="form-control" id="birthday" value="{{$courier_application->birthday?->format('Y-m-d')}}" readonly>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="city">Ville</label>
                                    <input type="text" value="{{$courier_application->city}}" class="form-control" id="city" readonly> 
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="notes">Motivation</label>
                                    <textarea class="form-control" id="notes"> {{$courier_application->notes}}</textarea>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="javascript:history.back()" class="btn btn-danger"><i class="fas fa-arrow-left mr-1"></i> Retour</a>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
            <div x-data="{show: $wire.entangle('open'),motif:''}" class="col-12 col-md-4">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong >Erreur !</strong> {{session('error')}} .
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Validation</h5>
                        <div>Cette action est irrévocable.</div>
                        <hr>
                        @if ($courier_application->status!="pending")
                            <div class="alert alert-danger" role="alert">
                                <h6 class="alert-heading">Attention !!!</h6>
                                <p>Une action a déjà été éffectué pour ce candidat.</p>
                            </div>
                        @else
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-info me-1" wire:click="confirmationValidationCandidat" wire:loading.attr="disabled" wire:target="confirmationValidationCandidat">
                                <i class="ti-check"></i> Valider
                            </button>
                            <button type="submit" class="btn btn-danger"  @click="show=!show">
                                <i class="ti-close"></i> Rejeter
                            </button>
                        </div>
                        @endif

                        <div class="form-group mt-10" x-show="show" x-cloak x-transition>
                            <label class="form-label"></label>
                            <textarea rows="4" class="form-control" placeholder="Motif" wire:model="motif"></textarea>
                            <button type="submit" class="btn btn-danger mt-2" wire:click="rejetCandidat"wire:loading.attr="disabled" wire:target="rejetCandidat">
                                <i class="ti-close"></i> Rejeter
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    @if ($identity_card_extension=="pdf")
                        <iframe src="{{Storage::url($courier_application->identity_card)}}" style="height:225px;"></iframe>
                    @else
                        <img src="{{Storage::url($courier_application->identity_card)}}" class="card-img-top" alt="Document d'identité" style="height:240px;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">Cliquez sur le bouton ci-dessous pour agrandir la pièce d'dentitté.</p>
                        <a href="{{Storage::url($courier_application->identity_card)}}" target="_blank" class="btn btn-info btn-block">Voir document</a>
                    </div>
                </div> 
                @if (!empty($driver_licence_extension))
                    <div class="card">
                        @if ($driver_licence_extension=="pdf")
                            <iframe src="{{Storage::url($courier_application->driver_licence)}}" style="height:225px;"></iframe>
                        @else
                            <img src="{{Storage::url($courier_application->driver_licence)}}" class="card-img-top" alt="Attestion de résidence" style="height:240px;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">Cliquez sur le bouton ci-dessous pour agrandir le permis de conduire.</p>
                            <a href="{{Storage::url($courier_application->driver_licence)}}" target="_blank" class="btn btn-info btn-block">Voir document</a>
                        </div>
                    </div>
                @endif
           </div> 
        </div>
    </div>
</div>
