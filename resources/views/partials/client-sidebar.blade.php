<ul class="sidebar-nav">
    <li><a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">📊 Tableau de bord</a></li>
    <li><a href="{{ route('client.appointments.index') }}" class="{{ request()->routeIs('client.appointments.*') ? 'active' : '' }}">📅 Rendez-vous</a></li>
    <li><a href="{{ route('client.diagnostics.index') }}" class="{{ request()->routeIs('client.diagnostics.*') ? 'active' : '' }}">🤖 Diagnostic IA</a></li>
    <li><a href="{{ route('client.notifications.index') }}" class="{{ request()->routeIs('client.notifications.*') ? 'active' : '' }}">🔔 Notifications</a></li>
    <li><a href="{{ route('home') }}">🏠 Site public</a></li>
</ul>
