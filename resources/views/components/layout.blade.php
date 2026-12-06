@props(['title' => null, 'full' => false])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>{{ $title ? $title.' · ' : '' }}Clavier d'Or</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-white font-sans text-black antialiased">
    <header class="sticky top-0 z-20 border-b border-black bg-white">
        <nav class="flex h-16 items-stretch sm:h-20">
            <a href="{{ route('home') }}" class="flex items-center px-4 font-display text-xl font-semibold tracking-tight sm:px-6 sm:text-2xl">
                clavier d'or<span class="text-brand">.</span>
            </a>

            <div class="ml-auto flex items-stretch">
                @auth
                    <a href="{{ route('games.create') }}" class="hidden items-center border-l border-black px-6 hover:bg-black hover:text-white md:flex">Jouer</a>
                    <a href="{{ route('games.index') }}" class="hidden items-center border-l border-black px-6 hover:bg-black hover:text-white md:flex">Mes parties</a>
                    <a href="{{ route('podium') }}" class="hidden items-center border-l border-black px-6 hover:bg-black hover:text-white md:flex">Podium</a>
                    <a href="{{ route('rules') }}" class="hidden items-center border-l border-black px-6 hover:bg-black hover:text-white md:flex">Règles</a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:flex">
                        @csrf
                        <button class="flex cursor-pointer items-center border-l border-black px-6 text-black/60 hover:bg-black hover:text-white">Déconnexion</button>
                    </form>

                    {{-- Menu mobile --}}
                    <details class="group relative flex md:hidden">
                        <summary class="flex cursor-pointer list-none items-center gap-2 border-l border-black px-5">
                            <span class="group-open:hidden">Menu</span><span class="hidden group-open:inline">Fermer</span>
                        </summary>
                        <div class="fixed inset-x-0 top-16 border-b border-black bg-white">
                            <a href="{{ route('games.create') }}" class="flex items-center justify-between border-b border-black px-4 py-5 font-display text-lg">Jouer <x-arrow /></a>
                            <a href="{{ route('games.index') }}" class="flex items-center justify-between border-b border-black px-4 py-5 font-display text-lg">Mes parties <x-arrow /></a>
                            <a href="{{ route('podium') }}" class="flex items-center justify-between border-b border-black px-4 py-5 font-display text-lg">Podium <x-arrow /></a>
                            <a href="{{ route('rules') }}" class="flex items-center justify-between border-b border-black px-4 py-5 font-display text-lg">Règles <x-arrow /></a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full px-4 py-5 text-left text-black/60">Déconnexion</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="flex items-center border-l border-black px-4 hover:bg-black hover:text-white sm:px-6">Connexion</a>
                    <a href="{{ route('register') }}" class="flex items-center border-l border-black bg-brand px-4 hover:bg-black hover:text-white sm:px-6">Inscription</a>
                @endauth
            </div>
        </nav>
    </header>

    @if (session('status') || session('error'))
        <div @class([
            'border-b border-black px-4 py-3 text-sm font-medium sm:px-6',
            'bg-lime' => session('status'),
            'bg-coral' => session('error'),
        ])>
            {{ session('status') ?? session('error') }}
        </div>
    @endif

    <main @class(['flex-1', 'mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 sm:py-12' => ! $full])>
        {{ $slot }}
    </main>
</body>
</html>
