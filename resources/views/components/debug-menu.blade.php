@props(['game'])
@if (config('game.debug_menu') && ! $game->isFinished())
    @php($pending = ! $game->isThemeCompleted())
    <details class="fixed right-4 bottom-4 z-50 sm:right-6 sm:bottom-6">
        <summary class="flex h-12 cursor-pointer list-none items-center gap-2 border border-black bg-sun px-4 font-mono text-xs font-semibold uppercase tracking-widest shadow-[4px_4px_0_#000] hover:bg-black hover:text-white">
            Debug
        </summary>
        <div class="absolute right-0 bottom-14 w-72 border border-black bg-white shadow-[4px_4px_0_#000]">
            <p class="border-b border-black bg-sun px-4 py-2 font-mono text-xs uppercase tracking-widest">
                Thème {{ $game->current_theme }} · Q{{ $game->currentQuestionNumber() }}
            </p>
            @foreach ([
                ['correct', 'Bonne réponse', $pending],
                ['skip', 'Passer la question (0 pt)', $pending],
                ['theme-correct', 'Finir le thème (tout juste)', $pending],
                ['theme-skip', 'Finir le thème (0 pt)', $pending],
                ['game-correct', 'Finir la partie (tout juste)', true],
                ['game-skip', 'Finir la partie (0 pt)', true],
            ] as [$action, $label, $enabled])
                @if ($enabled)
                    <form method="POST" action="{{ route('games.debug', $game) }}">
                        @csrf
                        <input type="hidden" name="action" value="{{ $action }}">
                        <button class="flex w-full cursor-pointer items-center justify-between border-b border-black px-4 py-3 text-left text-sm last:border-b-0 hover:bg-black hover:text-white">
                            {{ $label }} <x-arrow class="size-4" />
                        </button>
                    </form>
                @endif
            @endforeach
        </div>
    </details>
@endif
