@assets
    <link href="{{ asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">   
@endassets
<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Modifier un utilisateur</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12 col-md-8">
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
                        <h5 class="card-title">Formulaire de modification</h5>
                        <div>Entrez les informations de modification ici.</div>
                        <hr>
                        <form wire:submit="UpdateUser">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">Nom</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user.name" class="form-control @error('user.name') is-invalid @enderror" id="name" placeholder="Nom" required>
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
                                    <label for="photo">Cni</label>
                                    <input type="file" wire:model="photo" class="form-control @error('photo') is-invalid @enderror" id="photo{{$iteration}}">
                                    @error('photo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="phone">Téléphone</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control @error('user.phone') is-invalid @enderror" id="phone" placeholder="Téléphone" wire:model="user.phone" required>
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
                                    <select id="role-select" wire:model="role" class="form-control custom-select @error('user.role') is-invalid @enderror" required>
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
                            <div class="form-row">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input @error('is_active') is-invalid @enderror" wire:model="user.is_active" id="customSwitch1">
                                        <label class="custom-control-label" for="customSwitch1">Active</label>
                                    </div>
                                </div>
                                @error('user.is_active')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="javascript:history.back()" class="btn btn-danger"><i class="fas fa-arrow-left mr-1"></i> Retour</a>
                                <button type="submit" class="btn btn-primary ml-2" wire:loading.attr="disabled"><i class="fas fa-save mr-1"></i> Modifier</button> 
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
               @if (session('resetSuccess'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong >Félicitation !</strong> {{session('resetSuccess')}} .
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Réinitialiser mot de passe</h5>
                        <div>Entrez nouveau mot de passe ici.</div>
                        <hr>
                        <form wire:submit="resetPassword">
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="password">Mot de passe</label><span style="color:red;">*</span>
                                    <input type="password" wire:model="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Mot de passe" required>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="password_confirmation">Confirmation</label><span style="color:red;">*</span>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" placeholder="password_confirmation" wire:model="password_confirmation" required>
                                    @error('password_confirmation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i> Réinitialiser mot de passe</button> 
                            </div>
                            
                        </form>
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
                        <a href="{{Storage::url($user->photo)}}" target="_blank" class="btn btn-primary btn-block">Voir document</a>
                    </div>
                </div>
           </div> 
        </div>
    </div>
</div>