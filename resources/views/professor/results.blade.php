@extends('layouts.app')

@section('title', 'Résultats du quiz')

@section('content')
<div class="space-y-6">
    <div class="card p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Résultats</p>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $quiz->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">Module {{ $quiz->module }} · Groupe {{ $quiz->group }}</p>
            </div>
            <div class="rounded-2xl bg-slate-900 px-6 py-4 text-center text-white">
                <p class="text-xs uppercase tracking-wide text-slate-300">Score moyen</p>
                <p class="mt-2 text-3xl font-semibold">{{ $averageScore }}%</p>
                <p class="text-xs text-slate-300">{{ $results->count() }} tentatives</p>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="text-xl font-semibold text-slate-900">Historique des tentatives</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Score</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $result)
                        <tr class="hover:bg-slate-50">
                            <td>{{ $result->user?->name ?? 'Étudiant' }}</td>
                            <td>{{ $result->score }}%</td>
                            <td>{{ $result->updated_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-sm text-slate-500">
                                Aucun resultat disponible pour ce quiz.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('professor.dashboard') }}" class="btn btn-outline">Retour au dashboard</a>
    </div>
</div>
@endsection
