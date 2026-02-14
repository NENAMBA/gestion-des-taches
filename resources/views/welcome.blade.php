<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Task</title>
</head>
<body>
    <h1> Bienvenue dans l'application de gestion des Taches</h1>
    <p><a href="{{ route('tasks.index') }}">Mes Taches</a></p>
    <p><a href="{{ route('tasks.create') }}">Enregistrer une tache</a></p>
    
    {{-- <p><a href="{{ route('tasks.edit', $task) }}">Modifier une tâche</a></p> --}}

    {{-- <p><a href="{{ route('tasks.edit',$task) }}">Modifier une tache</a></p> --}}

    
</body>
</html>