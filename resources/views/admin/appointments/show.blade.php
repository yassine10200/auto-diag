@extends('layouts.dashboard')
@section('title', 'Appointment')
@section('page-title', 'Manage Appointment')
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="grid-2">
    <div class="card">
        <p><strong>Client:</strong> {{ $appointment->user->name }}</p>
        <p><strong>Vehicle:</strong> {{ $appointment->vehicle->displayName() }}</p>
        <p><strong>Problem:</strong> {{ $appointment->problem_description }}</p>
    </div>
    <div class="card">
        <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
            @csrf @method('PATCH')
            <div class="form-group">
                <label class="form-label">Assign Expert</label>
                <select name="expert_id" class="form-control">
                    <option value="">— Unassigned —</option>
                    @foreach($experts as $expert)
                        <option value="{{ $expert->id }}" @selected($appointment->expert_id == $expert->id)>{{ $expert->user->name }} — {{ $expert->specialty }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    @foreach(['pending','confirmed','cancelled','completed'] as $s)
                        <option value="{{ $s }}" @selected($appointment->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Scheduled At</label>
                <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ $appointment->scheduled_at?->format('Y-m-d\TH:i') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Admin Notes</label>
                <textarea name="admin_notes" class="form-control">{{ $appointment->admin_notes }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
        <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" class="mt-2" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form>
    </div>
</div>
@endsection
