<x-layout :title="$theme->name" :full="true">
    @include('games.partials.header')
    @php($ok = $feedback['correct'])

    <div class="grid lg:grid-cols-3">
        <section class="flex min-h-[34vh] flex-col justify-between gap-8 border-b border-black p-6 sm:p-10 lg:col-span-2 lg:min-h-[46vh] lg:border-r"
                 style="background-color: {{ $theme->color() }}">
            <div class="flex flex-wrap gap-2">
                <span @class(['tag', 'bg-lime' => $ok, 'bg-coral' => ! $ok])>
                    {{ $ok ? 'Bonne réponse' : 'Mauvaise réponse' }}
                    @if ($feedback['points'] !== 0)
                        · {{ $feedback['points'] > 0 ? '+' : '' }}{{ $feedback['points'] }} pt{{ abs($feedback['points']) > 1 ? 's' : '' }}
                    @endif
                </span>
            </div>
            <h1 class="font-display text-2xl leading-snug font-medium sm:text-4xl">{{ $question->text }}</h1>
        </section>

        <aside class="order-3 flex flex-col justify-end border-b border-black p-6 sm:p-10 lg:order-none">
            <a id="next" href="{{ route('games.show', $game) }}" class="btn-primary w-full">Continuer <x-arrow /></a>
        </aside>

        <div class="order-2 grid gap-px border-b border-black bg-black sm:grid-cols-2 lg:order-none lg:col-span-3">
            @foreach ($question->choices() as $index => $choice)
                @php($isAnswer = $index === $feedback['correct_choice'])
                @php($isWrongPick = $index === $feedback['chosen_choice'] && ! $ok)
                <div @class([
                    'flex min-h-20 items-center gap-4 px-6 py-4 text-lg sm:min-h-28',
                    'bg-lime' => $isAnswer,
                    'bg-coral' => $isWrongPick,
                    'bg-white text-black/35' => ! $isAnswer && ! $isWrongPick,
                ])>
                    <span class="grid size-9 shrink-0 place-items-center border border-current font-display text-sm">{{ chr(64 + $index) }}</span>
                    <span>{{ $choice }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        // Passage automatique à la suite
        setTimeout(() => window.location.href = document.getElementById('next').href, 1800);
    </script>
    <x-debug-menu :game="$game" />
</x-layout>
