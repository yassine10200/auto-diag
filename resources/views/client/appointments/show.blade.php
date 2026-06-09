@extends('layouts.dashboard')
@section('title', 'Details du rendez-vous')
@section('page-title', 'Details du rendez-vous')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="card">
    <p><strong>Vehicule :</strong> {{ $appointment->vehicle->displayName() }}</p>
    <p><strong>Statut :</strong> <span class="badge {{ $appointment->statusBadgeClass() }}">{{ $appointment->statusLabel() }}</span></p>
    <p><strong>Date souhaitee :</strong> {{ $appointment->preferred_date->format('d/m/Y') }}</p>
    @if($appointment->scheduled_at)<p><strong>Planifie :</strong> {{ $appointment->scheduled_at->format('d/m/Y H:i') }}</p>@endif
    @if($appointment->expert)<p><strong>Expert :</strong> {{ $appointment->expert->user->name }} ({{ $appointment->expert->specialty }})</p>@endif
    <p><strong>Probleme :</strong> {{ $appointment->problem_description }}</p>
    @if($appointment->admin_notes)<p><strong>Notes :</strong> {{ $appointment->admin_notes }}</p>@endif
    <a href="{{ route('client.appointments.index') }}" class="btn btn-secondary mt-2">Retour</a>
</div>
@endsection
