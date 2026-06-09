@extends('layouts.dashboard')
@section('title', 'User Details')
@section('page-title', $user->name)
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="card mb-3">
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Phone:</strong> {{ $user->phone }}</p>
</div>
<div class="card">
    <h3 class="card-title">Appointments ({{ $user->appointments->count() }})</h3>
    @foreach($user->appointments as $apt)
        <p>{{ $apt->vehicle->displayName() }} — {{ $apt->statusLabel() }}</p>
    @endforeach
</div>
<a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-2">Back</a>
@endsection
