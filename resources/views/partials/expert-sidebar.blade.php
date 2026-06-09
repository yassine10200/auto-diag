<ul class="sidebar-nav">
    <li><a href="{{ route('expert.dashboard') }}" class="{{ request()->routeIs('expert.dashboard') ? 'active' : '' }}">📊 Tableau de bord</a></li>
    <li><a href="{{ route('expert.appointments.index') }}" class="{{ request()->routeIs('expert.appointments.*') ? 'active' : '' }}">📅 Rendez-vous</a></li>
    <li><a href="{{ route('home') }}">🏠 Site public</a></li>
</ul>
