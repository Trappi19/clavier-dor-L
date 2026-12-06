<x-layout title="Podium" :full="true">
    <section class="flex flex-wrap items-end justify-between gap-6 border-b border-black bg-sun p-6 sm:p-10">
        <h1 class="font-display text-4xl font-medium sm:text-6xl">Podium</h1>
        <p class="text-sm">Ton meilleur score : <span class="font-display text-xl font-medium">{{ $myBest ?? '—' }}</span></p>
    </section>

    @if ($games->isEmpty())
        <p class="border-b border-black px-6 py-5 text-black/60 sm:px-10">Aucune partie terminée pour l'instant. Sois le premier !</p>
    @else
        {{-- Top 3 --}}
        <section class="grid gap-px border-b border-black bg-black sm:grid-cols-3">
            @foreach ($games->take(3) as $game)
                <div @class([
                    'flex min-h-48 flex-col justify-between p-6 sm:p-8',
                    'bg-sun sm:order-2' => $loop->index === 0,
                    'bg-[#d9d9d4] sm:order-1' => $loop->index === 1,
                    'bg-coral sm:order-3' => $loop->index === 2,
                ])>
                    <span class="flex items-center justify-between">
                        <span class="tag">{{ ['1er', '2e', '3e'][$loop->index] }}</span>
                        <span class="text-sm">{{ $game->finished_at->format('d/m/Y') }}</span>
                    </span>
                    <span>
                        <span class="block font-display text-6xl font-medium">{{ $game->total_score }}</span>
                        <span class="mt-2 block font-display text-xl font-medium">{{ $game->player_name }}</span>
                        <span class="text-sm">{{ $game->role?->name ?? 'Aucun rôle' }} · {{ $game->user->name }}</span>
                    </span>
                </div>
            @endforeach
        </section>

        {{-- Suite du classement --}}
        @foreach ($games->slice(3) as $game)
            <div @class([
                'grid grid-cols-[3rem_1fr_auto] items-center gap-4 border-b border-black px-6 py-4 sm:px-10',
                'bg-lime' => $game->user_id === auth()->id(),
            ])>
                <span class="font-display text-lg">{{ $loop->index + 4 }}</span>
                <span>
                    <span class="block font-medium">{{ $game->player_name }}</span>
                    <span class="text-sm text-black/60">{{ $game->role?->name ?? 'Aucun rôle' }} · {{ $game->finished_at->format('d/m/Y') }}</span>
                </span>
                <span class="font-display text-xl font-medium">{{ $game->total_score }}</span>
            </div>
        @endforeach
    @endif
</x-layout>
