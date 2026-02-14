@extends('layouts.app')

@section('title', 'Créer une Tâche')
@section('page-title', 'Créer une Tâche')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tâches</a></li>
<li class="breadcrumb-item active">Créer</li>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="ti ti-plus me-2"></i>Nouvelle Tâche
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Titre de la tâche <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title') }}" 
                               placeholder="Ex: Finaliser le rapport mensuel"
                               required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="5" 
                                  placeholder="Décrivez la tâche en détail...">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                                        En attente
                                    </option>
                                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>
                                        En cours
                                    </option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                        Terminée
                                    </option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="priority" class="form-label fw-semibold">Priorité <span class="text-danger">*</span></label>
                                <select class="form-select @error('priority') is-invalid @enderror" 
                                        id="priority" 
                                        name="priority" 
                                        required>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>
                                        🟢 Basse
                                    </option>
                                    <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                        🟡 Moyenne
                                    </option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>
                                        🔴 Haute
                                    </option>
                                </select>
                                @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="due_date" class="form-label fw-semibold">Date d'échéance</label>
                        <input type="date" 
                               class="form-control @error('due_date') is-invalid @enderror" 
                               id="due_date" 
                               name="due_date" 
                               value="{{ old('due_date') }}"
                               min="{{ date('Y-m-d') }}">
                        @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Optionnel - Définissez une date limite pour cette tâche</small>
                    </div>

                    <div class="border-top pt-3 mt-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Créer la tâche
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-soft-secondary">
                                <i class="ti ti-x me-1"></i> Annuler
                            </a>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card border-2 border-primary">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="ti ti-bulb text-warning me-2"></i>Conseils pour créer une bonne tâche
                </h5>
                <ul class="mb-0">
                    <li>Utilisez un titre clair et concis</li>
                    <li>Ajoutez des détails dans la description pour plus de contexte</li>
                    <li>Définissez une priorité appropriée pour mieux organiser votre travail</li>
                    <li>Fixez une date d'échéance pour les tâches urgentes</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- <script>
    // Auto-focus on title input
    document.getElementById('title').focus();
</script> --}}
@endpush
