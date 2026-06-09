@extends('layouts.dashboard')
@section('title', 'Mes rendez-vous')
@section('page-title', 'Mes rendez-vous')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="flex-between mb-3">
    <h2>Rendez-vous</h2>
    <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">Nouveau rendez-vous</a>
</div>
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Vehicule</th><th>Probleme</th><th>Date</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        @forelse($appointments as $apt)
            <tr>
                <td>{{ $apt->vehicle->displayName() }}</td>
                <td>{{ Str::limit($apt->problem_description, 50) }}</td>
                <td>{{ $apt->preferred_date->format('d/m/Y') }}</td>
                <td><span class="badge {{ $apt->statusBadgeClass() }}">{{ $apt->statusLabel() }}</span></td>
                <td><a href="{{ route('client.appointments.show', $apt) }}" class="btn btn-sm btn-secondary">Voir</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Aucun rendez-vous trouve.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $appointments->links() }}
</div>
@endsection
