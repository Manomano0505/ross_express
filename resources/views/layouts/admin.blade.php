<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="Ross-Express system application">
        <meta name="keywords" content="admin,dashboard">
        <meta name="author" content="Ross-Express">
        <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        
        <!-- Title -->
        <title>{{ isset($title)?'Ross-Express'.' | '.$title:'Ross-Express | Application' }}</title>

        <!-- Styles -->
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
        <link href="{{ asset('assets/admin/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/admin/plugins/font-awesome/css/all.min.css') }}" rel="stylesheet">

      
        <!-- Theme Styles -->
        <link href="{{ asset('assets/admin/css/connect.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/admin/css/admin3.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/admin/css/dark_theme.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/admin/css/custom.css') }}" rel="stylesheet">

        <!-- Scripts -->
    </head>
    <body>
        <div class="connect-container align-content-stretch d-flex flex-wrap">
            <div class="page-sidebar">
                <div class="logo-box"><a href="#" class="logo-text theme-color-secondary">ROSS-EX</a><a href="#" id="sidebar-close"><i class="material-icons">close</i></a> <a href="#" id="sidebar-state"><i class="material-icons">adjust</i><i class="material-icons compact-sidebar-icon">panorama_fish_eye</i></a></div>

                @include('partials._admin_nav')

            </div>
            <div class="page-container">
                <div class="page-header">
                    <nav class="navbar navbar-expand">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <ul class="navbar-nav">
                            <li class="nav-item small-screens-sidebar-link">
                                <a href="#" class="nav-link"><i class="material-icons-outlined">menu</i></a>
                            </li>
                            <li class="nav-item nav-profile dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img src="{{ asset('assets/admin/images/avatars/profile-image-1.png') }}" alt="profile image">
                                    <span>{{auth()->user()->firstname ?? null}}</span><i class="material-icons dropdown-icon">keyboard_arrow_down</i>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#">Calendar<span class="badge badge-pill badge-info float-right">2</span></a>
                                    <a class="dropdown-item" href="#">Profil</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="javascript:void(0)" onclick="event.preventDefault();getElementById('logoutForm').submit()">Déconnexion</a>
                                </div>
                                <form id="logoutForm" action="{{ route('logout') }}" method="post">
                                    @csrf
                                </form>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" id="dark-theme-toggle"><i class="material-icons-outlined">brightness_2</i><i class="material-icons">brightness_2</i></a>
                            </li>
                        </ul>
                    </nav>
                </div>

                @yield('content') 

                <div class="page-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <span class="footer-text">{{date('Y')}} © made with ❤️ by ROSSTECH</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @include('partials/_admin_footer')
    
    </body>
</html>
