@extends('layouts.dashboard')
@section('title', 'Appointments')
@section('page-title', 'All Appointments')
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<form method="GET" class="mb-3 flex-between">
    <select name="status" class="form-control" style="max-width:200px" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach(['pending','confirmed','cancelled','completed'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</form>
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Client</th><th>Vehicle</th><th>Expert</th><th>Date</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($appointments as $apt)
            <tr>
                <td>{{ $apt->user->name }}</td>
                <td>{{ $apt->vehicle->displayName() }}</td>
                <td>{{ $apt->expert?->user->name ?? '—' }}</td>
                <td>{{ $apt->preferred_date->format('d/m/Y') }}</td>
                <td><span class="badge {{ $apt->statusBadgeClass() }}">{{ $apt->statusLabel() }}</span></td>
                <td><a href="{{ route('admin.appointments.show', $apt) }}" class="btn btn-sm btn-primary">Manage</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $appointments->links() }}
</div>
@endsection
