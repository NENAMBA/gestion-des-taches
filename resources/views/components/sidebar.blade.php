<div class="sidebar">
    <div class="logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
    </div>
    <ul>
        <li><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
        <li><a href="{{ route('tasks.index') }}">Mes tâches</a></li>
        <li><a href="{{ route('tasks.create') }}">Ajouter une tâche</a></li>
        <li><a href="{{ route('logout') }}">Déconnexion</a></li>
    </ul>
</div>