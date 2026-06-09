@extends('layouts.dashboard')
@section('title', 'Espace administrateur')
@section('page-title', 'Statistiques administrateur')
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="stats-grid">
    <div class="stat-card"><div class="stat-value">{{ $stats['users'] }}</div><div class="stat-label">Clients</div></div>
    <div class="stat-card accent"><div class="stat-value">{{ $stats['experts'] }}</div><div class="stat-label">Experts</div></div>
    <div class="stat-card success"><div class="stat-value">{{ $stats['appointments'] }}</div><div class="stat-label">Rendez-vous</div></div>
    <div class="stat-card warning"><div class="stat-value">{{ $stats['pending_appointments'] }}</div><div class="stat-label">En attente</div></div>
    <div class="stat-card"><div class="stat-value">{{ $stats['diagnostics'] }}</div><div class="stat-label">Diagnostics IA</div></div>
    <div class="stat-card accent"><div class="stat-value">{{ $stats['estimations'] }}</div><div class="stat-label">Estimations</div></div>
</div>
<div class="card">
    <h3 class="card-title">Rendez-vous par statut</h3>
    @foreach($appointmentsByStatus as $status => $count)
        <p><strong>{{ ucfirst($status) }}:</strong> {{ $count }}</p>
    @endforeach
</div>
<div class="card mt-2 table-responsive">
    <h3 class="card-title">Rendez-vous recents</h3>
    <table class="table">
        <thead><tr><th>Client</th><th>Vehicule</th><th>Statut</th><th>Date</th></tr></thead>
        <tbody>
        @foreach($recentAppointments as $apt)
            <tr>
                <td>{{ $apt->user->name }}</td>
                <td>{{ $apt->vehicle->displayName() }}</td>
                <td><span class="badge {{ $apt->statusBadgeClass() }}">{{ $apt->statusLabel() }}</span></td>
                <td>{{ $apt->preferred_date->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
