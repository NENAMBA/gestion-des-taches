<x-app-layout>
    <x-slot name="header">
        <h2>Tableau de bord</h2>
    </x-slot>

    <div class="dashboard">
        <h3>Bienvenue {{ Auth::user()->name }}</h3>

        <!-- Statistiques -->
        <div class="stats flex gap-4 my-4">
            <div class="card green">En attente : {{ $stats['pending'] }}</div>
            <div class="card blue">En cours : {{ $stats['in_progress'] }}</div>
            <div class="card yellow">Terminées : {{ $stats['completed'] }}</div>
        </div>

        <!-- Tableau des tâches -->
        <div class="task-table mt-6">
            <h3>Mes tâches</h3>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">Ajouter une tâche</a>

            <table class="table-auto w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2">Titre</th>
                        <th class="border px-4 py-2">Statut</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td class="border px-4 py-2">{{ $task->title }}</td>
                            <td class="border px-4 py-2">{{ $task->status }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('tasks.show', $task->id) }}" class="text-blue-500">Voir</a> |
                                <a href="{{ route('tasks.edit', $task->id) }}" class="text-green-500">Modifier</a> |
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">Aucune tâche enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>