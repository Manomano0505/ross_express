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
                            <h1 class="h4 mb-1" style="font-weight:900;">Détail livraison</h1>
                            <div class="text-muted">
                                Référence <span class="font-weight-bold">{{$delivery->reference}}</span> — timeline / Progression.
                            </div>
                        </div>

                        @if ($delivery->status == "AWAITING_PAYMENT" || $delivery->status == "PENDING")
                            <div class="d-flex flex-wrap">
                                <button wire:click="confirmationStopDelivery" wire:loading.attr="disabled" class="btn btn-danger mb-2" 
                                        type="button" style="border-radius: 20px;">
                                    <i class="fas fa-ban mr-2" ></i>Suspendre livraison
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-4">

                <!-- Carte Résumé -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h6 mb-3">Résumé</h2>

                        <div class="d-flex justify-content-between">
                            <div class="text-muted">Statut:</div>
                            <div>
                                @if ($delivery->status == "PENDING")
                                   <span class="badge badge-warning">{{$delivery->status}}</span>
                                @endif
                                @if ($delivery->status == "ASSIGNED" || $delivery->status == "AWAITING_PAYMENT")
                                   <span class="badge badge-info">{{$delivery->status}}</span>
                                @endif
                                @if ($delivery->status == "DELIVERED")
                                   <span class="badge badge-success">{{$delivery->status}}</span>
                                @endif
                                @if ($delivery->status == "FAILED" || $delivery->status == "CANCELLED")
                                   <span class="badge badge-danger">{{$delivery->status}}</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted">Prix:</div>
                            <div class="font-weight-bold">15000 Fcfa</div>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted">Créée le:</div>
                            <div class="text-muted">{{$delivery->created_at->format('d-m-Y')}} {{$delivery->created_at->format('H:i')}}</div>
                        </div>

                        <hr>

                        <div class="small text-muted">Trajet</div>
                        <div class="font-weight-bold">{{$delivery->pickup_address}} → {{$delivery->dropoff_address}}</div>
                        <div class="text-muted">Distance</div>
                    </div>
                </div>

                @if ($delivery->courier_id != null)
                    <!-- Livreur -->
                    <div class="card shadow-sm mt-3">
                        <div class="card-body">
                            <h2 class="h6 mb-3">Livreur</h2>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Email:</span>
                                <span class="font-weight-bold">{{$delivery->courier->email}}</span>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span class="text-muted">Téléphone:</span>
                                <span class="font-weight-bold">{{$delivery->courier->phone}}</span>
                            </div>

                            <div class="mt-3">
                                <a type="button" href="#" class="btn btn-info btn-sm btn-block"> Voir le livreur</a>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
            <div class="col-12 col-lg-8">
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
                            @forelse($this->clientStepperDatas as $step)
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

                <!-- Carte -->
                <div class="card shadow-sm mt-3">
                    <div class="card-body">
                        <h2 class="h6 mb-3">Carte</h2>

                        <div class="rx-map-placeholder text-center py-5 border rounded bg-light">
                            <div>
                                <i class="bi bi-map" style="font-size: 24px;"></i>
                                <div class="mt-2 text-muted">
                                    Intégration carte à prévoir.
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap mt-3">
                            <button class="btn btn-rx-outline mr-2 mb-2"  style="border: 1px solid rgba(6,78,182,.25);">
                                <i class="fas fa-share mr-2"></i>Partager le lien
                            </button>

                            <button class="btn btn-rx-outline mb-2" style="border: 1px solid rgba(6,78,182,.25);">
                                <i class="fas fa-phone mr-2"></i>Contacter support
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>      
    </div>
</div>
