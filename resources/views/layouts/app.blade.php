<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Essouna Diag') — Plateforme de diagnostic automobile</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand">Essouna <span>Diag</span></a>
            <button class="mobile-toggle" type="button" onclick="document.querySelector('.navbar-nav').classList.toggle('open')" aria-label="Menu">☰</button>
            <ul class="navbar-nav">
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('about') }}">A propos</a></li>
                @auth
                    <li><a href="{{ auth()->user()->dashboardRoute() }}">Tableau de bord</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-nav" style="border:none;cursor:pointer">Se deconnecter</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                    <li><a href="{{ route('register.client') }}" class="btn-nav">Inscription</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <main>
        @include('partials.alerts')
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Essouna Diag — Plateforme professionnelle de gestion de diagnostic automobile</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
