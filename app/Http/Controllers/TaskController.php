<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function dashboard()
{
    $tasks = Task::all();

    $stats = [
        'pending' => Task::where('status', 'pending')->count(),
        'in_progress' => Task::where('status', 'in_progress')->count(),
        'completed' => Task::where('status', 'completed')->count(),
    ];

    return view('dashboard', compact('tasks', 'stats'));
}
  public function index()
{
    $tasks = Auth::user()->tasks()->paginate(10); // ou Task::paginate(10)

    $stats = [
        'pending' => Task::where('status', 'pending')->count(),
        'in_progress' => Task::where('status', 'in_progress')->count(),
        'completed' => Task::where('status', 'completed')->count(),
    ];

    return view('tasks.index', compact('tasks', 'stats'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date|after_or_equal:today',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être : en attente, en cours ou terminé.',
            'priority.required' => 'La priorité est obligatoire.',
            'priority.in' => 'La priorité doit être : basse, moyenne ou haute.',
            'due_date.after_or_equal' => 'La date d\'échéance doit être aujourd\'hui ou une date future.',
            'user_id' => 'auth()->id()', // associer l’utilisateur


        ]);

        // Créer la tâche
        Auth::user()->tasks()->create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Tâche créée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        // Vérifier que la tâche appartient à l'utilisateur connecté
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        // Vérifier que la tâche appartient à l'utilisateur connecté
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        // Vérifier que la tâche appartient à l'utilisateur connecté
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être : en attente, en cours ou terminé.',
            'priority.required' => 'La priorité est obligatoire.',
            'priority.in' => 'La priorité doit être : basse, moyenne ou haute.',
        ]);

        // Mettre à jour la tâche
        $task->update($validated);

        return redirect()->route('tasks.show', $task->id)
            ->with('success', 'Tâche mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        // Vérifier que la tâche appartient à l'utilisateur connecté
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tâche supprimée avec succès !');
    }
}
