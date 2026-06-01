<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Livraison</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body d-block d-md-flex justify-content-between align-items-center">
                        <form wire:submit="filterByPeriod">
                            <div class="form-row d-flex align-items-center">
                                <div class="form-group col-md-5">
                                    <label for="date">Date début<span class="text-danger">*</span></label>
                                    <input type="date" wire:model="startDate" required class="form-control @error('startDate') is-invalid @enderror" id="date">
                                </div>
                                <div class="form-group col-md-5">
                                    <label for="endDate">Date fin<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('endDate') is-invalid @enderror" id="endDate" placeholder="Prénom" wire:model="endDate" required>
                                </div>
                                @error('startDate')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                @error('endDate')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <div class="form-group col-md-2 d-flex align-items-end mt-0 mt-lg-3 mb-2 mb-md-0">
                                    @if (!empty($filterByPeriodTable))
                                        <button type="submit" wire:loading.attr="disabled" wire:click="resetFilterByDate" wire:target="resetFilterByDate" class="btn btn-danger btn-sm ml-2"><i class="fas fa-times"></i></button>
                                    @endif
                                    <button type="submit" wire:loading.attr="disabled" wire:target="filterByPeriod" class="btn btn-primary btn-sm ml-2"><i class="fas fa-search"></i></button> 
                                </div>
                            </div>
                        </form>
                        <div class="form-group mt-0 mt-lg-3">
                            <select class="form-control" wire:model.live.debounce.250ms="categorie">
                                <option value="">-- Veuillez sélectionnez --</option>
                                <option value="PENDING">En attente</option>
                                <option value="AWAITING_PAYMENT">Attente paiyement</option>
                                <option value="ASSIGNED">Assigné</option>
                                <option value="DELIVEDED">Livré</option>
                                <option value="CANCELED">Annulé</option>
                                <option value="FAILED">Echoué</option>
                            </select> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Liste des livraisons</h5>
                            <form class="d-flex">
                                <div class="form-group">
                                    <input type="search" name="search"  wire:model.live.debounce.500ms="search" id="nav-search" placeholder="Rechercher..." class="form-control form-control-sm" style="border-radius:25px;">
                                    
                                </div>
                                <div class="spinner-border text-warning ml-2 mt-3" wire:loading wire:target="search,categorie" style="width:20px;height: 20px;" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Référence</th>
                                        <th scope="col">Expéditeur</th>
                                        <th scope="col">Récepteur</th>
                                        <th scope="col">Livreur</th>
                                        <th scope="col">Départ → Arrivée</th>
                                        <th scope="col">Statut</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($deliveries as $delivery)
                                        <tr wire:key="{{$delivery->id}}">
                                            <td>{{$delivery->reference}}</td>
                                            <td>{{$delivery->sender_name}}</td>
                                            <td>{{$delivery->recipient_name}}</td>
                                            <td>{{!empty($delivery->courier->name)?$delivery->courier->name:'—'}}</td>
                                            <td>{{$delivery->pickup_address}} → {{$delivery->dropoff_address}}</td>
                                            <td>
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
                                            </td>
                                            <td >
                                                <div class="d-flex">
                                                    <a  href="{{ route('administration.deliveries.adminShowDelivery',$delivery->id) }}" title="Voir info" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty 
                                        <tr>
                                            <td colspan="7">
                                                <div class="alert alert-info" role="alert">
                                                    <strong>Oups !!!</strong><br> Aucun enrégistrement n'a été trouvé.
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-2">
                                {{ $deliveries->links(data: ['scrollTo' => false]) }}
                            </div>    
                        </div>   
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

