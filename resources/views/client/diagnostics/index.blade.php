@extends('layouts.dashboard')
@section('title', 'Diagnostics IA')
@section('page-title', 'Diagnostics IA')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="flex-between mb-3">
    <h2>Sessions de diagnostic</h2>
    <a href="{{ route('client.diagnostics.create') }}" class="btn btn-accent">Nouvelle session</a>
</div>
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Titre</th><th>Statut</th><th>Estimation</th><th>Date</th><th></th></tr></thead>
        <tbody>
        @forelse($diagnostics as $diag)
            <tr>
                <td>{{ $diag->title }}</td>
                <td>{{ ucfirst($diag->status) }}</td>
                <td>
                    @if($diag->repairEstimation)
                        {{ $diag->repairEstimation->price_min }}–{{ $diag->repairEstimation->price_max }} MAD
                    @else — @endif
                </td>
                <td>{{ $diag->created_at->format('d/m/Y') }}</td>
                <td>
                    @if($diag->status === 'active')
                        <a href="{{ route('client.diagnostics.chat', $diag) }}" class="btn btn-sm btn-primary">Continuer le chat</a>
                    @else
                        <a href="{{ route('client.diagnostics.show', $diag) }}" class="btn btn-sm btn-secondary">Voir</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Aucune session de diagnostic.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $diagnostics->links() }}
</div>
@endsection
