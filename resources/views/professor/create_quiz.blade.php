@extends('layouts.app')

@section('title', 'Créer un quiz')

@section('content')
<div class="space-y-6">
    <div class="card p-6">
        <h1 class="text-2xl font-semibold text-slate-900">Créer un quiz</h1>
        <p class="mt-1 text-sm text-slate-500">Renseignez les informations générales puis ajoutez les questions.</p>
    </div>

    <form action="{{ route('professor.quizzes.store') }}" method="POST" class="space-y-6" data-quiz-builder>
        @csrf
        <div class="card p-6">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="label">Titre du quiz</label>
                    <input type="text" name="title" required class="input" placeholder="Ex: QCM Algorithmique">
                </div>
                <div>
                    <label class="label">Durée (minutes)</label>
                    <input type="number" name="duration" min="1" max="240" required class="input" placeholder="20">
                </div>
                <div>
                    <label class="label">Module</label>
                    <input type="text" name="module" required class="input" placeholder="Ex: Mathématiques">
                </div>
                <div>
                    <label class="label">Groupe</label>
                    <input type="text" name="group" required class="input" placeholder="Ex: Groupe A">
                </div>
            </div>
        </div>

        <div class="card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Questions</h2>
                    <p class="text-xs text-slate-500">3 à 4 réponses par question.</p>
                </div>
                <button type="button" class="btn btn-outline" data-add-question>Ajouter une question</button>
            </div>
            <div class="space-y-4" data-questions-container></div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('professor.dashboard') }}" class="btn btn-outline">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer le quiz</button>
        </div>
    </form>
</div>

<template id="question-template">
    <div class="card p-6 space-y-4" data-question>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Question <span data-question-number></span></p>
                <p class="text-sm text-slate-400">Choisissez la bonne réponse.</p>
            </div>
            <button type="button" class="btn btn-outline" data-remove-question>Supprimer</button>
        </div>
        <div>
            <label class="label">Énoncé</label>
            <textarea name="questions[__INDEX__][text]" rows="3" required class="input" placeholder="Écrivez l'énoncé"></textarea>
        </div>
        <div class="space-y-3" data-answers>
            <div class="flex flex-wrap items-center gap-3" data-answer>
                <input type="radio" name="questions[__INDEX__][correct]" value="0" required class="h-4 w-4 text-cyan-600">
                <input type="text" name="questions[__INDEX__][answers][0][text]" required class="input" placeholder="Réponse A">
                <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
            </div>
            <div class="flex flex-wrap items-center gap-3" data-answer>
                <input type="radio" name="questions[__INDEX__][correct]" value="1" class="h-4 w-4 text-cyan-600">
                <input type="text" name="questions[__INDEX__][answers][1][text]" required class="input" placeholder="Réponse B">
                <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
            </div>
            <div class="flex flex-wrap items-center gap-3" data-answer>
                <input type="radio" name="questions[__INDEX__][correct]" value="2" class="h-4 w-4 text-cyan-600">
                <input type="text" name="questions[__INDEX__][answers][2][text]" required class="input" placeholder="Réponse C">
                <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
            </div>
        </div>
        <button type="button" class="btn btn-outline" data-add-answer>Ajouter un choix</button>
    </div>
</template>

<template id="answer-template">
    <div class="flex flex-wrap items-center gap-3" data-answer>
        <input type="radio" name="questions[__INDEX__][correct]" value="__A_INDEX__" class="h-4 w-4 text-cyan-600">
        <input type="text" name="questions[__INDEX__][answers][__A_INDEX__][text]" required class="input" placeholder="Réponse D">
        <button type="button" class="btn btn-outline text-xs" data-remove-answer>Retirer</button>
    </div>
</template>
@endsection
