@extends('layouts.dashboard')
@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="flex-between mb-3">
    <h2>Notifications</h2>
    <form action="{{ route('client.notifications.read-all') }}" method="POST">@csrf<button class="btn btn-secondary btn-sm">Mark all read</button></form>
</div>
<div class="card">
    @forelse($notifications as $notification)
        <div class="mb-2" style="padding:.75rem;border-bottom:1px solid var(--border);{{ $notification->read_at ? '' : 'background:#e3f2fd' }}">
            <p>{{ $notification->data['message'] ?? 'Notification' }}</p>
            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
            @if(!$notification->read_at)
            <form action="{{ route('client.notifications.read', $notification->id) }}" method="POST" class="mt-1">@csrf @method('PATCH')<button class="btn btn-sm btn-secondary">Mark read</button></form>
            @endif
        </div>
    @empty
        <p class="text-muted">No notifications.</p>
    @endforelse
    {{ $notifications->links() }}
</div>
@endsection
