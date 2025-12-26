@extends('layouts.app')

@section('title', 'Dashboard Professeur')

@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Dashboard Professeur</h1>
            <p class="text-sm text-slate-500">Créez et suivez vos quiz.</p>
        </div>
        <a href="{{ route('professor.quizzes.create') }}" class="btn btn-primary">Créer un quiz</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Quiz créés</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $totalQuizzes }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Tentatives</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $totalResults }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Score moyen</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $averageScore }}%</p>
        </div>
    </div>

    <section class="card p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-900">Mes quiz</h2>
            <span class="text-xs text-slate-500">Gérez vos évaluations</span>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Module</th>
                        <th>Groupe</th>
                        <th>Durée</th>
                        <th>Questions</th>
                        <th>Tentatives</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quizzes as $quiz)
                        <tr class="hover:bg-slate-50">
                            <td>{{ $quiz->title }}</td>
                            <td>{{ $quiz->module }}</td>
                            <td>{{ $quiz->group }}</td>
                            <td>{{ $quiz->duration }} min</td>
                            <td>{{ $quiz->questions_count }}</td>
                            <td>{{ $quiz->results_count }}</td>
                            <td class="text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('professor.quizzes.results', $quiz) }}" class="btn btn-outline">Résultats</a>
                                    <a href="{{ route('professor.quizzes.edit', $quiz) }}" class="btn btn-outline">Modifier</a>
                                    <form action="{{ route('professor.quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Supprimer ce quiz ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-sm text-slate-500">
                                Aucun quiz créé pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
