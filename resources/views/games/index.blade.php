<x-layout title="Mes parties">
    <div class="flex items-center justify-between gap-3">
        <h1 class="text-2xl font-bold sm:text-3xl">Mes parties</h1>
        <a href="{{ route('games.create') }}" class="btn-primary py-2!">+ Nouvelle</a>
    </div>

    <h2 class="mb-3 mt-8 text-lg font-semibold">En cours</h2>
    @forelse ($inProgress as $game)
        <div class="card mb-3 flex flex-col gap-3 p-4! sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="font-semibold">{{ $game->player_name }} <span class="font-normal text-slate-400">· {{ $game->role?->name }}</span></p>
                <p class="text-sm text-slate-400">
                    Thème {{ $game->current_theme }}/5 · Question {{ $game->currentQuestionNumber() }}/20 ·
                    <span class="text-gold-400">{{ $game->total_score }} pts</span> · {{ $game->updated_at->diffForHumans() }}
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('games.show', $game) }}" class="btn-primary flex-1 py-2!">Reprendre</a>
                <form method="POST" action="{{ route('games.destroy', $game) }}" onsubmit="return confirm('Supprimer cette partie ?')">
                    @csrf @method('DELETE')
                    <button class="btn-danger py-2!" title="Supprimer">🗑</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-slate-400">Aucune partie en cours.</p>
    @endforelse

    <h2 class="mb-3 mt-8 text-lg font-semibold">Historique</h2>
    @forelse ($finished as $game)
        <a href="{{ route('games.results', $game) }}" class="card mb-3 flex items-center justify-between gap-3 p-4! transition hover:border-gold-400">
            <div>
                <p class="font-semibold">{{ $game->player_name }} <span class="font-normal text-slate-400">· {{ $game->role?->name }}</span></p>
                <p class="text-sm text-slate-400">{{ $game->finished_at?->format('d/m/Y H:i') }}</p>
            </div>
            <span class="text-xl font-bold text-gold-400">{{ $game->total_score }} <span class="text-sm font-normal text-slate-400">pts</span></span>
        </a>
    @empty
        <p class="text-slate-400">Aucune partie terminée pour l'instant.</p>
    @endforelse

    <div class="mt-4">{{ $finished->links() }}</div>
</x-layout>
