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
            <div class="col-12">
                <div class="rx-pagehead mb-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div class="mb-2">
                            <h1 class="h4 mb-1" style="font-weight:900;">Détail livraison</h1>
                            <div class="text-muted">
                                Référence <span class="font-weight-bold">{{$delivery->reference}}</span> — timeline, OTP, assignation.
                            </div>
                        </div>

                        <div class="d-flex flex-wrap">
                            <button class="btn btn-rx-primary mr-2 mb-2" 
                                    type="button" type="button" 
                                    data-toggle="modal" 
                                    data-target="#exampleModalCenter"
                                    style="border-radius: 20px;">
                                <i class="far fa-check-circle mr-2"></i>Confirmer (OTP)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">

                            <div class="mb-2">
                                <div class="font-weight-bold">Informations livraison</div>
                                <div class="text-muted">Départ → Arrivé</div>
                            </div>

                            @if ($delivery->status == "PENDING")
                               <span class="badge badge-warning">{{$delivery->status}}</span>
                            @endif

                            @if ($delivery->status == "ASSIGNED" || $delivery->status == "AWAITING_PAYMENT")
                               <span class="badge badge-info">{{$delivery->status}}</span>
                            @endif

                            @if ($delivery->status == "DELIVERED")
                               <span class="badge badge-success">{{$delivery->status}}</span>
                            @endif

                            @if ($delivery->status == "FAILED" || $delivery->status == "CANCELED")
                               <span class="badge badge-danger">{{$delivery->status}}</span>
                            @endif

                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <div class="text-muted">Départ</div>
                                <div class="font-weight-bold">{{$delivery->pickup_address}}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="text-muted">Arrivé</div>
                                <div class="font-weight-bold">{{$delivery->dropoff_address}}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="text-muted">Type colis</div>
                                <div class="font-weight-bold">{{$delivery->package_type}}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="text-muted">Paiement</div>
                                <div class="font-weight-bold">
                                    @if ($delivery->payer=="RECIPIENT")
                                        À la livraison  — Payeur : Destinataire
                                    @else
                                       Déjà éffectué
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="font-weight-bold">Expéditeur</div>
                                <div class="text-muted">Nom : {{$delivery->sender_name}}</div>
                                <div class="text-muted">Tel : {{$delivery->sender_phone}}</div>
                                <div class="text-muted">E-mail : {{$delivery->sender_email}}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="font-weight-bold">Destinataire</div>
                                <div class="text-muted">Nom : {{$delivery->recipient_name}}</div>
                                <div class="text-muted">Tel : {{$delivery->recipient_phone}}</div>
                                <div class="text-muted">E-mail : {{$delivery->recipient_email}}</div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Progression -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start">
                            
                            <div class="mb-2">
                                <h2 class="h5 mb-1">Progression</h2>
                                <div class="small text-muted">Timeline / stepper</div>
                            </div>

                            <div class="d-flex flex-wrap">
                                <span class="badge badge-light border mr-2 mb-2">
                                    <i class="fas fa-lock mr-1"></i> OTP requis
                                </span>
                                <span class="badge badge-light border mb-2">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Tracking
                                </span>
                            </div>

                        </div>

                        <ol class="rx-stepper mt-3">
                            @forelse($this->courierStepperDatas as $step)
                                <li class="{{ $step['class'] }}">
                                    <div class="dot"></div>
                                    <div>
                                        <div class="title">{{ $step['title'] }}</div>
                                        <div class="meta">{{ $step['meta'] }}</div>
                                        <div class="desc">{{ $step['desc'] }}</div>
                                    </div>
                                </li>
                            @empty
                                <li>
                                    <div class="dot"></div>
                                    <div>
                                        <div class="title">Aucun historique</div>
                                        <div class="meta">—</div>
                                        <div class="desc">Aucun statut n’a encore été enregistré pour cette livraison.</div>
                                    </div>
                                </li>
                            @endforelse
                        </ol>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <!-- Actions rapides -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="font-weight-bold mb-3">Actions rapides</div>

                        <button class="btn btn-rx-outline btn-block mb-2" style="border: 1px solid rgba(6,78,182,.25);">
                            <i class="fas fa-map-marker-alt mr-2"></i>Ouvrir itinéraire
                        </button>

                        <button class="btn btn-rx-outline btn-block mb-2" type="button" style="border: 1px solid rgba(6,78,182,.25);">
                            <i class="fas fa-phone mr-2"></i>Appeler support
                        </button>

                        <button class="btn btn-outline-secondary btn-block">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Signaler un problème
                        </button>

                        <hr>

                        <div class="text-muted">
                            Les coordonnées affichées peuvent être masquées selon les règles de confidentialité.
                        </div>

                    </div>
                </div>

                <!-- Carte -->
                <div class="card shadow-sm mt-3">
                    <div class="card-body">
                        <div class="font-weight-bold mb-3">Carte</div>
                        <div class="bg-light rounded border d-flex align-items-center justify-content-center"
                             style="height:260px;">
                            <div class="text-center">
                                <i class="far fa-map" style="font-size:40px;"></i>
                                <div class="font-weight-bold mt-2">Google Maps</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-shield-alt"></i> Confirmation OTP</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="material-icons">close</i>
                        </button>
                    </div>

                    <div class="modal-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong >Félicitation !</strong> {{session('success')}} .
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong >Erreur !</strong> {{session('error')}} .
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        <form>
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="otp">Code OTP</label>
                                    <input type="text" wire:model="otp" class="form-control @error('otp') is-invalid @enderror" required>
                                </div>
                                @error('otp')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        <button type="submit" wire:click="confirmOtp" wire:loading.attr="disabled" class="btn btn-primary">Confimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>