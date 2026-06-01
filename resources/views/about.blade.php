@extends('layouts.app',['title'=>'A propros'])

@section('content')
	
	<!-- Page Header -->
    <section class="page-header bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-3">Comment ça marche ?</h1>
                    <p class="lead">Découvrez comment ROSS EXPRESS simplifie vos envois et livraisons</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pour les clients -->
    <section class="client-steps py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-primary mb-2">Pour les clients</span>
                <h2 class="fw-bold">Envoyer un colis en 4 étapes simples</h2>
                <p class="text-muted">Un processus rapide et intuitif pour tous vos besoins d'expédition</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 step-card">
                        <div class="card-body mt-4">
                            <div class="step-number mb-3">1</div>
                            <div class="step-icon bg-rx-primary-light mb-3">
                                <i class="bi bi-pencil-square display-5 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Créez votre demande</h5>
                            <p class="text-muted">Remplissez le formulaire en ligne avec les détails de votre colis, l'adresse de départ et d'arrivée</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 step-card">
                        <div class="card-body mt-4">
                            <div class="step-number mb-3">2</div>
                            <div class="step-icon bg-rx-secondary-light mb-3">
                                <i class="bi bi-truck display-5 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Choisissez votre mode</h5>
                            <p class="text-muted p-2">Sélectionnez le mode de livraison adapté : vélo, moto, voiture ou cargo selon vos besoins</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 step-card">
                        <div class="card-body mt-4">
                            <div class="step-number mb-3">3</div>
                            <div class="step-icon bg-rx-primary-light mb-3">
                                <i class="bi bi-credit-card display-5 text-rx-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Validez et payez</h5>
                            <p class="text-muted">Confirmez votre commande et choisissez votre mode de paiement sécurisé (carte, mobile, espèces)</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="rx-card text-center h-100 step-card">
                        <div class="card-body mt-4">
                            <div class="step-number mb-3">4</div>
                            <div class="step-icon bg-rx-secondary-light mb-3">
                                <i class="bi bi-check-circle display-5 text-rx-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Suivez en temps réel</h5>
                            <p class="text-muted">Recevez votre numéro de suivi et suivez votre colis en temps réel jusqu'à la livraison</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-10 mx-auto">
                    <div class="rx-card bg-light">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="fw-bold mb-2"><i class="bi bi-info-circle text-rx-primary me-2"></i>Bon à savoir</h5>
                                    <p class="mb-0 text-muted">Vous recevez des notifications par SMS et email à chaque étape. Vous pouvez aussi communiquer directement avec votre livreur via notre application.</p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <a href="request-delivery.html" class="btn btn-rx-primary">Essayer maintenant</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pour les livreurs -->
    <section class="driver-steps py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-secondary mb-2">Pour les livreurs</span>
                <h2 class="fw-bold">Rejoindre notre flotte en 5 étapes</h2>
                <p class="text-muted">Devenez livreur indépendant et générez des revenus à votre rythme</p>
            </div>
            
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-rx-primary">1</div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">Inscrivez-vous en ligne</h5>
                                <p class="text-muted">Remplissez le formulaire de candidature avec vos informations personnelles et votre disponibilité</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-rx-secondary">2</div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">Soumettez vos documents</h5>
                                <p class="text-muted">Téléchargez votre CNI, permis de conduire et justificatifs de véhicule</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-rx-primary">3</div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">Vérification et validation</h5>
                                <p class="text-muted">Notre équipe vérifie vos documents sous 48h et vous contacte pour un entretien rapide</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-rx-secondary">4</div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">Formation express</h5>
                                <p class="text-muted">Suivez notre formation en ligne (2h) pour maîtriser l'application et les bonnes pratiques</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-rx-primary">5</div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">Commencez à livrer</h5>
                                <p class="text-muted">Activez votre compte, recevez votre kit de bienvenue et commencez à accepter des courses</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rx-card">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4">Avantages livreurs</h4>
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <strong>Flexibilité totale :</strong> Vous choisissez vos horaires et zones de travail
                                </li>
                                
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <strong>Paiement rapide :</strong> Virement hebdomadaire automatique
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <strong>Assurance incluse :</strong> Vous et vos colis sont couverts
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <strong>Support dédié :</strong> Équipe disponible 24/7 pour vous aider
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <strong>Revenus attractifs :</strong> Gagnez jusqu'à 300 000 fcfa/mois en temps partiel
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <strong>Bonus performance :</strong> Prime mensuelle selon votre taux de satisfaction
                                </li>
                            </ul>
                            <a href="{{ route('apply') }}" class="btn btn-rx-secondary w-100 mt-3">Postuler maintenant</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Processus de livraison -->
    <section class="delivery-process py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-primary mb-2">Notre processus</span>
                <h2 class="fw-bold">Le parcours d'une livraison ROSS EXPRESS</h2>
                <p class="text-muted">De la prise en charge à la remise : un suivi complet et transparent</p>
            </div>

            <div class="row g-4">
                <div class="col-12">
                    <div class="process-flow">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="rx-card h-100 process-card mb-3">
                                    <div class="card-body text-center">
                                        <div class="process-badge bg-rx-primary text-white mb-3">Étape 1</div>
                                        <i class="bi bi-box-seam display-4 text-rx-primary mb-3"></i>
                                        <h5 class="fw-bold">Prise en charge</h5>
                                        <p class="text-muted">Le livreur récupère votre colis à l'adresse indiquée et scanne le code de prise en charge</p>
                                        <div class="mt-3">
                                            <span class="badge bg-light text-dark"><i class="bi bi-clock me-1"></i>0-30 min</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="rx-card h-100 process-card">
                                    <div class="card-body text-center">
                                        <div class="process-badge bg-rx-secondary text-white mb-3">Étape 2</div>
                                        <i class="bi bi-bicycle display-4 text-rx-secondary mb-3"></i>
                                        <h5 class="fw-bold">En cours de livraison</h5>
                                        <p class="text-muted">Suivez votre colis en temps réel sur la carte. Le livreur se dirige vers la destination</p>
                                        <div class="mt-3">
                                            <span class="badge bg-light text-dark"><i class="bi bi-geo-alt me-1"></i>Traçabilité GPS</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="rx-card h-100 process-card">
                                    <div class="card-body text-center">
                                        <div class="process-badge bg-success text-white mb-3">Étape 3</div>
                                        <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                                        <h5 class="fw-bold">Livraison réussie</h5>
                                        <p class="text-muted">Le destinataire reçoit le colis et confirme la réception. Vous êtes notifié instantanément</p>
                                        <div class="mt-3">
                                            <span class="badge bg-light text-dark"><i class="bi bi-bell me-1"></i>Notification</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center">
                                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                    <div>
                                        <strong>Transparence totale :</strong> Vous recevez des notifications SMS et email à chaque changement de statut. En cas de problème, notre service client intervient immédiatement.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technologies Section -->
    <section class="tech-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-rx-secondary mb-2">Notre technologie</span>
                <h2 class="fw-bold">Une plateforme à la pointe de l'innovation</h2>
                <p class="text-muted">Des outils modernes pour une expérience optimale</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="tech-icon bg-rx-primary-light mb-3">
                            <i class="bi bi-phone display-4 text-rx-primary"></i>
                        </div>
                        <h5 class="fw-bold">Application mobile</h5>
                        <p class="text-muted">iOS et Android pour clients et livreurs</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="tech-icon bg-rx-secondary-light mb-3">
                            <i class="bi bi-geo-alt display-4 text-rx-secondary"></i>
                        </div>
                        <h5 class="fw-bold">GPS temps réel</h5>
                        <p class="text-muted">Suivi précis et optimisation des trajets</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="tech-icon bg-rx-primary-light mb-3">
                            <i class="bi bi-shield-check display-4 text-rx-primary"></i>
                        </div>
                        <h5 class="fw-bold">Paiement sécurisé</h5>
                        <p class="text-muted">Cryptage SSL et conformité PCI-DSS</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="tech-icon bg-rx-secondary-light mb-3">
                            <i class="bi bi-robot display-4 text-rx-secondary"></i>
                        </div>
                        <h5 class="fw-bold">IA d'optimisation</h5>
                        <p class="text-muted">Attribution intelligente des courses</p>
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
                    <h2 class="fw-bold mb-3">Convaincu ? Rejoignez-nous !</h2>
                    <p class="mb-lg-0">Que vous soyez client ou futur livreur, ROSS EXPRESS est là pour vous</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('delivery.new') }}" class="btn btn-light btn-lg me-2 mb-2">
                        <i class="bi bi-box-seam me-2"></i>Envoyer un colis
                    </a>
                    <a href="{{ route('apply') }}" class="btn btn-outline-light btn-lg mb-2">
                        <i class="bi bi-bicycle me-2"></i>Devenir livreur
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection