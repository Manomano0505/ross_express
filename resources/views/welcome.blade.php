@extends('layouts.app',['title'=>'Accueil'])

@section('content')

    <!-- Hero Section avec 2 carrousels -->
    <section class="hero-section py-5">
        <div class="container">
            <!-- CTA Buttons -->
            <div class="row mt-3">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold mb-3">Bienvenue chez <span class="text-rx-primary">ROSS EXPRESS</span></h1>
                    <p class="lead mb-4">La livraison de colis rapide, fiable et écologique à votre service</p>
                    <a href="{{route('delivery.new')}}" class="btn btn-rx-primary btn-lg me-3 mb-2">
                        <i class="bi bi-box-seam me-2"></i>Demander une livraison
                    </a>
                    <a href="{{route('apply')}}" class="btn btn-outline-secondary btn-lg mb-2">
                        <i class="bi bi-bicycle me-2"></i>Devenir livreur
                    </a>
                </div>
            </div>
            <div class="row g-4 align-items-center my-4 ">
                <!-- Colonne gauche : Carrousel 1 -->
                <div class="col-lg-6">
                    <div id="carouselHero1" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselHero1" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#carouselHero1" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#carouselHero1" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner rounded-3 shadow">
                            <div class="carousel-item active">
                                <img src="{{ asset('images/14.png') }}" class="d-block w-100" alt="Livreur en moto avec colis à Cotonou">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                    <h5>Livraison Express</h5>
                                    <p>Recevez vos colis en un temps record</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/15.png') }}" class="d-block w-100" alt="Suivi de livraison sur smartphone">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                    <h5>Suivi en temps réel</h5>
                                    <p>Suivez votre colis à chaque étape</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/8.jpeg') }}" class="d-block w-100" alt="Colis scannés en entrepôt logistique">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                    <h5>Service Fiable</h5>
                                    <p>Plus de 98% de satisfaction client</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero1" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselHero1" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>

                <!-- Colonne droite : Carrousel 2 -->
                <div class="col-lg-6">
                    <div id="carouselHero2" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselHero2" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#carouselHero2" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#carouselHero2" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner rounded-3 shadow">
                            <div class="carousel-item active">
                                <img src="{{ asset('images/10.jpeg') }}" class="d-block w-100" alt="Livreur à vélo en Afrique de l’Ouest">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                    <h5>Devenez livreur</h5>
                                    <p>Travaillez en toute liberté</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/11.png') }}" class="d-block w-100" alt="Remise de colis depuis un van de livraison">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                    <h5>Livraison Écologique</h5>
                                    <p>Vélo, moto électrique et plus</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/16.png') }}" class="d-block w-100" alt="Remise de colis au domicile du client">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                                    <h5>Prix Compétitifs</h5>
                                    <p>Les meilleurs tarifs du marché</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero2" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselHero2" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Counter Section -->
    <section class="counter-section py-5 bg-gradient-primary">
        <div class="container">
            <div class="row g-4 text-center text-white">
                <div class="col-md-3 col-sm-6">
                    <div class="counter-item">
                        <i class="bi bi-box-seam display-4 mb-3"></i>
                        <h2 class="fw-bold mb-0" data-counter>15,000+</h2>
                        <p class="mb-0">Livraisons / mois</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="counter-item">
                        <i class="bi bi-geo-alt display-4 mb-3"></i>
                        <h2 class="fw-bold mb-0" data-counter>50+</h2>
                        <p class="mb-0">Villes couvertes</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="counter-item">
                        <i class="bi bi-people display-4 mb-3"></i>
                        <h2 class="fw-bold mb-0" data-counter>300+</h2>
                        <p class="mb-0">Livreurs actifs</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="counter-item">
                        <i class="bi bi-star-fill display-4 mb-3"></i>
                        <h2 class="fw-bold mb-0" data-counter>98%</h2>
                        <p class="mb-0">Satisfaction client</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tracking Section -->
    <section class="tracking-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rx-card text-center p-5">
                        <i class="bi bi-pin-map-fill display-3 text-rx-primary mb-3"></i>
                        <h2 class="fw-bold mb-3">Suivez votre colis</h2>
                        <p class="text-muted mb-4">Entrez votre numéro de suivi pour connaître la position exacte de votre colis en temps réel</p>
                        <div class="row g-2">
                            <div class="col-md-8">
                                <input type="text" class="form-control form-control-lg" placeholder="Entrez votre numéro de suivi (ex: RX123456789)">
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-rx-primary btn-lg w-100">
                                    <i class="bi bi-search me-2"></i>Suivre
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-primary mb-2">Nos Services</span>
                <h2 class="fw-bold">Choisissez votre mode de livraison</h2>
                <p class="text-muted">Des solutions adaptées à tous vos besoins</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon bg-rx-primary-light mb-3 mt-3">
                                <i class="bi bi-bicycle display-4 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Livraison à vélo</h5>
                            <p class="text-muted">Rapide et écologique pour les courtes distances en ville</p>
                            <ul class="list-unstyled text-start mt-3 ms-2">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Jusqu'à 10 km</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Livraison express</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Éco-responsable</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon bg-rx-secondary-light mb-3 mt-3">
                                <i class="bi bi-scooter display-4 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Livraison en moto</h5>
                            <p class="text-muted">Idéale pour les moyennes distances et les livraisons urgentes</p>
                            <ul class="list-unstyled text-start mt-3 ms-2">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Jusqu'à 30 km</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Très rapide</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Livraison urgente</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon bg-rx-primary-light mb-3 mt-3">
                                <i class="bi bi-car-front-fill display-4 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Livraison en voiture</h5>
                            <p class="text-muted">Pour les colis volumineux et les longues distances</p>
                            <ul class="list-unstyled text-start mt-3 ms-2">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Toutes distances</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Colis volumineux</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Confortable</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon bg-rx-secondary-light mb-3 mt-3">
                                <i class="bi bi-truck display-4 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Livraison cargo</h5>
                            <p class="text-muted">Pour les charges lourdes et les livraisons professionnelles</p>
                            <ul class="list-unstyled text-start mt-3 ms-2">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Charges lourdes</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Grande capacité</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Solution pro</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-us-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-secondary mb-2">Nos Avantages</span>
                <h2 class="fw-bold">Pourquoi choisir ROSS EXPRESS ?</h2>
                <p class="text-muted">Des raisons convaincantes de nous faire confiance</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-rx-primary-light">
                                <i class="bi bi-lightning-charge-fill text-rx-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold">Livraison ultra rapide</h5>
                            <p class="text-muted">Des délais de livraison imbattables grâce à notre réseau optimisé de livreurs</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-rx-secondary-light">
                                <i class="bi bi-shield-check text-rx-secondary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold">Sécurité garantie</h5>
                            <p class="text-muted">Vos colis sont assurés et manipulés avec le plus grand soin</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-rx-primary-light">
                                <i class="bi bi-cash-coin text-rx-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold">Prix compétitifs</h5>
                            <p class="text-muted">Les meilleurs tarifs du marché sans compromis sur la qualité</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-rx-secondary-light">
                                <i class="bi bi-headset text-rx-secondary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold">Support 24/7</h5>
                            <p class="text-muted">Notre équipe est disponible à tout moment pour vous assister</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-rx-primary-light">
                                <i class="bi bi-phone-vibrate text-rx-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold">Suivi en temps réel</h5>
                            <p class="text-muted">Suivez votre colis à chaque étape via notre application</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="icon-box bg-rx-secondary-light">
                                <i class="bi bi-tree text-rx-secondary" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold">Éco-responsable</h5>
                            <p class="text-muted">Nous privilégions les modes de transport écologiques</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="video-section py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="video-wrapper position-relative rounded-3 overflow-hidden shadow-lg">
                        <img src="https://via.placeholder.com/1200x600/064eb6/ffffff?text=Découvrez+ROSS+EXPRESS+en+vidéo" class="img-fluid w-100" alt="Vidéo de présentation">
                        <div class="video-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" class="btn-play">
                                <i class="bi bi-play-circle-fill"></i>
                            </a>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <h3 class="fw-bold">Découvrez comment ROSS EXPRESS révolutionne la livraison</h3>
                        <p class="text-muted">Regardez notre vidéo de présentation pour en savoir plus</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-primary mb-2">FAQ</span>
                <h2 class="fw-bold">Questions fréquentes</h2>
                <p class="text-muted">Trouvez rapidement des réponses à vos questions</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3 rx-card border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Comment puis-je suivre mon colis ?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Vous pouvez suivre votre colis en temps réel en utilisant le numéro de suivi fourni lors de la création de votre livraison. Entrez simplement ce numéro dans la barre de recherche sur notre page d'accueil ou dans votre espace client.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 rx-card border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Quels sont les délais de livraison ?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Les délais varient selon le mode de livraison choisi et la distance. En moyenne : 30 min à 2h pour une livraison express en ville, 2 à 4h pour une livraison standard, et 24h pour les longues distances. Vous recevez une estimation précise lors de votre commande.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 rx-card border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Mes colis sont-ils assurés ?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Oui, tous les colis sont automatiquement assurés. Vous pouvez souscrire à une assurance complémentaire lors de votre commande pour les colis de valeur supérieure.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 rx-card border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Comment devenir livreur chez ROSS EXPRESS ?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    C'est très simple ! Rendez-vous sur notre page "Devenir livreur", remplissez le formulaire de candidature avec vos informations et documents nécessaires (CNI, permis de conduire si nécessaire). Notre équipe vous contactera sous 48h.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 rx-card border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    Quels modes de paiement acceptez-vous ?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Nous acceptons les cartes bancaires (Visa, Mastercard), les paiements mobiles (Apple Pay, Google Pay), les virements bancaires et le paiement à la livraison selon les options choisies.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item rx-card border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                    Livrez-vous partout au Bénin ?
                                </button>
                            </h2>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Nous livrons au Bénin : Cotonou, Abomey-Calavi, Porto-Novo, Parakou, et d’autres villes selon la disponibilité. Entrez vos informations lors de la demande pour confirmer la couverture dans votre zone.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-gradient-secondary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-3">Prêt à envoyer votre colis ?</h2>
                    <p class="mb-lg-0">Créez votre demande de livraison en quelques clics et profitez d'un service rapide et fiable</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('delivery.new') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-box-seam me-2"></i>Commander maintenant
                    </a>
                </div>
            </div>
        </div>
    </section>
    
@endsection

@section('js-counter')
    <script src="{{ asset('assets/js/counter.js') }} "></script>
@endsection