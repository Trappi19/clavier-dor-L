<x-layout title="Résultats">
    <div class="card text-center">
        <p class="text-sm uppercase tracking-widest text-slate-400">Partie terminée</p>
        <h1 class="mt-2 text-2xl font-bold sm:text-3xl">{{ $game->player_name }}</h1>
        <p class="mt-1 text-slate-400">{{ $game->role?->name ?? 'Aucun rôle' }} · {{ $game->finished_at?->format('d/m/Y H:i') }}</p>
        <p class="mt-6 text-6xl font-bold text-gold-400">{{ $game->total_score }}</p>
        <p class="text-slate-400">points <span class="text-slate-500">(100 de base, hors bonus de rôle)</span></p>
    </div>

    <div class="card mt-4 p-0! overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-900 text-slate-400">
                <tr>
                    <th class="px-4 py-3 font-medium">Thème</th>
                    <th class="px-4 py-3 text-right font-medium">Bonnes rép.</th>
                    <th class="px-4 py-3 text-right font-medium">Points</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @foreach ($themes as $theme)
                    <tr>
                        <td class="px-4 py-3">{{ $theme->name }}</td>
                        <td class="px-4 py-3 text-right text-slate-400">{{ $correctByTheme[$theme->position] ?? 0 }}/20</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ $game->theme_scores[$theme->position - 1] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('games.create') }}" class="btn-primary">Rejouer</a>
        <a href="{{ route('games.index') }}" class="btn-secondary">Mes parties</a>
    </div>
</x-layout>
