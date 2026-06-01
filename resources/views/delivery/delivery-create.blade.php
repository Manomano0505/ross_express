@extends('layouts.app',['title'=>'Demander Livraison']);

@section('content')
    <!-- Page Header -->
    <section class="page-header bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-3">Demander une livraison</h1>
                    <p class="lead">Remplissez le formulaire ci-dessous et recevez un livreur rapidement</p>
                    <div class="mt-4">
                        <span class="badge bg-light text-dark fs-6 me-2 mb-2"><i class="bi bi-lightning-charge me-1"></i>Livraison rapide</span>
                        <span class="badge bg-light text-dark fs-6 me-2 mb-2"><i class="bi bi-shield-check me-1"></i>Colis sécurisé</span>
                        <span class="badge bg-light text-dark fs-6 mb-2"><i class="bi bi-geo-alt me-1"></i>Suivi en temps réel</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Main Content -->
    <section class="delivery-form-section py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Left Column - Info -->
                <div class="col-lg-4">
                    <div class="rx-card sticky-top" style="top: 100px;">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4 text-rx-primary">
                                <i class="bi bi-info-circle me-2"></i>Informations utiles
                            </h4>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-clock text-rx-secondary me-2"></i>Délais de livraison
                                </h6>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-1">• Express : 30 min - 2h</li>
                                    <li class="mb-1">• Standard : 2h - 4h</li>
                                    <li class="mb-1">• Longue distance : 24h</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-cash-coin text-rx-secondary me-2"></i>Modes de paiement
                                </h6>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-1">• Carte bancaire</li>
                                    <li class="mb-1">• Paiement mobile (Apple Pay, Google Pay)</li>
                                    <li class="mb-1">• Espèces à la livraison</li>
                                    <li class="mb-1">• Virement bancaire</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-box text-rx-secondary me-2"></i>Types de colis acceptés
                                </h6>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-1">• Documents</li>
                                    <li class="mb-1">• Nourriture</li>
                                    <li class="mb-1">• Colis fragiles</li>
                                    <li class="mb-1">• Petits meubles</li>
                                    <li class="mb-1">• Tout autre colis légal</li>
                                </ul>
                            </div>

                            <div class="alert alert-warning mb-4">
                                <small>
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    <strong>Attention :</strong> Les objets dangereux, illégaux ou de valeur excessive ne sont pas acceptés.
                                </small>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-headset text-rx-secondary me-2"></i>Besoin d'aide ?
                                </h6>
                                <p class="small text-muted mb-2">Notre équipe est à votre écoute 24/7</p>
                                <a href="tel:+33123456789" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                    <i class="bi bi-telephone me-2"></i>+229 XX XX XX XX XX
                                </a>
                                <a href="mailto:contact@rossexpress.fr" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bi bi-envelope me-2"></i>contact@rossexpress.fr
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Form -->
                <div class="col-lg-8">
                    <form method="POST" action="{{ route('delivery.store') }}">
                        @csrf
                        <!-- Informations de livraison -->
                        <div class="card mb-4 rx-card rx-section">
                            <div class="card-header fw-bold">
                                <i class="bi bi-pin-map me-2"></i>Informations de livraison
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Adresse de départ</label>
                                        <div class="field-set">
                                            <input type="text" name="pickup_address"
                                                class="form-control @error('pickup_address') is-invalid @enderror"
                                                value="{{ old('pickup_address') }}"
                                                placeholder="Ex: Cotonou , Etoile rouge" required>

                                            @error('pickup_address')
                                            <small class="invalid-feedback-custom">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Adresse d'arrivée</label>
                                        <input type="text" name="dropoff_address"
                                            class="form-control @error('dropoff_address') is-invalid @enderror"
                                            value="{{ old('dropoff_address') }}"
                                            placeholder="Ex: Calavi , Clôture UAC" required>

                                        @error('dropoff_address')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Détails du colis -->
                        <div class="card mb-4 rx-card rx-section">
                            <div class="card-header fw-bold">
                                <i class="bi bi-box-seam me-2"></i>Détails du colis
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Type de colis</label>
                                        <select name="package_type"
                                            class="form-select @error('package_type') is-invalid @enderror" required>

                                            <option value="">-- Choisir --</option>
                                            <option value="documents" {{ old('package_type') == 'documents' ? 'selected' : '' }}>Documents</option>
                                            <option value="nourriture" {{ old('package_type') == 'nourriture' ? 'selected' : '' }}>Nourriture</option>
                                            <option value="fragile" {{ old('package_type') == 'fragile' ? 'selected' : '' }}>Fragile</option>
                                            <option value="autre" {{ old('package_type') == 'autre' ? 'selected' : '' }}>Autre</option>
                                        </select>

                                        @error('package_type')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Description du colis</label>
                                        <textarea name="package_description"
                                            class="form-control @error('package_description') is-invalid @enderror"
                                            rows="2">{{ old('package_description') }}</textarea>

                                        @error('package_description')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations de l'expéditeur -->
                        <div class="card mb-4 rx-card rx-section">
                            <div class="card-header fw-bold">
                                <i class="bi bi-person me-2"></i>Informations de l'expéditeur
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Nom complet</label>
                                        <input type="text" name="sender_name"
                                            class="form-control @error('sender_name') is-invalid @enderror"
                                            value="{{ old('sender_name') }}" placeholder="Prénom NOM" required>

                                        @error('sender_name')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror

                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Email</label>
                                        <input type="email" name="sender_email"
                                            class="form-control @error('sender_email') is-invalid @enderror"
                                            value="{{ old('sender_email') }}" placeholder="email.destinataire@exemple.com" required>

                                        @error('sender_email')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Téléphone</label>
                                        <input type="text" name="sender_phone"
                                            class="form-control @error('sender_phone') is-invalid @enderror"
                                            value="{{ old('sender_phone') }}" placeholder="+229 01 XX XX XX XX" required>

                                        @error('sender_phone')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror

                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Adresse</label>
                                        <input type="text" name="sender_address" class="form-control @error('sender_address') is-invalid @enderror" placeholder="Votre adresse complète" value="{{ old('sender_address') }}">
                                        @error('sender_address')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du destinataire -->
                        <div class="card mb-4 rx-card rx-section">
                            <div class="card-header fw-bold">
                                <i class="bi bi-person-check me-2"></i>Informations du destinataire
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Nom complet</label>
                                        <input type="text" name="recipient_name" class="form-control @error('recipient_name') is-invalid @enderror" placeholder="Prénom NOM" value="{{ old('recipient_name') }}" required>

                                        @error('recipient_name')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Email</label>
                                        <input type="email" name="recipient_email" class="form-control @error('recipient_email') is-invalid @enderror" value="{{ old('recipient_email') }}" placeholder="email.destinataire@exemple.com" required >

                                        @error('recipient_email')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Téléphone</label>
                                        <input type="text" value="{{ old('recipient_phone') }}" name="recipient_phone" class="form-control @error('recipient_phone') is-invalid @enderror" placeholder="+229 01 XX XX XX XX XX" required>

                                        @error('recipient_phone')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Adresse</label>
                                        <input type="text" name="recipient_address" class="form-control @error('recipient_address') is-invalid @enderror" value="{{ old('recipient_address') }}" placeholder="Adresse complète du destinataire">

                                        @error('recipient_address')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Paiement & accès -->
                        <div class="card mb-4 rx-card rx-section">
                            <div class="card-header fw-bold">
                                <i class="bi bi-credit-card me-2"></i>Paiement & accès
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label rx-required">Qui paie la livraison ?</label>
                                        <select name="payer"
                                            class="form-select @error('payer') is-invalid @enderror" required>

                                            <option value="">-- Choisir --</option>
                                            <option value="SENDER" {{ old('payer') == 'SENDER' ? 'selected' : '' }}>Expéditeur</option>
                                            <option value="RECIPIENT" {{ old('payer') == 'RECIPIENT' ? 'selected' : '' }}>Destinataire</option>
                                        </select>

                                        @error('payer')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror

                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Motif de la livraison</label>
                                        <input type="text" name="reason" class="form-control @error('reason') is-invalid @enderror" placeholder="Urgence, cadeau, express..." value="{{ old('reason') }}">

                                        @error('reason')
                                        <small class="invalid-feedback-custom">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-12">
                                        <label class="form-label d-block rx-required">Mode d'accès</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('access_mode') is-invalid @enderror" required type="radio" name="access_mode" value="GUEST" id="guest" {{ old('access_mode') == 'GUEST' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="guest">Invité</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('access_mode') is-invalid @enderror" type="radio" name="access_mode" value="AUTO_ACCOUNT" id="autoAccount" {{ old('access_mode') == 'AUTO_ACCOUNT' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="autoAccount">Création automatique de compte</label>
                                        </div>
                                        @error('access_mode')
                                            <small class="invalid-feedback-custom d-block">{{ $message }}</small>
                                        @enderror
                                        <small class="d-block text-muted mt-2">
                                            <i class="bi bi-info-circle me-1"></i>
                                            En choisissant "Création automatique de compte", nous créerons un compte pour vous faciliter vos futures commandes
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Récapitulatif estimatif -->
                        <div class="card mb-4 rx-card bg-light">
                            <div class="card-body">
                                <h5 class="fw-bold mb-3">
                                    <i class="bi bi-calculator me-2 text-rx-primary"></i>Estimation du tarif
                                </h5>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Distance estimée :</span>
                                    <span class="fw-bold">À calculer après soumission</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Mode de livraison :</span>
                                    <span class="fw-bold">Optimisé automatiquement</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Tarif estimé :</span>
                                    <span class="fs-5 fw-bold text-rx-primary">Calculé après validation</span>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Le tarif final vous sera communiqué avant confirmation de la commande
                                </small>
                            </div>
                        </div>

                        <!-- Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('accept_terms') is-invalid @enderror" type="checkbox" name="accept_terms" id="acceptTerms" required   >
                                <label class="form-check-label rx-required" for="acceptTerms">
                                    J'accepte les <a href="#" class="text-rx-primary">conditions générales de livraison</a> et la <a href="#" class="text-rx-primary">politique de confidentialité</a>
                                </label>
                            </div>
                            @error('accept_terms')
                                <small class="invalid-feedback-custom d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-rx-primary btn-lg px-5">
                                <i class="bi bi-send me-2"></i>Soumettre la demande
                            </button>
                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Prochaines étapes :</strong> Après validation de votre demande, vous recevrez une confirmation par email avec le détail du tarif, le numéro de suivi et les coordonnées de votre livreur.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold">Pourquoi choisir ROSS EXPRESS ?</h3>
                <p class="text-muted">Des garanties pour votre tranquillité d'esprit</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="text-center">
                        <i class="bi bi-lightning-charge-fill display-4 text-rx-primary mb-3"></i>
                        <h6 class="fw-bold">Livraison ultra rapide</h6>
                        <p class="text-muted small">Dès 30 minutes pour les livraisons express</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="text-center">
                        <i class="bi bi-shield-check display-4 text-rx-secondary mb-3"></i>
                        <h6 class="fw-bold">Colis sécurisé</h6>
                        <p class="text-muted small">Assurance incluse jusqu'à 100€</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="text-center">
                        <i class="bi bi-geo-alt-fill display-4 text-rx-primary mb-3"></i>
                        <h6 class="fw-bold">Suivi GPS en temps réel</h6>
                        <p class="text-muted small">Suivez votre colis à chaque instant</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="text-center">
                        <i class="bi bi-headset display-4 text-rx-secondary mb-3"></i>
                        <h6 class="fw-bold">Support 24/7</h6>
                        <p class="text-muted small">Une équipe toujours disponible pour vous</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-gradient-secondary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Besoin d'une livraison régulière ?</h2>
                    <p class="mb-4">Contactez-nous pour un tarif entreprise personnalisé</p>
                    <a href="mailto:contact@rossexpress.fr" class="btn btn-light btn-lg">
                        <i class="bi bi-envelope me-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
    
@endsection