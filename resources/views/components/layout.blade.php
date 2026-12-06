@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#020617">
    <title>{{ $title ? $title.' · ' : '' }}Clavier d'Or</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-950 font-sans text-slate-100 antialiased">
    <header class="sticky top-0 z-20 border-b border-slate-800 bg-slate-950/90 backdrop-blur">
        <nav class="mx-auto flex max-w-4xl items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight">
                <span class="grid size-8 place-items-center rounded-lg bg-gold-400 text-sm text-slate-950">⌨</span>
                <span>Clavier <span class="text-gold-400">d'Or</span></span>
            </a>

            @auth
                {{-- Menu desktop --}}
                <div class="hidden items-center gap-1 text-sm sm:flex">
                    <a href="{{ route('games.create') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Jouer</a>
                    <a href="{{ route('games.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Mes parties</a>
                    <a href="{{ route('rules') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Règles</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg px-3 py-2 text-slate-400 hover:bg-slate-800 hover:text-slate-100">Déconnexion</button>
                    </form>
                </div>

                {{-- Menu mobile --}}
                <details class="relative sm:hidden">
                    <summary class="list-none rounded-lg border border-slate-700 px-3 py-2 text-sm">Menu ☰</summary>
                    <div class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-xl">
                        <a href="{{ route('games.create') }}" class="block px-4 py-3 hover:bg-slate-800">Jouer</a>
                        <a href="{{ route('games.index') }}" class="block px-4 py-3 hover:bg-slate-800">Mes parties</a>
                        <a href="{{ route('rules') }}" class="block px-4 py-3 hover:bg-slate-800">Règles</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="block w-full px-4 py-3 text-left text-slate-400 hover:bg-slate-800">Déconnexion</button>
                        </form>
                    </div>
                </details>
            @else
                <div class="flex items-center gap-1 text-sm">
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Connexion</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-gold-400 px-3 py-2 font-semibold text-slate-950 hover:bg-gold-300">Inscription</a>
                </div>
            @endauth
        </nav>
    </header>

    <main class="mx-auto w-full max-w-4xl px-4 py-6 sm:py-10">
        @if (session('status'))
            <div class="mb-5 rounded-xl border border-emerald-800 bg-emerald-950/50 px-4 py-3 text-sm text-emerald-300">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-800 bg-red-950/50 px-4 py-3 text-sm text-red-300">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
