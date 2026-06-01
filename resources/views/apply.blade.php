@extends('layouts.app',['title'=>'Devenir livreur'])

@section('content')
	
	<!-- Page Header -->
    <section class="page-header bg-gradient-secondary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-3">Devenez livreur ROSS EXPRESS</h1>
                    <p class="lead">Rejoignez notre équipe et profitez d'une liberté totale avec des revenus attractifs</p>
                    <div class="mt-4">
                        <span class="badge bg-light text-dark fs-6 me-2 mb-2"><i class="bi bi-clock me-1"></i>Horaires flexibles</span>
                        <span class="badge bg-light text-dark fs-6 me-2 mb-2"><i class="bi bi-cash-stack me-1"></i>Revenus attractifs</span>
                        <span class="badge bg-light text-dark fs-6 mb-2"><i class="bi bi-shield-check me-1"></i>Assurance incluse</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Join Section -->
    <section class="why-join py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-primary mb-2">Nos avantages</span>
                <h2 class="fw-bold">Pourquoi rejoindre notre flotte ?</h2>
                <p class="text-muted">Des conditions de travail pensées pour votre réussite</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body text-center">
                            <div class="icon-box-large bg-rx-primary-light mb-3 mt-4">
                                <i class="bi bi-calendar-check display-4 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Flexibilité totale</h5>
                            <p class="text-muted">Vous décidez de vos horaires, de vos jours de travail et de vos zones d'intervention. Travaillez quand vous voulez, où vous voulez.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body text-center">
                            <div class="icon-box-large bg-rx-secondary-light mb-3 mt-4">
                                <i class="bi bi-wallet2 display-4 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Revenus attractifs</h5>
                            <p class="text-muted">Gagnez jusqu'à 150 000/mois en temps partiel ou jusqu'à 300 000 cfa/mois en temps plein. Plus vous livrez, plus vous gagnez !</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body text-center">
                            <div class="icon-box-large bg-rx-primary-light mb-3 mt-4">
                                <i class="bi bi-piggy-bank display-4 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Paiement rapide</h5>
                            <p class="text-muted">Virement automatique mensuel sur votre compte Mobile Money. Pas d'attente, votre argent est disponible rapidement.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body text-center">
                            <div class="icon-box-large bg-rx-secondary-light mb-3 mt-4">
                                <i class="bi bi-shield-fill-check display-4 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Assurance complète</h5>
                            <p class="text-muted">Vous et les colis que vous transportez êtes couverts par notre assurance professionnelle. Travaillez l'esprit tranquille.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body text-center">
                            <div class="icon-box-large bg-rx-primary-light mb-3 mt-4">
                                <i class="bi bi-trophy display-4 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Bonus performance</h5>
                            <p class="text-muted">Bénéficiez de primes mensuelles en fonction de votre taux de satisfaction client et de votre nombre de livraisons.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body text-center">
                            <div class="icon-box-large bg-rx-secondary-light mb-3 mt-4">
                                <i class="bi bi-headset display-4 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Support dédié</h5>
                            <p class="text-muted">Notre équipe support est disponible 24/7 pour répondre à toutes vos questions et résoudre vos problèmes rapidement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements Section -->
    <section class="requirements-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-secondary mb-2">Critères requis</span>
                <h2 class="fw-bold">Ce dont vous avez besoin</h2>
                <p class="text-muted">Des conditions simples et accessibles</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-3 me-3 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Avoir 18 ans minimum</h6>
                                    <p class="text-muted mb-0">Être majeur et avoir une pièce d'identité valide</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-3 me-3 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Posséder un véhicule</h6>
                                    <p class="text-muted mb-0">Vélo, moto, voiture ou utilitaire en bon état</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-3 me-3 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Permis de conduire</h6>
                                    <p class="text-muted mb-0">Selon le véhicule (BSR, permis B, etc.)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-3 me-3 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Smartphone</h6>
                                    <p class="text-muted mb-0">Pour utiliser notre application de livraison</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-3 me-3 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Être motivé</h6>
                                    <p class="text-muted mb-0">Ponctualité, rigueur et sens du service</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-3 me-3 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Carte grise & assurance</h6>
                                    <p class="text-muted mb-0">Documents du véhicule à jour</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Application Form Section -->
    <section class="application-form py-5 bg-light">
        <livewire:apply.create />
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-primary mb-2">Témoignages</span>
                <h2 class="fw-bold">Ce que disent nos livreurs</h2>
                <p class="text-muted">Ils ont franchi le pas et ne regrettent rien</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle bg-rx-primary-light me-3">
                                    <i class="bi bi-person text-rx-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Karim M.</h6>
                                    <small class="text-muted">Livreur à vélo - Cotonou</small>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                            <p class="text-muted">"Je travaille avec ROSS EXPRESS depuis 6 mois et c'est parfait ! Je choisis mes horaires et je gagne bien ma vie. L'application est simple et le support toujours réactif."</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle bg-rx-secondary-light me-3">
                                    <i class="bi bi-person text-rx-secondary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Sophie L.</h6>
                                    <small class="text-muted">Livreuse en moto - Calavi</small>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </div>
                            <p class="text-muted">"En complément de mes études, c'est l'idéal ! Je livre le soir et le week-end. Les paiements sont rapides et les bonus motivants. Je recommande à 100% !"</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="rx-card h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle bg-rx-primary-light me-3">
                                    <i class="bi bi-person text-rx-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Thomas B.</h6>
                                    <small class="text-muted">Livreur en voiture - Godomey</small>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-half text-warning"></i>
                            </div>
                            <p class="text-muted">"Depuis que j'ai rejoint ROSS EXPRESS, j'ai enfin trouvé un équilibre. Je travaille quand je veux et je gagne correctement. L'équipe est vraiment à l'écoute."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-gradient-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Prêt à commencer l'aventure ?</h2>
                    <p class="mb-4">Remplissez le formulaire ci-dessus et notre équipe vous contactera sous 48h</p>
                    <a href="#" class="btn btn-light btn-lg" onclick="window.scrollTo({top: 600, behavior: 'smooth'}); return false;">
                        <i class="bi bi-arrow-up-circle me-2"></i>Remplir le formulaire
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection