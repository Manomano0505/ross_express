@assets
    <link href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}" rel="stylesheet">   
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
                                Référence <span class="font-weight-bold">{{$delivery->reference}}</span> — timeline, OTP, assignation.
                            </div>
                        </div>

                        <div class="d-flex flex-wrap">
                            @if ($delivery->courier_id == null)
                                <button class="btn btn-rx-primary mr-2 mb-2" 
                                        type="button" type="button" 
                                        data-toggle="modal" 
                                        data-target="#exampleModalCenter"
                                        style="border-radius: 20px;">
                                    <i class="fas fa-user-plus mr-2"></i>Assigner
                                </button>
                            @endif

                            <button class="btn btn-rx-outline mb-2" 
                                    type="button" 
                                    data-toggle="modal" 
                                    data-target="#resendCodeModal" 
                                    data-ref="RX-24025" style="border-radius: 20px;">
                                <i class="fas fa-paper-plane mr-2" ></i>Renvoyer code
                            </button>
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
                                @if ($delivery->status == "FAILED" || $delivery->status == "CANCELED")
                                   <span class="badge badge-danger">{{$delivery->status}}</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted">Client:</div>
                            <div class="font-weight-bold">{{$delivery->sender_name}}</div>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <div class="text-muted">Coursier:</div>
                            <div class="font-weight-bold">Aminata N.</div>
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
                                <a type="button" href="{{ route('administration.couriers.courierShow',$delivery->courier->id) }}" class="btn btn-info btn-sm btn-block"> Voir le livreur</a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Carte Contacts -->
                <div class="card shadow-sm mt-3">
                    <div class="card-body">
                        <h2 class="h6 mb-3">Contacts</h2>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Expéditeur:</span>
                            <span class="font-weight-bold">{{$delivery->sender_phone}}</span>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span class="text-muted">Destinataire:</span>
                            <span class="font-weight-bold">{{$delivery->recipient_phone}}</span>
                        </div>

                        <div class="small text-muted mt-3">
                            UI: en prod, permissions selon rôle.
                        </div>
                    </div>
                </div>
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
                            @foreach($this->stepperDatas as $step)
                                <li class="{{ $step['class'] }}">
                                    <div class="dot"></div>
                                    <div>
                                        <div class="title">{{ $step['title'] }}</div>
                                        <div class="meta">{{ $step['meta'] }}</div>
                                        <div class="desc">{{ $step['desc'] }}</div>
                                    </div>
                                </li>
                            @endforeach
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
                    </div>
                </div>
                <div>
                    <!-- Modal -->
                    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalCenterTitle">Assignation coursier</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <i class="material-icons">close</i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form>
                                        <div class="form-row">
                                            <div class="form-group col-12" wire:ignore>
                                                <label for="courier_id">Livreurs</label>
                                                <select id="courier-select" class="js-states form-control @error('courier_id') is-invalid @enderror" tabindex="-1" style="display: none; width: 100%" required>
                                                    <option value="">Sélectionnez un livreur</option>
                                                    @foreach ($available_couriers as $courier)
                                                        <option value="{{$courier->id}}">{{$courier->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('courier_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                    <button type="submit" wire:click="assign" wire:loading.attr="disabled" class="btn btn-primary">Assigner</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>      
    </div>
</div>
@section('select2Script')
    
    <script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/pages/select2.js') }}"></script>

    <script>
        document.addEventListener('livewire:init', function () {
            // INITIALISATION DE SELECT2 LORS DU CHARGEMENT DE LA PAGE
            $('.select2').select2();

            // Listen for change event and update Livewire component
            $('#courier-select').on('change', function () {
                var selectedValue = $(this).val();
                // Trigger Livewire update
                @this.set('courier_id', selectedValue,live=false);
            });  
        });
    </script>
@endsection

