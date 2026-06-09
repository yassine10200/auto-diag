@extends('layouts.dashboard')
@section('title', 'Rendez-vous')
@section('page-title', 'Gerer les rendez-vous')
@section('sidebar')@include('partials.expert-sidebar')@endsection
@section('content')
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Client</th><th>Vehicule</th><th>Probleme</th><th>Date</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        @foreach($appointments as $apt)
            <tr>
                <td>{{ $apt->user->name }}</td>
                <td>{{ $apt->vehicle->displayName() }}</td>
                <td>{{ Str::limit($apt->problem_description, 40) }}</td>
                <td>{{ $apt->preferred_date->format('d/m/Y') }}</td>
                <td><span class="badge {{ $apt->statusBadgeClass() }}">{{ $apt->statusLabel() }}</span></td>
                <td><a href="{{ route('expert.appointments.show', $apt) }}" class="btn btn-sm btn-primary">Voir</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $appointments->links() }}
</div>
@endsection
