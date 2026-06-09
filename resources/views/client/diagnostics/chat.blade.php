@extends('layouts.dashboard')
@section('title', 'Chat IA')
@section('page-title', 'Diagnostic IA — {{ $diagnostic->title }}')
@section('sidebar')@include('partials.client-sidebar')@endsection
@section('content')
<div class="chat-container" id="chatApp" data-diagnostic-id="{{ $diagnostic->id }}" data-completed="{{ $diagnostic->status === 'completed' ? '1' : '0' }}">
    <div class="chat-messages" id="chatMessages">
        @foreach($diagnostic->chatMessages as $msg)
            <div class="chat-message {{ $msg->role === 'user' ? 'user' : 'assistant' }}">{!! nl2br(e($msg->content)) !!}</div>
        @endforeach
    </div>
    @if($diagnostic->status === 'active')
    <div class="chat-input-area">
        <input type="text" id="messageInput" class="form-control" placeholder="Decrivez vos symptomes..." maxlength="2000">
        <button type="button" id="sendBtn" class="btn btn-primary">Envoyer</button>
    </div>
    @else
    <div class="alert alert-info" style="margin:1rem">Session terminee. <a href="{{ route('client.diagnostics.show', $diagnostic) }}">Voir le rapport complet</a></div>
    @endif
</div>
@if($diagnostic->repairEstimation)
<div class="card mt-2">
    <h3 class="card-title">Estimation de reparation</h3>
    <p><strong>Difficulte :</strong> {{ $diagnostic->repairEstimation->difficultyLabel() }}</p>
    <p><strong>Fourchette de prix :</strong> {{ $diagnostic->repairEstimation->price_min }} – {{ $diagnostic->repairEstimation->price_max }} MAD</p>
    <p>{{ $diagnostic->repairEstimation->possible_causes }}</p>
</div>
@endif
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const app = document.getElementById('chatApp');
    if (app.dataset.completed === '1') return;
    const messagesEl = document.getElementById('chatMessages');
    const input = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const diagnosticId = app.dataset.diagnosticId;
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    function appendMessage(role, content) {
        const div = document.createElement('div');
        div.className = 'chat-message ' + (role === 'user' ? 'user' : 'assistant');
        div.innerHTML = content.replace(/\n/g, '<br>').replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    async function sendMessage() {
        const text = input.value.trim();
        if (!text) return;
        appendMessage('user', text);
        input.value = '';
        sendBtn.disabled = true;
        try {
            const res = await fetch(`/client/diagnostics/${diagnosticId}/message`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ message: text })
            });
            const data = await res.json();
            if (data.reply) appendMessage('assistant', data.reply.content);
            if (data.status === 'completed') {
                input.disabled = true;
                sendBtn.disabled = true;
                setTimeout(() => location.reload(), 1500);
            }
        } catch (e) { alert('Erreur lors de l envoi du message.'); }
        sendBtn.disabled = false;
    }
    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', e => { if (e.key === 'Enter') sendMessage(); });
});
</script>
@endpush
