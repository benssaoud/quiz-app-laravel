@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
    <section class="space-y-6">
        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600 shadow-sm">
            Plateforme Quiz & QCM
        </span>
        <h1 class="text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
            Créez, gérez et passez vos quiz en toute simplicité.
        </h1>
        <p class="text-base text-slate-600 sm:text-lg">
            Une expérience pensée pour les professeurs et les étudiants : création rapide des questions,
            suivi des résultats, passage chronométré et corrections détaillées.
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="btn btn-primary">Commencer maintenant</a>
            <a href="{{ route('login') }}" class="btn btn-outline">J'ai déjà un compte</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="card p-4">
                <p class="text-sm font-semibold text-slate-900">Création guidée</p>
                <p class="text-xs text-slate-500">Ajoutez vos questions et réponses en quelques clics.</p>
            </div>
            <div class="card p-4">
                <p class="text-sm font-semibold text-slate-900">Passage chronométré</p>
                <p class="text-xs text-slate-500">Un timer clair pour chaque quiz.</p>
            </div>
            <div class="card p-4">
                <p class="text-sm font-semibold text-slate-900">Résultats instantanés</p>
                <p class="text-xs text-slate-500">Scores et corrections visibles immédiatement.</p>
            </div>
        </div>
    </section>
    <aside class="card p-6">
        <div class="space-y-4">
            <div class="rounded-2xl bg-slate-900 px-5 py-4 text-white">
                <p class="text-xs uppercase tracking-wide text-slate-300">Exemple</p>
                <h3 class="text-lg font-semibold">QCM Algèbre - Groupe B</h3>
                <p class="text-sm text-slate-300">Durée : 20 min · Module Mathématiques</p>
            </div>
            <div class="grid gap-3">
                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold">Questions</p>
                        <p class="text-xs text-slate-500">12 questions ciblées</p>
                    </div>
                    <span class="text-lg font-semibold text-slate-900">12</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold">Score moyen</p>
                        <p class="text-xs text-slate-500">Dernière session</p>
                    </div>
                    <span class="text-lg font-semibold text-cyan-600">78%</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold">Tentatives</p>
                        <p class="text-xs text-slate-500">Étudiants inscrits</p>
                    </div>
                    <span class="text-lg font-semibold text-slate-900">24</span>
                </div>
            </div>
        </div>
    </aside>
</div>
@endsection
