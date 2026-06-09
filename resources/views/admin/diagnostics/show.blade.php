@extends('layouts.dashboard')
@section('title', 'Diagnostic Report')
@section('page-title', $diagnostic->title)
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
@if($diagnostic->repairEstimation)
<div class="card mb-3">
    <h3 class="card-title">Repair Estimation</h3>
    <p>{{ $diagnostic->repairEstimation->possible_causes }}</p>
    <p><strong>Difficulty:</strong> {{ $diagnostic->repairEstimation->difficultyLabel() }}</p>
    <p><strong>Price:</strong> {{ $diagnostic->repairEstimation->price_min }} – {{ $diagnostic->repairEstimation->price_max }} MAD</p>
</div>
@endif
<div class="card">
    <h3 class="card-title">Chat History</h3>
    @foreach($diagnostic->chatMessages as $msg)
        <p><strong>{{ ucfirst($msg->role) }}:</strong> {{ $msg->content }}</p>
    @endforeach
</div>
@endsection
