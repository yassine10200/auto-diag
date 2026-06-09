@extends('layouts.dashboard')
@section('title', 'Nouveau diagnostic IA')
@section('page-title', 'Demarrer un diagnostic IA')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="card" style="max-width:500px">
    <form method="POST" action="{{ route('client.diagnostics.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="title">Titre de session (optionnel)</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" placeholder="ex: Bruit moteur">
        </div>
        <div class="form-group">
            <label class="form-label" for="vehicle_id">Vehicule (optionnel)</label>
            <select id="vehicle_id" name="vehicle_id" class="form-control">
                <option value="">— Aucun vehicule selectionne —</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->displayName() }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-accent">Demarrer le chat avec l'agent IA</button>
    </form>
</div>
@endsection
