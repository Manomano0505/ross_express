<!-- Footer -->
<footer class="footer bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('images/ross-express-logo.jpg') }}" alt="Logo Ross Express" width="125" height="44" class="rounded-3">
                </div>
                <p class="text-white-50">La solution de livraison rapide, fiable et écologique pour tous vos besoins d'expédition.</p>
                <div class="social-links mt-3">
                    <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                    <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-4"></i></a>
                    <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                    <a href="#" class="text-white me-3"><i class="bi bi-linkedin fs-4"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3">Liens rapides</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="/" class="text-white-50 text-decoration-none">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">Comment ça marche</a></li>
                    <li class="mb-2"><a href="{{ route('apply') }}" class="text-white-50 text-decoration-none">Devenir livreur</a></li>
                    <li class="mb-2"><a href="{{ route('delivery.new') }}" class="text-white-50 text-decoration-none">Demander une livraison</a></li>
                    <li class="mb-2"><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Connexion</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3">Contact</h5>
                <ul class="list-unstyled">
                    <li class="mb-2 text-white-50">
                        <i class="bi bi-geo-alt me-2"></i>Cotonou, Bénin (adresse à préciser)
                    </li>
                    <li class="mb-2 text-white-50">
                        <i class="bi bi-envelope me-2"></i>contact@rossexpress.fr
                    </li>
                    <li class="mb-2 text-white-50">
                        <i class="bi bi-phone me-2"></i>+229 XX XX XX XX XX
                    </li>
                    <li class="mb-2 text-white-50">
                        <i class="bi bi-clock me-2"></i>Lun-Dim : 24h/24
                    </li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3">Newsletter</h5>
                <p class="text-white-50">Recevez nos dernières offres et actualités</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Votre email">
                    <button class="btn btn-rx-primary" type="button">
                        <i class="bi bi-send"></i>
                    </button>
                </div>
            </div>
        </div>
        <hr class="my-4 bg-white-50">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50">&copy; 2026 ROSS EXPRESS. Tous droits réservés.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="text-white-50 text-decoration-none me-3">Mentions légales</a>
                <a href="#" class="text-white-50 text-decoration-none me-3">Politique de confidentialité</a>
                <a href="#" class="text-white-50 text-decoration-none">CGV</a>
            </div>
        </div>
    </div>
</footer>