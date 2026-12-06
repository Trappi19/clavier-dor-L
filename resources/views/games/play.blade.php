<x-layout :title="$theme->name">
    @include('games.partials.header')

    <div class="mb-3 flex flex-wrap items-center gap-2 text-sm">
        <span class="text-slate-400">Question {{ $game->currentQuestionNumber() }} / 20</span>
        @if ($game->isBossQuestion())
            <span class="rounded-full bg-red-500/15 px-3 py-1 font-semibold text-red-400">⚔️ Boss · x2</span>
        @endif
        @switch($game->current_question_type)
            @case('difficile')
                <span class="rounded-full bg-purple-500/15 px-3 py-1 font-semibold text-purple-300">DevOps · +3 / -1</span>
                @break
            @case('secours')
                <span class="rounded-full bg-sky-500/15 px-3 py-1 font-semibold text-sky-300">Multi Langage</span>
                @break
            @case('cache')
                <span class="rounded-full bg-emerald-500/15 px-3 py-1 font-semibold text-emerald-300">Cache · +1</span>
                @break
        @endswitch
    </div>

    <div class="card">
        <h1 class="text-xl font-semibold leading-snug sm:text-2xl">{{ $question->text }}</h1>

        @if ($game->hint_shown)
            <p class="mt-4 rounded-xl border border-gold-500/40 bg-gold-400/10 px-4 py-3 text-sm text-gold-300">
                💡 {{ $question->hint ?: 'Aucun indice disponible.' }}
            </p>
        @endif
    </div>

    <form method="POST" action="{{ route('games.answer', $game) }}" class="mt-4 grid gap-3 sm:grid-cols-2">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">
        @foreach ($question->choices() as $index => $choice)
            @php($hidden = in_array($index, $game->hidden_choices ?? [], true))
            <button name="choice" value="{{ $index }}" @disabled($hidden)
                @class([
                    'flex min-h-16 items-center gap-3 rounded-2xl border px-4 py-3 text-left font-medium transition',
                    'border-slate-700 bg-slate-900 hover:border-gold-400 hover:bg-slate-800 active:scale-[.98]' => ! $hidden,
                    'cursor-not-allowed border-slate-800 bg-slate-950 text-slate-600 line-through' => $hidden,
                ])>
                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-slate-800 text-sm text-slate-300">{{ chr(64 + $index) }}</span>
                <span>{{ $choice }}</span>
            </button>
        @endforeach
    </form>

    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('home') }}" class="text-center text-sm text-slate-400 hover:text-slate-100">
            💾 Sauvegarder et quitter
        </a>

        @if ($actionLabel)
            <form method="POST" action="{{ route('games.action', $game) }}">
                @csrf
                <button class="btn-secondary w-full sm:w-auto" @disabled(! $canUseRole)>
                    ⚡ {{ $actionLabel }} <span class="text-slate-400">x{{ $remainingUses }}</span>
                </button>
            </form>
        @endif
    </div>
</x-layout>
