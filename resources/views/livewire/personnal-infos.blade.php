<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Changer mot de passe</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="card col-12">
                    <div class="card-body">
                        <h5 class="card-title">Rôle</h5>
                        <div >
                            {{auth()->user()->getRoleNames()->first();}}
                        </div>
                    </div>
                </div>
                <div class="card col-12">
                    <div class="card-body">
                        <h5 class="card-title">Conseils</h5>
                        <ul class="mb-0">
                            <li class="mb-2">Téléphone au format +229 01 XX XX XX XX.</li>
                            <li class="mb-0">Mettez une ville précise pour faciliter les opérations.</li>
                          </ul>
                    </div>
                </div>
            </div>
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
                        <div>Entrez les informations à modifier ici.</div>
                        <hr>
                        <form wire:submit="save">
                            <div class="form-row">
                                <div class="form-group col-12 col-md-6">
                                    <label for="user_info.name">Nom</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user_info.name" class="form-control @error('user_info.name') is-invalid @enderror" id="user_info.name" placeholder="Entrez votre nom" required>
                                    @error('user_info.name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-md-6">
                                    <label for="user_photo">Photo</label>
                                    <input type="file" wire:model="user_photo" class="form-control" id="user_photo{{$iteration}}">
                                    @error('user_photo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12 col-md-6">
                                    <label for="user_info.email">Email</label><span style="color:red;">*</span>
                                    <input type="email" wire:model="user_info.email" class="form-control @error('user_info.email') is-invalid @enderror" id="user_info.email" placeholder="Entrez votre email" required>
                                    @error('user_info.email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-md-6">
                                    <label for="user_info.phone">Téléphone</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user_info.phone" class="form-control @error('user_info.phone') is-invalid @enderror" id="user_info.phone" placeholder="Entrez votre téléphone" required>
                                    @error('user_info.phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12 col-md-6">
                                    <label for="user_info.city">Ville</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user_info.city" class="form-control @error('user_info.city') is-invalid @enderror" id="user_info.city" placeholder="Entrez votre ville" required>
                                    @error('user_info.city')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-md-6">
                                    <label for="user_info.district">Quartier</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user_info.district" class="form-control @error('user_info.district') is-invalid @enderror" id="user_info.district" placeholder="Entrez votre quartier" required>
                                    @error('user_info.district')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="user_info.address">Address complète</label><span style="color:red;">*</span>
                                    <input type="text" wire:model="user_info.address" class="form-control @error('user_info.address') is-invalid @enderror" id="user_info.address" placeholder="Nouveau mot de passe" required>
                                    @error('user_info.address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <a href="javascript:history.back()" class="btn btn-danger"><i class="fas fa-arrow-left mr-1"></i> Retour</a>
                                <button type="submit" class="btn btn-primary ml-2"><i class="fas fa-save mr-1"></i> Modifier</button> 
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>