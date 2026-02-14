@extends('layouts.app')
@section('content')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Toutes mes tâches') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <ul>
                        @forelse($tasks as $task)
                            <li>
                                <a href="{{ route('tasks.show', $task->id) }}">
                                    {{ $task->title }} - {{ $task->status }}
                                </a>
                            </li>
                        @empty
                            <li>Aucune tâche enregistrée.</li>
                        @endforelse
                    </ul>

                    {{ $tasks->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
