{{-- En-tête de partie : thème, progression, score --}}
<div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-sm">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-slate-800 px-3 py-1 font-medium">Thème {{ $game->current_theme }}/5 · {{ $theme->name }}</span>
    </div>
    <div class="flex items-center gap-3 text-slate-400">
        <span>{{ $game->role?->name ?? 'Aucun rôle' }}</span>
        <span class="font-semibold text-gold-400">{{ $game->total_score }} {{ abs($game->total_score) > 1 ? 'pts' : 'pt' }}</span>
    </div>
</div>
<div class="mb-6 h-2 overflow-hidden rounded-full bg-slate-800">
    <div class="h-full rounded-full bg-gold-400 transition-all"
         style="width: {{ (($game->current_theme - 1) * 20 + $game->question_index) }}%"></div>
</div>
