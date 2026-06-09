@extends('layouts.app')
@section('title', 'Inscription client')
@section('content')
<section class="auth-page">
    <div class="auth-card card">
        <h2>Creer un compte client</h2>
        <form method="POST" action="{{ route('register.client') }}">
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
                <label class="form-label" for="phone">Telephone</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-accent btn-block">S'inscrire</button>
        </form>
        <p class="text-center mt-2"><a href="{{ route('login') }}">Vous avez deja un compte ?</a></p>
    </div>
</section>
@endsection
