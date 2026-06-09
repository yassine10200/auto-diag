@extends('layouts.dashboard')
@section('title', 'Espace client')
@section('page-title', 'Tableau de bord client')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="stats-grid">
    <div class="stat-card"><div class="stat-value">{{ $stats['appointments'] }}</div><div class="stat-label">Total rendez-vous</div></div>
    <div class="stat-card warning"><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-label">En attente</div></div>
    <div class="stat-card accent"><div class="stat-value">{{ $stats['diagnostics'] }}</div><div class="stat-label">Diagnostics IA</div></div>
    <div class="stat-card success"><div class="stat-value">{{ $stats['vehicles'] }}</div><div class="stat-label">Vehicules</div></div>
</div>
<div class="flex-between mb-3">
    <h2>Actions rapides</h2>
    <div>
        <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">Prendre rendez-vous</a>
        <a href="{{ route('client.diagnostics.create') }}" class="btn btn-accent">Demarrer un diagnostic IA</a>
    </div>
</div>
<div class="grid-2">
    <div class="card">
        <h3 class="card-title">Rendez-vous recents</h3>
        @forelse($appointments as $apt)
            <p class="mb-1"><strong>{{ $apt->vehicle->displayName() }}</strong> — <span class="badge {{ $apt->statusBadgeClass() }}">{{ $apt->statusLabel() }}</span></p>
        @empty
            <p class="text-muted">Aucun rendez-vous pour le moment.</p>
        @endforelse
    </div>
    <div class="card">
        <h3 class="card-title">Diagnostics IA recents</h3>
        @forelse($diagnostics as $diag)
            <p class="mb-1"><a href="{{ route('client.diagnostics.show', $diag) }}">{{ $diag->title }}</a> — {{ ucfirst($diag->status) }}</p>
        @empty
            <p class="text-muted">Aucun diagnostic pour le moment.</p>
        @endforelse
    </div>
</div>
@endsection
