@extends('layouts.app')
@section('title', 'Inscription expert')
@section('content')
<section class="auth-page">
    <div class="auth-card card" style="max-width:520px">
        <h2>Inscription expert</h2>
        <form method="POST" action="{{ route('register.expert') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Nom complet</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="phone">Numero de telephone</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="specialty">Specialite</label>
                <input type="text" id="specialty" name="specialty" class="form-control" value="{{ old('specialty') }}" placeholder="ex: Moteur et electronique" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="years_experience">Annees d'experience</label>
                <input type="number" id="years_experience" name="years_experience" class="form-control" value="{{ old('years_experience', 0) }}" min="0" max="50" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">S'inscrire comme expert</button>
        </form>
        <p class="text-center mt-2"><a href="{{ route('login') }}">Retour a la connexion</a></p>
    </div>
</section>
@endsection
