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
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Conseils sécurité</h5>
                        <ul class="mb-0">
                            <li class="mb-2">8 caractères minimum (idéalement 12+).</li>
                            <li class="mb-2">Ajoutez chiffres + symboles.</li>
                            <li class="mb-0">Ne réutilisez pas vos anciens mots de passe.</li>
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
                                <div class="form-group col-12">
                                    <label for="current_password">Ancien mot de passe</label><span style="color:red;">*</span>
                                    <input type="password" wire:model="current_password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" placeholder="Nouveau mot de passe" required>
                                    @error('current_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="new_password">Nouveau mot de passe</label><span style="color:red;">*</span>
                                    <input type="password" min="8" wire:model="new_password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" placeholder="Nouveau mot de passe" required>
                                    @error('new_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="new_password_confirmation">Nouveau mot de passe</label><span style="color:red;">*</span>
                                    <input type="password" wire:model="new_password_confirmation" class="form-control @error('new_password_confirmation') is-invalid @enderror" id="password_confirmation" placeholder="Confirmation mot de passe" required>
                                    @error('new_password_confirmation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="javascript:history.back()" class="btn btn-danger"><i class="fas fa-arrow-left mr-1"></i> Retour</a>
                                <button type="submit" class="btn btn-primary ml-2"><i class="fas fa-save mr-1"></i> Modifier mot de passe</button> 
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>