@extends('layouts.dashboard')
@section('title', 'AI Diagnostics')
@section('page-title', 'AI Diagnostic Reports')
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Title</th><th>Client</th><th>Status</th><th>Estimation</th><th></th></tr></thead>
        <tbody>
        @foreach($diagnostics as $diag)
            <tr>
                <td>{{ $diag->title }}</td>
                <td>{{ $diag->user->name }}</td>
                <td>{{ ucfirst($diag->status) }}</td>
                <td>@if($diag->repairEstimation){{ $diag->repairEstimation->price_min }}–{{ $diag->repairEstimation->price_max }} MAD@else — @endif</td>
                <td><a href="{{ route('admin.diagnostics.show', $diag) }}" class="btn btn-sm btn-secondary">View</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $diagnostics->links() }}
</div>
@endsection
