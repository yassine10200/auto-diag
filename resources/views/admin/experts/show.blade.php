@extends('layouts.dashboard')
@section('title', 'Expert Details')
@section('page-title', $expert->user->name)
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="card">
    <p><strong>Email:</strong> {{ $expert->user->email }}</p>
    <p><strong>Specialty:</strong> {{ $expert->specialty }}</p>
    <p><strong>Experience:</strong> {{ $expert->years_experience }} years</p>
    <p><strong>Appointments:</strong> {{ $expert->appointments->count() }}</p>
</div>
<a href="{{ route('admin.experts.index') }}" class="btn btn-secondary mt-2">Back</a>
@endsection
