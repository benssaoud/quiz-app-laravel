<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QuizApp')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-cyan-50 to-amber-50 font-sans">
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900 text-white">
                    Q
                </span>
                <div>
                    <a href="{{ route('home') }}" class="text-lg font-semibold text-slate-900">QuizApp</a>
                    <p class="text-xs text-slate-500">Création & passage de QCM</p>
                </div>
            </div>
            <nav class="flex items-center gap-3 text-sm">
                @auth
                    <span class="hidden text-slate-600 sm:inline">Bonjour, {{ auth()->user()->name }}</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        {{ auth()->user()->role }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 animate-fade-up">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
