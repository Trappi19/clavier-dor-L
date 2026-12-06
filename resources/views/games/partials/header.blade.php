{{-- Barre de partie : thème, score, sauvegarder et quitter --}}
<div class="flex h-14 items-stretch border-b border-black" style="background-color: {{ $theme->color() }}">
    <div class="flex min-w-0 items-center gap-2 px-4 font-medium sm:px-6">
        <span class="font-display">{{ $game->current_theme }}/5</span>
        <span class="truncate">{{ $theme->name }}</span>
    </div>
    <div class="ml-auto flex items-center border-l border-black px-4 font-display font-medium whitespace-nowrap sm:px-6">
        {{ $game->total_score }} {{ abs($game->total_score) > 1 ? 'pts' : 'pt' }}
    </div>
    <a href="{{ route('home') }}" title="Sauvegarder et quitter"
       class="flex items-center gap-2 border-l border-black px-4 hover:bg-black hover:text-white sm:px-6">
        <span class="hidden text-sm sm:inline">Sauvegarder et quitter</span>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </a>
</div>
<div class="h-1.5 border-b border-black bg-white">
    <div class="h-full bg-black transition-all" style="width: {{ ($game->current_theme - 1) * 20 + $game->question_index }}%"></div>
</div>
