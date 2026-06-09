@extends('layouts.dashboard')
@section('title', 'Prendre rendez-vous')
@section('page-title', 'Prendre rendez-vous')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="card" style="max-width:700px">
    <h2 class="card-title">Demande de rendez-vous</h2>
    <form method="POST" action="{{ route('client.appointments.store') }}">
        @csrf
        <h3 class="mb-2">Informations du vehicule</h3>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="brand">Marque</label>
                <input type="text" id="brand" name="brand" class="form-control" value="{{ old('brand') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="model">Modele</label>
                <input type="text" id="model" name="model" class="form-control" value="{{ old('model') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="year">Annee</label>
                <input type="number" id="year" name="year" class="form-control" value="{{ old('year', date('Y')) }}" min="1980" max="{{ date('Y')+1 }}" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="license_plate">Plaque d'immatriculation (optionnel)</label>
            <input type="text" id="license_plate" name="license_plate" class="form-control" value="{{ old('license_plate') }}">
        </div>
        <div class="form-group">
            <label class="form-label" for="problem_description">Description du probleme</label>
            <textarea id="problem_description" name="problem_description" class="form-control" required>{{ old('problem_description') }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label" for="preferred_date">Date de rendez-vous souhaitee</label>
            <input type="date" id="preferred_date" name="preferred_date" class="form-control" value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}" required>
        </div>
        <button type="submit" class="btn btn-accent">Envoyer la demande</button>
    </form>
</div>
@endsection
