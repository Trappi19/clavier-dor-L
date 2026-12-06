<x-layout title="Accueil">
    <h1 class="text-2xl font-bold sm:text-3xl">Salut {{ auth()->user()->name }} 👋</h1>
    <p class="mt-1 text-slate-400">Prêt à décrocher le Clavier d'Or ?</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <a href="{{ route('games.create') }}" class="card group block transition hover:border-gold-400">
            <div class="text-3xl">🎮</div>
            <h2 class="mt-3 text-lg font-semibold group-hover:text-gold-400">Nouvelle partie</h2>
            <p class="mt-1 text-sm text-slate-400">Choisis ton pseudo et ton rôle.</p>
        </a>

        @if ($lastGame)
            <a href="{{ route('games.show', $lastGame) }}" class="card group block transition hover:border-gold-400">
                <div class="text-3xl">▶️</div>
                <h2 class="mt-3 text-lg font-semibold group-hover:text-gold-400">Reprendre</h2>
                <p class="mt-1 text-sm text-slate-400">
                    {{ $lastGame->player_name }} · Thème {{ $lastGame->current_theme }}/5 · {{ $lastGame->total_score }} pts
                </p>
            </a>
        @else
            <a href="{{ route('rules') }}" class="card group block transition hover:border-gold-400">
                <div class="text-3xl">📜</div>
                <h2 class="mt-3 text-lg font-semibold group-hover:text-gold-400">Règles du jeu</h2>
                <p class="mt-1 text-sm text-slate-400">Points, boss et rôles.</p>
            </a>
        @endif

        <a href="{{ route('games.index') }}" class="card group block transition hover:border-gold-400">
            <div class="text-3xl">🗂️</div>
            <h2 class="mt-3 text-lg font-semibold group-hover:text-gold-400">Mes parties</h2>
            <p class="mt-1 text-sm text-slate-400">{{ $inProgressCount }} en cours · historique des scores</p>
        </a>

        <div class="card">
            <div class="text-3xl">🏆</div>
            <h2 class="mt-3 text-lg font-semibold">Meilleur score</h2>
            <p class="mt-1 text-2xl font-bold text-gold-400">{{ $bestScore ?? '—' }} <span class="text-sm font-normal text-slate-400">pts</span></p>
        </div>
    </div>
</x-layout>
