@extends('layouts.app')

@section('title', 'Résultats')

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
                <p class="text-xs uppercase tracking-wide text-slate-300">Score final</p>
                <p class="mt-2 text-3xl font-semibold">{{ $score }}%</p>
                <p class="text-xs text-slate-300">{{ $correctCount }} / {{ $totalQuestions }} bonnes réponses</p>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="text-xl font-semibold text-slate-900">Corrections</h2>
        <div class="mt-4 space-y-4">
            @forelse($details as $detail)
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-sm font-semibold text-slate-700">{{ $detail['question']->question }}</p>
                    <div class="mt-3 space-y-2 text-sm">
                        <p>
                            <span class="font-semibold">Votre réponse :</span>
                            <span class="{{ $detail['selected'] && $detail['correct'] && $detail['selected']->id === $detail['correct']->id ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $detail['selected']?->answer ?? 'Aucune réponse' }}
                            </span>
                        </p>
                        <p>
                            <span class="font-semibold">Bonne réponse :</span>
                            <span class="text-emerald-600">{{ $detail['correct']?->answer ?? '-' }}</span>
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucune question disponible pour ce quiz.</p>
            @endforelse
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('student.dashboard') }}" class="btn btn-outline">Retour au dashboard</a>
    </div>
</div>
@endsection
