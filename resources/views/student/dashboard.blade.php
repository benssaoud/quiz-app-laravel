@extends('layouts.app')

@section('title', 'Dashboard Étudiant')

@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Dashboard Étudiant</h1>
            <p class="text-sm text-slate-500">
                Module : {{ $moduleLabel ?? 'Non renseigné' }} · Groupe : {{ $groupLabel ?? 'Non renseigné' }}
            </p>
        </div>
        <div class="flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600 shadow-sm">
            Score moyen {{ $averageScore }}%
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Quiz disponibles</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $availableQuizzesCount }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Quiz terminés</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $completedQuizzesCount }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Progression</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">
                {{ $availableQuizzesCount + $completedQuizzesCount > 0 ? round(($completedQuizzesCount / ($availableQuizzesCount + $completedQuizzesCount)) * 100) : 0 }}%
            </p>
        </div>
    </div>

    <section class="card p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-900">Quiz disponibles</h2>
            <span class="text-xs text-slate-500">Sélectionnez un quiz pour démarrer</span>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Module</th>
                        <th>Groupe</th>
                        <th>Durée</th>
                        <th>Professeur</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($availableQuizzes as $quiz)
                        <tr class="hover:bg-slate-50">
                            <td>{{ $quiz->title }}</td>
                            <td>{{ $quiz->module }}</td>
                            <td>{{ $quiz->group }}</td>
                            <td>{{ $quiz->duration }} min</td>
                            <td>{{ $quiz->professor?->name ?? '-' }}</td>
                            <td class="text-right">
                                <a href="{{ route('student.quizzes.take', $quiz) }}" class="btn btn-accent">Passer</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-sm text-slate-500">
                                Aucun quiz disponible pour votre module/groupe.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-900">Quiz terminés</h2>
            <span class="text-xs text-slate-500">Historique de vos résultats</span>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Score</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($completedQuizzes as $quiz)
                        <tr class="hover:bg-slate-50">
                            <td>{{ $quiz->title }}</td>
                            <td>{{ $quiz->results->first()?->score ?? 0 }}%</td>
                            <td>{{ $quiz->results->first()?->updated_at?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-sm text-slate-500">
                                Aucun quiz terminé pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
