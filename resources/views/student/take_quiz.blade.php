@extends('layouts.app')

@section('title', 'Passer le quiz')

@section('content')
<div class="space-y-6">
    <div class="card p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Quiz</p>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $quiz->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">Module {{ $quiz->module }} · Groupe {{ $quiz->group }}</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-center">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Durée</p>
                    <p class="text-lg font-semibold">{{ $quiz->duration }} min</p>
                </div>
                <div class="rounded-xl border border-cyan-200 bg-cyan-50 px-4 py-3 text-center" data-quiz-timer data-duration="{{ $quiz->duration }}">
                    <p class="text-xs uppercase tracking-wide text-cyan-700">Temps restant</p>
                    <p class="text-lg font-semibold text-cyan-700" data-quiz-timer-display>--:--</p>
                </div>
            </div>
        </div>
    </div>

    @if($quiz->questions->isEmpty())
        <div class="card p-6">
            <p class="text-sm text-slate-500">Ce quiz ne contient aucune question pour le moment.</p>
        </div>
    @else
        <form action="{{ route('student.quizzes.submit', $quiz) }}" method="POST" class="space-y-6" data-quiz-form>
            @csrf
            @foreach($quiz->questions as $index => $question)
                <div class="card p-6">
                    <p class="text-sm font-semibold text-slate-500">Question {{ $index + 1 }}</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $question->question }}</p>
                    <div class="mt-4 space-y-3">
                        @foreach($question->answers as $option)
                            <label class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 hover:border-cyan-300">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="h-4 w-4 text-cyan-600">
                                <span>{{ $option->answer }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="text-xs text-slate-500">Votre quiz sera automatiquement soumis à la fin du temps.</p>
                <button type="submit" class="btn btn-primary">Soumettre le quiz</button>
            </div>
        </form>
    @endif
</div>
@endsection
