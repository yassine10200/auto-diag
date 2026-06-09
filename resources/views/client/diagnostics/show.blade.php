@extends('layouts.dashboard')
@section('title', 'Rapport de diagnostic')
@section('page-title', 'Rapport de diagnostic')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="card mb-3">
    <h2>{{ $diagnostic->title }}</h2>
    <p><strong>Statut :</strong> {{ ucfirst($diagnostic->status) }}</p>
    @if($diagnostic->vehicle)<p><strong>Vehicule :</strong> {{ $diagnostic->vehicle->displayName() }}</p>@endif
    @if($diagnostic->symptom_summary)<p><strong>Resume :</strong> {{ $diagnostic->symptom_summary }}</p>@endif
</div>
@if($diagnostic->repairEstimation)
<div class="card mb-3">
    <h3 class="card-title">Estimation de reparation</h3>
    <p><strong>Causes possibles :</strong> {{ $diagnostic->repairEstimation->possible_causes }}</p>
    <p><strong>Difficulte :</strong> {{ $diagnostic->repairEstimation->difficultyLabel() }}</p>
    <p><strong>Fourchette de prix :</strong> {{ $diagnostic->repairEstimation->price_min }} – {{ $diagnostic->repairEstimation->price_max }} MAD</p>
    @if($diagnostic->repairEstimation->notes)<p class="text-muted">{{ $diagnostic->repairEstimation->notes }}</p>@endif
</div>
@endif
<div class="card">
    <h3 class="card-title">Historique du chat</h3>
    @foreach($diagnostic->chatMessages as $msg)
        <div class="mb-2"><strong>{{ ucfirst($msg->role) }}:</strong> {{ $msg->content }}</div>
    @endforeach
</div>
<a href="{{ route('client.diagnostics.index') }}" class="btn btn-secondary mt-2">Retour</a>
@endsection
