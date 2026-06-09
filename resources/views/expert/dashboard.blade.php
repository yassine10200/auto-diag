@extends('layouts.dashboard')
@section('title', 'Espace expert')
@section('page-title', 'Tableau de bord expert')
@section('sidebar')@include('partials.expert-sidebar')@endsection
@section('content')
<div class="stats-grid">
    <div class="stat-card"><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-label">Total assignes</div></div>
    <div class="stat-card warning"><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-label">En attente</div></div>
    <div class="stat-card success"><div class="stat-value">{{ $stats['confirmed'] }}</div><div class="stat-label">Confirmes</div></div>
    <div class="stat-card accent"><div class="stat-value">{{ $stats['completed'] }}</div><div class="stat-label">Termines</div></div>
</div>
<div class="card">
    <p><strong>Specialite :</strong> {{ $expert->specialty }} · <strong>Experience :</strong> {{ $expert->years_experience }} ans</p>
</div>
<div class="card mt-2 table-responsive">
    <h3 class="card-title">Rendez-vous recents</h3>
    <table class="table">
        <thead><tr><th>Client</th><th>Vehicule</th><th>Date</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        @forelse($appointments as $apt)
            <tr>
                <td>{{ $apt->user->name }}</td>
                <td>{{ $apt->vehicle->displayName() }}</td>
                <td>{{ $apt->preferred_date->format('d/m/Y') }}</td>
                <td><span class="badge {{ $apt->statusBadgeClass() }}">{{ $apt->statusLabel() }}</span></td>
                <td><a href="{{ route('expert.appointments.show', $apt) }}" class="btn btn-sm btn-primary">Gerer</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center">Aucun rendez-vous.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
