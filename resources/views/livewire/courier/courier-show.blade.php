<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Information d'un livreur</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Information du livreur</h5>
                        <div>Les informations du livreur sont ici.</div>
                        <hr>
                        <form>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">Nom complet</label>
                                    <input type="text" value="{{$user->name}}" class="form-control " placeholder="Nom">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" id="email" placeholder="Email" value="{{$user->email}}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="phone">Téléphone</label>
                                    <input type="text" class="form-control" id="phone" placeholder="Téléphone" value="{{$user->phone}}" >
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="role">Rôle</label>
                                    <input type="text" class="form-control" id="role" placeholder="Rôle" value="{{$user->roles->first()->name}}" >
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="city">Ville</label>
                                    <input type="text" class="form-control" id="city" placeholder="Ville" value="{{$user->city}}" >
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="district">Rôle</label>
                                    <input type="text" class="form-control" id="district" placeholder="Quartier" value="{{$user->district}}" >
                                </div>
                            </div>
                            <div class="form-row">
                                
                                <div class="form-group col-12">
                                    <label for="address">Adresse</label>
                                    <input type="text" class="form-control" id="address" placeholder="Quartier" value="{{$user->address}}" >
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <a href="javascript:history.back()" class="btn btn-danger"><i class="fas fa-arrow-left"></i> Retour</a>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Validation</h5>
                        <div>Effèctuez une action sur ce livreur.</div>
                        <hr>
                        @if ($user->is_active)
                            <div class="d-flex justify-content-end">
                                <button type="button" wire:click="actionToggle" wire:loading.attr="disabled" class="btn btn-danger btn-block btn-sm "><i class="fas fa-lock mr-1"></i>Bloquer</button> 
                            </div>
                        @else
                            <div class="d-flex justify-content-end">
                                <button type="button" wire:click="actionToggle" wire:loading.attr="disabled" class="btn btn-success btn-block btn-sm "><i class="fas fa-lock-open mr-1"></i>Débloquer</button> 
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card">
                    @if ($extension=="pdf")
                        <iframe src="{{Storage::url($user->photo)}}" style="height:225px;"></iframe>
                    @else
                        <img src="{{Storage::url($user->photo)}}" class="card-img-top" alt="Image d'identité" style="height:240px;">
                    @endif
                
                    <div class="card-body">
                        <h5 class="card-title">Cliquez sur le bouton ci-dessous pour agrandir le document.</p>
                        <a href="{{Storage::url($this->user->photo)}}" target="_blank" class="btn btn-info btn-block">Voir document</a>
                    </div>
                </div>
           </div> 
        </div>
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
                                <option value="en attente">En attente</option>
                                <option value="validé">Validé </option>
                                <option value="finalisé">Finalisé </option>
                                <option value="rejeté">Rejeté</option>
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
                                            <td>{{$delivery->pickup_address}} → {{$delivery->dropoff_address}}</td>
                                            <td>
                                                <span class="badge badge-info">en attente</span>
                                            </td>
                                            <td >
                                                <div class="d-flex">
                                                    <a  href="" wire:loading.attr="disabled" wire:target.except="resetField" title="Voir info" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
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