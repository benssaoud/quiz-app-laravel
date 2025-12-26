@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-8">
        <h2 class="text-2xl font-semibold text-slate-900">Se connecter</h2>
        <p class="mt-2 text-sm text-slate-500">Accédez à votre tableau de bord.</p>
        <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input">
            </div>
            <div>
                <label class="label">Mot de passe</label>
                <input type="password" name="password" required class="input">
            </div>
            <button type="submit" class="btn btn-primary w-full">Se connecter</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-600">
            Pas encore inscrit ? <a href="{{ route('register') }}" class="font-semibold text-cyan-600 hover:text-cyan-500">Créer un compte</a>
        </p>
    </div>
</div>
@endsection
