@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-semibold text-slate-900">Dashboard Admin</h1>
        <p class="text-sm text-slate-500">Vue globale des utilisateurs et des quiz.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Étudiants</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $studentsCount }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Professeurs</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $professorsCount }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wide text-slate-500">Quiz</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $quizzesCount }}</p>
        </div>
    </div>

    <section class="card p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-900">Derniers quiz</h2>
            <span class="text-xs text-slate-500">Les derniers contenus publies</span>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Professeur</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestQuizzes as $quiz)
                        <tr class="hover:bg-slate-50">
                            <td>{{ $quiz->title }}</td>
                            <td>{{ $quiz->professor?->name ?? '-' }}</td>
                            <td>{{ $quiz->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-sm text-slate-500">
                                Aucun quiz disponible.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
