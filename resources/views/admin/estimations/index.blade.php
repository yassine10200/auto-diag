@extends('layouts.dashboard')
@section('title', 'Repair Estimations')
@section('page-title', 'Repair Estimations')
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Client</th><th>Difficulty</th><th>Price Range (MAD)</th><th>Causes</th><th>Date</th></tr></thead>
        <tbody>
        @foreach($estimations as $est)
            <tr>
                <td>{{ $est->diagnostic->user->name }}</td>
                <td>{{ $est->difficultyLabel() }}</td>
                <td>{{ $est->price_min }} – {{ $est->price_max }}</td>
                <td>{{ Str::limit($est->possible_causes, 60) }}</td>
                <td>{{ $est->created_at->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $estimations->links() }}
</div>
@endsection
