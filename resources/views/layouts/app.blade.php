<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{isset($title)?'Ross-Express'.' | '.$title:'Ross-Express | Livraison de colis simple et rapide'}}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <!-- Sweet alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                <img src="{{ asset('images/ross-express-logo.jpg') }}" alt="Logo Ross Express" width="125" height="55" class="rounded-3">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">Comment ça marche</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('apply') }}">Devenir livreur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('delivery.new') }}">Demander une livraison</a>
                    </li>
                    @auth()
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Mon compte</a>
                        </li>
                    @endauth
                    @guest()
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                    @endguest
                    
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-rx-primary" href="{{ route('delivery.new') }}">Demander une livraison</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    @yield('content')

    @include('partials._footer')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('js-counter')
</body>
</html>