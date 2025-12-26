{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-8">
        <h2 class="text-2xl font-semibold text-slate-900">Créer un compte</h2>
        <p class="mt-2 text-sm text-slate-500">Choisissez votre rôle pour adapter l'espace.</p>

        <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label class="label">Nom complet</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="input">
            </div>

            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="input">
            </div>

            <div>
                <label class="label">Mot de passe</label>
                <input type="password" name="password" required
                    class="input">
            </div>

            <div>
                <label class="label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" required
                    class="input">
            </div>

            <div>
                <label class="label">Rôle</label>
                <select name="role" required class="input" data-role-select>
                    <option value="">-- Choisir un rôle --</option>
                    <option value="student" {{ old('role')=='student' ? 'selected' : '' }}>Étudiant</option>
                    <option value="professor" {{ old('role')=='professor' ? 'selected' : '' }}>Professeur</option>
                    <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div data-student-fields class="space-y-4">
                <div>
                    <label class="label">Module</label>
                    <input type="text" name="module" value="{{ old('module') }}" class="input">
                </div>
                <div>
                    <label class="label">Groupe</label>
                    <input type="text" name="group" value="{{ old('group') }}" class="input">
                </div>
                <p class="text-xs text-slate-500">Les quiz visibles seront filtrés par module et groupe.</p>
            </div>

            <button type="submit" class="btn btn-primary w-full">S'inscrire</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="font-semibold text-cyan-600 hover:text-cyan-500">Se connecter</a>
        </p>
    </div>
</div>
@endsection
