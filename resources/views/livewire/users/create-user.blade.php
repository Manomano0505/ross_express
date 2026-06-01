<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ajouter utilisateur</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12 col-md-10 offset-md-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong >Félicitation !</strong> {{session('success')}} .
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Formulaire d'enrégistrement</h5>
                        <div>Entrez les informations d'enrégistrement ici.</div>
                        <hr>
                        <form wire:submit="save">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">Nom complet</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user.name" class="form-control @error('user.name') is-invalid @enderror" id="name" placeholder="Nom et prénom" required>
                                    @error('user.name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="email">Email</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control @error('user.email') is-invalid @enderror" id="email" placeholder="Email" wire:model="user.email" required>
                                    @error('user.email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="photo">CNI</label><span style="color:red;">*</span>
                                    <input type="file" capture="camera" wire:model="photo" class="form-control @error('photo') is-invalid @enderror" id="{{$iteration}}" required>
                                    @error('photo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone">Téléphone</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control @error('user.phone') is-invalid @enderror" id="phone" placeholder="+229 01 XX XX XX XX" wire:model="user.phone" required>
                                    @error('user.phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="role">Role</label><span style="color:red;">*</span>
                                    <select id="role" wire:model="user.role" class="form-control custom-select @error('user.role') is-invalid @enderror" required>
                                        <option selected>Sélectionnez un role</option>
                                        @foreach ($roles as $role)
                                           <option value="{{$role->name}}">{{$role->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('user.role')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="city">Ville</label>
                                    <input type="text" wire:model="user.city" class="form-control @error('user.city') is-invalid @enderror" id="city" placeholder="Ville" required>
                                    @error('user.city')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                            </div>
                            
                            <div class="form-row">
                               
                                <div class="form-group col-md-6">
                                    <label for="district">Quartier</label>
                                    <input type="text" wire:model="user.district" class="form-control @error('user.district') is-invalid @enderror" id="district" placeholder="Quartier" required>
                                    @error('user.district')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                               
                                <div class="form-group col-md-6">
                                    <label for="address">Adresse complète</label>
                                    <input type="text" wire:model="user.address" class="form-control @error('user.address') is-invalid @enderror" id="address" placeholder="Adresse complète" required>
                                    @error('user.address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                            </div>

                            <div class="d-flex justify-content-end">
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