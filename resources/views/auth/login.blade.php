@extends('layouts.app',['title'=>'Connexion']);

@section('content')
    <!-- Login Section -->
    <section class="login-section py-5">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-70">
                <div class="col-lg-5 col-md-7">
                    <div class="rx-card">
                        <div class="card-body p-4 p-lg-5">
                            <!-- Header -->
                            <div class="text-center mb-4">
                                <div class="login-icon bg-rx-primary-light mb-3">
                                    <i class="bi bi-person-circle display-3 text-rx-primary"></i>
                                </div>
                                <h2 class="fw-bold mb-2">Connexion</h2>
                                <p class="text-muted">Accédez à votre espace ROSS EXPRESS</p>
                            </div>

                            <!-- Toggle Email / Téléphone -->
                            <ul class="nav nav-pills nav-fill mb-3" id="loginTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ old('login_type', 'email') === 'email' ? 'active' : '' }}" id="email-tab" data-bs-toggle="pill" data-bs-target="#email-pane" type="button" role="tab" aria-controls="email-pane" aria-selected="true">
                                        <i class="bi bi-envelope me-1"></i>Email
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ old('login_type') === 'phone' ? 'active' : '' }}" id="phone-tab" data-bs-toggle="pill" data-bs-target="#phone-pane" type="button" role="tab" aria-controls="phone-pane" aria-selected="false">
                                        <i class="bi bi-telephone me-1"></i>Téléphone
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="loginTabsContent">
                                <!-- Formulaire Email -->
                                <div class="tab-pane fade {{ old('login_type', 'email') === 'email' ? 'show active' : '' }}" id="email-pane" role="tabpanel" aria-labelledby="email-tab" tabindex="0">
                                    <form method="POST" action="{{ route('login') }}" autocomplete="on">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label rx-required" for="email">Adresse email</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="bi bi-envelope text-rx-primary"></i></span>
                                                <input type="hidden" name="login_type" value="email">
                                                <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="votre.email@exemple.com" required>
                                            </div>

                                            @error('email')
                                                <div class="form-text text-danger">{{$message}}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label rx-required" for="password_email">Mot de passe</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="bi bi-lock text-rx-primary"></i></span>
                                                <input type="password" name="password" id="password_email" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                            </div>
                                            @error('password')
                                                <div class="form-text text-danger">{{$message}}</div>
                                            @enderror
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remember" id="rememberEmail">
                                                <label class="form-check-label" for="rememberEmail">Se souvenir de moi</label>
                                            </div>
                                            <a href="#" class="text-rx-primary text-decoration-none"><small>Mot de passe oublié ?</small></a>
                                        </div>

                                        <button type="submit" class="btn btn-rx-primary w-100 btn-lg mb-3">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                        </button>

                                        <div class="text-center">
                                            <p class="text-muted mb-0">
                                                Pas encore de compte ?
                                                <a href="register.html" class="text-rx-secondary fw-bold text-decoration-none">Créer un compte</a>
                                            </p>
                                        </div>
                                    </form>
                                </div>

                                <!-- Formulaire Téléphone -->
                                <div class="tab-pane fade {{ old('login_type') === 'phone' ? 'show active' : '' }}" id="phone-pane" role="tabpanel" aria-labelledby="phone-tab" tabindex="0">
                                    <form method="POST" action="{{ route('login') }}" autocomplete="on">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label rx-required" for="phone">Numéro de téléphone</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="bi bi-telephone text-rx-primary"></i></span>
                                                <input type="hidden" name="login_type" value="phone">
                                                <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="01 90 00 00 00" required>
                                            </div>
                                            @error('phone')
                                                <div class="form-text text-danger">{{$message}}</div>
                                            @enderror
                                            <div class="form-text">Format conseillé : 01 XX XX XX XX.</div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label rx-required" for="password_phone">Mot de passe</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="bi bi-lock text-rx-primary"></i></span>
                                                <input type="password" name="password" id="password_phone" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="••••••••" required>
                                            </div>

                                            @error('password')
                                                <div class="form-text text-danger">{{$message}}</div>
                                            @enderror
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remember" id="rememberPhone">
                                                <label class="form-check-label" for="rememberPhone">Se souvenir de moi</label>
                                            </div>
                                            <a href="#" class="text-rx-primary text-decoration-none"><small>Mot de passe oublié ?</small></a>
                                        </div>

                                        <button type="submit" class="btn btn-rx-primary w-100 btn-lg mb-3">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                        </button>

                                        <div class="text-center">
                                            <p class="text-muted mb-0">
                                                Pas encore de compte ?
                                                <a href="#" class="text-rx-secondary fw-bold text-decoration-none">Créer un compte</a>
                                            </p>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="text-center mt-4">
                        <p class="text-muted mb-2">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Connexion sécurisée
                        </p>
                    </div>
                </div>

                <!-- Info Column (visible on larger screens) -->
                <div class="col-lg-5 d-none d-lg-block ps-5">
                    <div class="login-info">
                        <h3 class="fw-bold mb-4">Pourquoi créer un compte ?</h3>
                        <div class="mb-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="icon-box bg-rx-primary-light">
                                        <i class="bi bi-box-seam text-rx-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Suivi de vos envois</h6>
                                    <p class="text-muted mb-0">Accédez à l'historique complet de toutes vos livraisons</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="icon-box bg-rx-secondary-light">
                                        <i class="bi bi-clock-history text-rx-secondary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Commande rapide</h6>
                                    <p class="text-muted mb-0">Enregistrez vos adresses favorites pour commander plus vite</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="icon-box bg-rx-primary-light">
                                        <i class="bi bi-percent text-rx-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Offres exclusives</h6>
                                    <p class="text-muted mb-0">Profitez de promotions réservées aux membres</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0">
                                    <div class="icon-box bg-rx-secondary-light">
                                        <i class="bi bi-headset text-rx-secondary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Support prioritaire</h6>
                                    <p class="text-muted mb-0">Assistance dédiée pour tous vos besoins</p>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Vous êtes livreur ?</strong> Utilisez vos identifiants de livreur pour accéder à votre espace dédié.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section py-5 bg-light">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <i class="bi bi-lightning-charge-fill display-4 text-rx-primary mb-3"></i>
                    <h5 class="fw-bold">Connexion rapide</h5>
                    <p class="text-muted">Accédez à votre compte en quelques secondes</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-shield-lock-fill display-4 text-rx-secondary mb-3"></i>
                    <h5 class="fw-bold">Données sécurisées</h5>
                    <p class="text-muted">Vos informations sont cryptées et protégées</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-phone-fill display-4 text-rx-primary mb-3"></i>
                    <h5 class="fw-bold">Multi-plateforme</h5>
                    <p class="text-muted">Accessible sur web, mobile et tablette</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-gradient-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Nouveau sur ROSS EXPRESS ?</h2>
                    <p class="mb-4">Créez votre compte gratuitement en moins de 2 minutes</p>
                    <a href="register.html" class="btn btn-light btn-lg">
                        <i class="bi bi-person-plus me-2"></i>Créer un compte
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
