<div class="page-content">
    <div class="page-info">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">Information d'un utilisateur</li>
            </ol>
        </nav>
    </div>
    <div class="main-wrapper">
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Information d'utilisateur</h5>
                        <div>Les informations de l'utilisateur sont ici.</div>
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
    </div>
</div>