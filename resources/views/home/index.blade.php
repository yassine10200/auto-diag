@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
<section class="hero">
    <div class="container">
        <h1>Gestion professionnelle du diagnostic automobile</h1>
        <p>Prenez vos rendez-vous, discutez avec notre agent IA et obtenez des estimations de reparation, le tout sur une plateforme moderne.</p>
        <div class="hero-actions">
            <a href="{{ route('register.client') }}" class="btn btn-accent">S'inscrire comme client</a>
            <a href="{{ route('register.expert') }}" class="btn btn-outline">Rejoindre comme expert</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Connexion</a>
        </div>
    </div>
</section>
<section class="container features-grid">
    <div class="card feature-card">
        <div class="feature-icon">📅</div>
        <h3>Gestion des rendez-vous</h3>
        <p class="text-muted">Planifiez des diagnostics et reparations avec date souhaitee et details du vehicule.</p>
    </div>
    <div class="card feature-card">
        <div class="feature-icon">🤖</div>
        <h3>Agent de diagnostic IA</h3>
        <p class="text-muted">Analyse intelligente des symptomes avec difficulte et fourchette de prix estimees.</p>
    </div>
    <div class="card feature-card">
        <div class="feature-icon">🔧</div>
        <h3>Techniciens experts</h3>
        <p class="text-muted">Des specialistes certifies gerent et confirment vos rendez-vous d'entretien.</p>
    </div>
</section>
@endsection
