<x-layout :title="$theme->name">
    @include('games.partials.header')

    @php($ok = $feedback['correct'])
    <div @class([
        'mb-4 rounded-2xl px-4 py-3 text-center text-lg font-semibold',
        'bg-emerald-500/15 text-emerald-300' => $ok,
        'bg-red-500/15 text-red-300' => ! $ok,
    ])>
        {{ $ok ? 'Bonne réponse !' : 'Mauvaise réponse' }}
        @if ($feedback['points'] !== 0)
            <span class="ml-1">{{ $feedback['points'] > 0 ? '+' : '' }}{{ $feedback['points'] }} pt{{ abs($feedback['points']) > 1 ? 's' : '' }}</span>
        @endif
    </div>

    <div class="card">
        <h1 class="text-xl font-semibold leading-snug sm:text-2xl">{{ $question->text }}</h1>
    </div>

    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach ($question->choices() as $index => $choice)
            <div @class([
                'flex min-h-16 items-center gap-3 rounded-2xl border px-4 py-3 font-medium',
                'border-emerald-500 bg-emerald-500/15 text-emerald-200' => $index === $feedback['correct_choice'],
                'border-red-500 bg-red-500/15 text-red-200' => $index === $feedback['chosen_choice'] && ! $ok,
                'border-slate-800 bg-slate-900 text-slate-500' => $index !== $feedback['correct_choice'] && $index !== $feedback['chosen_choice'],
            ])>
                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-slate-800 text-sm text-slate-300">{{ chr(64 + $index) }}</span>
                <span>{{ $choice }}</span>
            </div>
        @endforeach
    </div>

    <a id="next" href="{{ route('games.show', $game) }}" class="btn-primary mt-6 w-full sm:w-auto">Continuer →</a>

    <script>
        // Passage automatique à la question suivante
        setTimeout(() => window.location.href = document.getElementById('next').href, 1800);
    </script>
</x-layout>
