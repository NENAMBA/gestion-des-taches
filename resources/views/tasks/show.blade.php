@extends('layouts.app')

@section('content')
    <h1>{{ $task->title }}</h1>

    <p>{{ $task->description }}</p>
    <p>Statut : {{ $task->status }}</p>
    <p>Priorité : {{ $task->priority }}</p>
    <p>Échéance : {{ $task->due_date }}</p>

    <a href="{{ route('tasks.edit', $task->id) }}">Modifier</a>

    <form method="POST" action="{{ route('tasks.destroy', $task->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>
@endsection