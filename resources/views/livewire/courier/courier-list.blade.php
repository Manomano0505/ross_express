<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Users</li>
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
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Filtre</h5>
                        <form >
                            <div class="form-group">
                                <label class="form-label">Statut</label>
                                <select class="form-control" wire:model.change.live="categorie">
                                    <option value="">Tous</option>
                                    <option value="true">Actif</option>
                                    <option value="false">Suspendu</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Disponibilité</label>
                                <select class="form-control" wire:model.change.live="is_available">
                                    <option>Tous</option>
                                    <option value="true">Disponible</option>
                                    <option value="false">En course</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card p-3 mt-3">
                    <div class="card-body"> 
                        <h2 class="card-title">Indicateurs</h2>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-muted">Total coursiers</div>
                            <div class="fw-semibold">{{$total_users}}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-muted">Coursiers actifs</div>
                            <div class="fw-semibold">{{$active_users}}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <div class="text-muted">Disponibles</div>
                            <div class="fw-semibold">{{$available_users}}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <div class="text-muted">En course</div>
                            <div class="fw-semibold">{{$inavailable_users}}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <div class="text-muted">Coursiers inactif</div>
                            <div class="fw-semibold">{{$inactive_users}}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-9">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Liste des livreurs</h5>
                            <form class="d-flex">
                                <div class="form-group">
                                    <input type="search" name="search"  wire:model.live.debounce.500ms="search" id="nav-search" placeholder="Rechercher..." class="form-control form-control-sm" style="border-radius:25px;">
                                    
                                </div>
                                <div class="spinner-border text-warning ml-2 mt-3" wire:loading wire:target="search,categorie,is_available" style="width:20px;height: 20px;" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Nom complet</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Numéro</th>
                                        <th scope="col">Statut</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $user)
                                        <tr wire:key="{{$user->id}}">
                                            <td>{{$user->name}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->phone}}</td>
                                            <td>
                                                @if ($user->is_active==true)
                                                    <span class="badge badge-success">actif</span>
                                                @else
                                                    <span class="badge badge-danger">inactif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="{{ route('administration.couriers.courierShow',$user->id) }}" type="button" wire:click="" wire:loading.attr="disabled" title="Voir info" class="btn btn-info btn-sm"><i class="fas fa-eye mr-1"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty 
                                        <tr>
                                            <td colspan="5">
                                                <div class="alert alert-info" role="alert">
                                                    <strong>Oups !!!</strong><br> Aucun enrégistrement n'a été trouvé.
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-2">
                            {{ $users->links(data: ['scrollTo' => false]) }}
                        </div>       
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

