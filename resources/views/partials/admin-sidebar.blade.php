<ul class="sidebar-nav">
    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Statistiques</a></li>
    <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👥 Utilisateurs</a></li>
    <li><a href="{{ route('admin.experts.index') }}" class="{{ request()->routeIs('admin.experts.*') ? 'active' : '' }}">🔧 Experts</a></li>
    <li><a href="{{ route('admin.appointments.index') }}" class="{{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">📅 Rendez-vous</a></li>
    <li><a href="{{ route('admin.diagnostics.index') }}" class="{{ request()->routeIs('admin.diagnostics.*') ? 'active' : '' }}">🤖 Rapports IA</a></li>
    <li><a href="{{ route('admin.estimations.index') }}" class="{{ request()->routeIs('admin.estimations.*') ? 'active' : '' }}">💰 Estimations</a></li>
</ul>
