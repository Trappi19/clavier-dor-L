<x-layout title="Mes parties" :full="true">
    <section class="flex flex-wrap items-end justify-between gap-6 border-b border-black p-6 sm:p-10">
        <h1 class="font-display text-4xl font-medium sm:text-6xl">Mes parties</h1>
        <a href="{{ route('games.create') }}" class="btn-primary w-full sm:w-64">Nouvelle partie <x-arrow /></a>
    </section>

    <h2 class="border-b border-black bg-lime px-6 py-3 text-xs font-medium uppercase tracking-widest sm:px-10">En cours · {{ $inProgress->count() }}</h2>
    @forelse ($inProgress as $game)
        <div class="grid items-stretch border-b border-black sm:grid-cols-[1fr_auto_auto]">
            <div class="px-6 py-5 sm:px-10">
                <p class="font-display text-lg font-medium">{{ $game->player_name }}</p>
                <p class="mt-1 text-sm text-black/60">
                    {{ $game->role?->name }} · Thème {{ $game->current_theme }}/5 · Question {{ $game->currentQuestionNumber() }}/20 ·
                    {{ $game->total_score }} pts · {{ $game->updated_at->diffForHumans() }}
                </p>
            </div>
            <a href="{{ route('games.show', $game) }}" class="flex items-center justify-between gap-6 border-t border-black px-6 py-4 font-medium hover:bg-black hover:text-white sm:border-t-0 sm:border-l">
                Reprendre <x-arrow />
            </a>
            <form method="POST" action="{{ route('games.destroy', $game) }}" onsubmit="return confirm('Supprimer cette partie ?')" class="flex">
                @csrf @method('DELETE')
                <button class="flex w-full cursor-pointer items-center justify-between gap-6 border-t border-black px-6 py-4 text-black/60 hover:bg-coral hover:text-black sm:border-t-0 sm:border-l">
                    Supprimer
                </button>
            </form>
        </div>
    @empty
        <p class="border-b border-black px-6 py-5 text-black/60 sm:px-10">Aucune partie en cours.</p>
    @endforelse

    <h2 class="border-b border-black bg-sun px-6 py-3 text-xs font-medium uppercase tracking-widest sm:px-10">Historique</h2>
    @forelse ($finished as $game)
        <a href="{{ route('games.results', $game) }}" class="grid grid-cols-[1fr_auto] items-center gap-6 border-b border-black px-6 py-5 hover:bg-black hover:text-white sm:px-10">
            <span>
                <span class="block font-display text-lg font-medium">{{ $game->player_name }}</span>
                <span class="mt-1 block text-sm opacity-60">{{ $game->role?->name }} · {{ $game->finished_at?->format('d/m/Y H:i') }}</span>
            </span>
            <span class="flex items-center gap-4 font-display text-2xl font-medium">{{ $game->total_score }} <x-arrow /></span>
        </a>
    @empty
        <p class="border-b border-black px-6 py-5 text-black/60 sm:px-10">Aucune partie terminée pour l'instant.</p>
    @endforelse

    @if ($finished->hasPages())
        <div class="px-6 py-5 sm:px-10">{{ $finished->links() }}</div>
    @endif
</x-layout>
