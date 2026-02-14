# TODO - Correction des bugs de l'application Task

## Étapes à compléter:

- [ ] 1. Corriger la méthode `index()` dans TaskController.php
  - [ ] Changer `view('dashboard')` en `view('tasks.index')`
  - [ ] Changer `Task::all()` en `Auth::user()->tasks()->paginate(10)`

- [ ] 2. Corriger le layout dans index.blade.php
  - [ ] Changer `<x-app-layout>` en `@extends('layouts.app')` avec `@section('content')`

- [ ] 3. Tester l'application
