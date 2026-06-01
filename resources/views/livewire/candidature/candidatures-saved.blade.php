@assets
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endassets
<div class="page-content">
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
                                <option value="pending">En attente </option>
                                <option value="approved">Validé</option>
                                <option value="rejected">Rejeté</option>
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
                            <h5 class="card-title">Liste des candidatures sauvegardées</h5>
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
                                        <th scope="col">#</th>
                                        <th scope="col">Nom</th>
                                        <th scope="col">Prénom</th>
                                        <th scope="col">Téléphone</th>
                                        <th scope="col">Ville</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($candidatures as $candidature)
                                        <tr wire:key="{{$candidature->id}}">
                                            <td>{{$candidature->id}}</td>
                                            <td>{{$candidature->lastname}}</td>
                                            <td>{{$candidature->firstname}}</td>
                                            <td>{{$candidature->phone}}</td>
                                            <td>{{$candidature->city}}</td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="{{ route('administration.candidatures.candidatureValidation',$candidature->id) }}" wire:loading.attr="disabled" wire:target.except="resetField" title="Validation" class="btn btn-info btn-sm mr-2"><i class="fas fa-eye mr-1"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty 
                                        <tr>
                                            <td colspan="6">
                                                <div class="alert alert-info" role="alert">
                                                    <strong>Oups !!!</strong><br> Aucun enrégistrement n'a été trouvé.
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-2">
                                {{ $candidatures->links(data: ['scrollTo' => false]) }}
                            </div>    
                        </div>   
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

