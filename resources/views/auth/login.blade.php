@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<section class="auth-page">
    <div class="auth-card card">
        <h2>Connexion</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>
        <p class="text-center mt-2 text-muted">
            <a href="{{ route('register.client') }}">Inscription client</a> ·
            <a href="{{ route('register.expert') }}">Inscription expert</a>
        </p>
        <p class="text-center mt-2 text-muted" style="font-size:.85rem">Demo: admin@autodiag.ma / password</p>
    </div>
</section>
@endsection
