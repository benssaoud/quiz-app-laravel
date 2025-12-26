@extends('layouts.app')

@section('title', 'Modifier le quiz')

@section('content')
<div class="space-y-6">
    <div class="card p-6">
        <h1 class="text-2xl font-semibold text-slate-900">Modifier le quiz</h1>
        <p class="mt-1 text-sm text-slate-500">Mettez a jour les informations et les questions.</p>
    </div>

    <form action="{{ route('professor.quizzes.update', $quiz) }}" method="POST" class="space-y-6" data-quiz-builder>
        @csrf
        @method('PUT')

        <div class="card p-6">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="label">Titre du quiz</label>
                    <input type="text" name="title" required class="input" value="{{ old('title', $quiz->title) }}">
                </div>
                <div>
                    <label class="label">Duree (minutes)</label>
                    <input type="number" name="duration" min="1" max="240" required class="input" value="{{ old('duration', $quiz->duration) }}">
                </div>
                <div>
                    <label class="label">Module</label>
                    <input type="text" name="module" required class="input" value="{{ old('module', $quiz->module) }}">
                </div>
                <div>
                    <label class="label">Groupe</label>
                    <input type="text" name="group" required class="input" value="{{ old('group', $quiz->group) }}">
                </div>
            </div>
        </div>

        <div class="card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Questions</h2>
                    <p class="text-xs text-slate-500">3 a 4 reponses par question.</p>
                </div>
                <button type="button" class="btn btn-outline" data-add-question>Ajouter une question</button>
            </div>
            <div class="space-y-4" data-questions-container>
                @foreach($quiz->questions as $qIndex => $question)
                    <div class="card p-6 space-y-4" data-question data-question-index="{{ $qIndex }}">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-500">Question <span data-question-number>{{ $qIndex + 1 }}</span></p>
                                <p class="text-sm text-slate-400">Choisissez la bonne reponse.</p>
                            </div>
                            <button type="button" class="btn btn-outline" data-remove-question>Supprimer</button>
                        </div>
                        <div>
                            <label class="label">Enonce</label>
                            <textarea name="questions[{{ $qIndex }}][text]" rows="3" required class="input">{{ old("questions.$qIndex.text", $question->question) }}</textarea>
                        </div>
                        <div class="space-y-3" data-answers>
                            @foreach($question->answers as $aIndex => $answer)
                                <div class="flex flex-wrap items-center gap-3" data-answer>
                                    <input type="radio" name="questions[{{ $qIndex }}][correct]" value="{{ $aIndex }}" class="h-4 w-4 text-cyan-600" {{ $answer->is_correct ? 'checked' : '' }}>
                                    <input type="text" name="questions[{{ $qIndex }}][answers][{{ $aIndex }}][text]" required class="input" value="{{ old("questions.$qIndex.answers.$aIndex.text", $answer->answer) }}">
                                    <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline" data-add-answer>Ajouter un choix</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('professor.dashboard') }}" class="btn btn-outline">Annuler</a>
            <button type="submit" class="btn btn-primary">Mettre a jour</button>
        </div>
    </form>
</div>

<template id="question-template">
    <div class="card p-6 space-y-4" data-question>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Question <span data-question-number></span></p>
                <p class="text-sm text-slate-400">Choisissez la bonne reponse.</p>
            </div>
            <button type="button" class="btn btn-outline" data-remove-question>Supprimer</button>
        </div>
        <div>
            <label class="label">Enonce</label>
            <textarea name="questions[__INDEX__][text]" rows="3" required class="input" placeholder="Ecrivez l'enonce"></textarea>
        </div>
        <div class="space-y-3" data-answers>
            <div class="flex flex-wrap items-center gap-3" data-answer>
                <input type="radio" name="questions[__INDEX__][correct]" value="0" required class="h-4 w-4 text-cyan-600">
                <input type="text" name="questions[__INDEX__][answers][0][text]" required class="input" placeholder="Reponse A">
                <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
            </div>
            <div class="flex flex-wrap items-center gap-3" data-answer>
                <input type="radio" name="questions[__INDEX__][correct]" value="1" class="h-4 w-4 text-cyan-600">
                <input type="text" name="questions[__INDEX__][answers][1][text]" required class="input" placeholder="Reponse B">
                <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
            </div>
            <div class="flex flex-wrap items-center gap-3" data-answer>
                <input type="radio" name="questions[__INDEX__][correct]" value="2" class="h-4 w-4 text-cyan-600">
                <input type="text" name="questions[__INDEX__][answers][2][text]" required class="input" placeholder="Reponse C">
                <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
            </div>
        </div>
        <button type="button" class="btn btn-outline" data-add-answer>Ajouter un choix</button>
    </div>
</template>

<template id="answer-template">
    <div class="flex flex-wrap items-center gap-3" data-answer>
        <input type="radio" name="questions[__INDEX__][correct]" value="__A_INDEX__" class="h-4 w-4 text-cyan-600">
        <input type="text" name="questions[__INDEX__][answers][__A_INDEX__][text]" required class="input" placeholder="Reponse D">
        <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
    </div>
</template>
@endsection
