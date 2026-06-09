@extends('layouts.dashboard')
@section('title', 'Experts')
@section('page-title', 'Manage Experts')
@section('sidebar')@include('partials.admin-sidebar')@endsection
@section('content')
<div class="card table-responsive">
    <table class="table">
        <thead><tr><th>Name</th><th>Specialty</th><th>Experience</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($experts as $expert)
            <tr>
                <td>{{ $expert->user->name }}</td>
                <td>{{ $expert->specialty }}</td>
                <td>{{ $expert->years_experience }} yrs</td>
                <td>{{ $expert->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('admin.experts.show', $expert) }}" class="btn btn-sm btn-secondary">View</a>
                    <form action="{{ route('admin.experts.toggle', $expert) }}" method="POST" style="display:inline">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">Toggle</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $experts->links() }}
</div>
@endsection
