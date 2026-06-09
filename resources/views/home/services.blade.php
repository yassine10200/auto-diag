@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="page-section">
    <div class="container">
        <h1 class="section-title">Nos services</h1>
        <div class="features-grid">
            <div class="card"><h3>Diagnostic moteur</h3><p class="text-muted">Analyse complete du moteur, scan OBD et tests de performance.</p></div>
            <div class="card"><h3>Freinage et suspension</h3><p class="text-muted">Controle de securite, remplacement des plaquettes et alignement.</p></div>
            <div class="card"><h3>Systemes electriques</h3><p class="text-muted">Diagnostic batterie, alternateur, demarreur et cablage.</p></div>
            <div class="card"><h3>Transmission</h3><p class="text-muted">Inspection et reparation des boites automatiques et manuelles.</p></div>
            <div class="card"><h3>Climatisation</h3><p class="text-muted">Recharge refrigerant, compresseur et diagnostic HVAC.</p></div>
            <div class="card"><h3>Pre-diagnostic IA</h3><p class="text-muted">Obtenez une analyse instantanee des symptomes avant l'atelier.</p></div>
        </div>
    </div>
</section>
@endsection
