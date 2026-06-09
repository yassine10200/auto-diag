@extends('layouts.dashboard')
@section('title', 'Rendez-vous')
@section('page-title', 'Gestion du rendez-vous')
@section('sidebar')@include('partials.expert-sidebar')@endsection
@section('content')
<div class="grid-2">
    <div class="card">
        <h3 class="card-title">Client et vehicule</h3>
        <p><strong>Client:</strong> {{ $appointment->user->name }} ({{ $appointment->user->email }})</p>
        <p><strong>Telephone :</strong> {{ $appointment->user->phone }}</p>
        <p><strong>Vehicule :</strong> {{ $appointment->vehicle->displayName() }}</p>
        <p><strong>Probleme :</strong> {{ $appointment->problem_description }}</p>
        <p><strong>Date souhaitee :</strong> {{ $appointment->preferred_date->format('d/m/Y') }}</p>
    </div>
    <div class="card">
        <h3 class="card-title">Mettre a jour le statut</h3>
        <form method="POST" action="{{ route('expert.appointments.update', $appointment) }}">
            @csrf @method('PATCH')
            <div class="form-group">
                <label class="form-label">Statut</label>
                <select name="status" class="form-control" required>
                    @foreach(['pending','confirmed','cancelled','completed'] as $s)
                        <option value="{{ $s }}" @selected($appointment->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Date/heure planifiee</label>
                <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ $appointment->scheduled_at?->format('Y-m-d\TH:i') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="admin_notes" class="form-control">{{ old('admin_notes', $appointment->admin_notes) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </form>
    </div>
</div>
@endsection
