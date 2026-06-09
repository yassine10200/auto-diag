<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') — Essouna Diag</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">Essouna <span>Diag</span></div>
            @yield('sidebar')
        </aside>
        <div class="dashboard-main">
            <header class="dashboard-header">
                <div>
                    <button class="mobile-toggle" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')" style="color:var(--primary)">☰</button>
                    <strong>@yield('page-title', 'Tableau de bord')</strong>
                </div>
                <div class="flex-between">
                    <span class="text-muted">{{ auth()->user()->name }} ({{ auth()->user()->role->name }})</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Se deconnecter</button>
                    </form>
                </div>
            </header>
            <div class="dashboard-content">
                @include('partials.alerts')
                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
