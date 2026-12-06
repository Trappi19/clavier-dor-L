<x-layout :title="$theme->name" :full="true">
    @include('games.partials.header')

    <div class="grid lg:grid-cols-3">
        {{-- Question --}}
        <section class="flex min-h-[34vh] flex-col justify-between gap-8 border-b border-black p-6 sm:p-10 lg:col-span-2 lg:min-h-[46vh] lg:border-r"
                 style="background-color: {{ $theme->color() }}">
            <div class="flex flex-wrap gap-2">
                <span class="tag">Question {{ $game->currentQuestionNumber() }}/20</span>
                @if ($game->isBossQuestion())
                    <span class="tag border-black bg-black text-white">Boss · x2</span>
                @endif
                @switch($game->current_question_type)
                    @case('difficile') <span class="tag">DevOps · +3 / −1</span> @break
                    @case('secours') <span class="tag">Multi Langage</span> @break
                    @case('cache') <span class="tag">Cache · +1</span> @break
                @endswitch
            </div>

            <h1 class="font-display text-2xl leading-snug font-medium sm:text-4xl">{{ $question->text }}</h1>

            @if ($game->hint_shown)
                <p class="border border-black bg-white px-4 py-3">
                    <span class="font-medium">Indice ·</span> {{ $question->hint ?: 'Aucun indice disponible.' }}
                </p>
            @endif
        </section>

        {{-- Rôle --}}
        <aside class="order-3 flex flex-col justify-between gap-6 border-b border-black p-6 sm:p-10 lg:order-none">
            <div>
                <p class="label">Rôle</p>
                <p class="font-display text-2xl font-medium">{{ $game->role?->name ?? 'Aucun' }}</p>
                <p class="mt-2 text-sm text-black/60">{{ $game->role?->description }}</p>
            </div>

            @if ($actionLabel)
                <form method="POST" action="{{ route('games.action', $game) }}">
                    @csrf
                    <button class="btn-primary w-full" @disabled(! $canUseRole)>
                        <span>{{ $actionLabel }}</span>
                        <span class="font-display">x{{ $remainingUses }}</span>
                    </button>
                </form>
            @endif
        </aside>

        {{-- Réponses --}}
        <form method="POST" action="{{ route('games.answer', $game) }}"
              class="order-2 grid gap-px border-b border-black bg-black sm:grid-cols-2 lg:order-none lg:col-span-3">
            @csrf
            <input type="hidden" name="question_id" value="{{ $question->id }}">
            @foreach ($question->choices() as $index => $choice)
                @php($hidden = in_array($index, $game->hidden_choices ?? [], true))
                <button name="choice" value="{{ $index }}" @disabled($hidden)
                    @class([
                        'group flex min-h-20 items-center gap-4 bg-white px-6 py-4 text-left text-lg sm:min-h-28',
                        'cursor-pointer hover:bg-black hover:text-white' => ! $hidden,
                        'cursor-not-allowed text-black/25 line-through' => $hidden,
                    ])>
                    <span @class([
                        'grid size-9 shrink-0 place-items-center border font-display text-sm',
                        'border-black group-hover:border-white' => ! $hidden,
                        'border-black/20' => $hidden,
                    ])>{{ chr(64 + $index) }}</span>
                    <span>{{ $choice }}</span>
                </button>
            @endforeach
        </form>
    </div>
    <x-debug-menu :game="$game" />
</x-layout>
