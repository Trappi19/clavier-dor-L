<x-layout title="Accueil" :full="true">
    <section class="border-b border-black p-6 sm:p-10">
        <p class="text-sm uppercase tracking-widest">Bonjour {{ auth()->user()->name }}</p>
        <h1 class="mt-3 font-display text-4xl leading-tight font-medium tracking-tight sm:text-6xl">Prêt à jouer ?</h1>
    </section>

    <section class="grid gap-px bg-black sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('games.create') }}" class="group flex min-h-40 sm:min-h-52 flex-col justify-between bg-brand p-6 hover:bg-black hover:text-white">
            <span class="text-sm uppercase tracking-widest">Jouer</span>
            <span class="flex items-end justify-between font-display text-2xl font-medium">Nouvelle partie <x-arrow class="size-7" /></span>
        </a>

        @if ($lastGame)
            <a href="{{ route('games.show', $lastGame) }}" class="flex min-h-40 sm:min-h-52 flex-col justify-between bg-lime p-6 hover:bg-black hover:text-white">
                <span class="text-sm uppercase tracking-widest">Reprendre</span>
                <span>
                    <span class="block font-display text-2xl font-medium">{{ $lastGame->player_name }}</span>
                    <span class="mt-1 flex items-center justify-between text-sm">
                        Thème {{ $lastGame->current_theme }}/5 · {{ $lastGame->total_score }} pts <x-arrow class="size-7" />
                    </span>
                </span>
            </a>
        @else
            <a href="{{ route('rules') }}" class="flex min-h-40 sm:min-h-52 flex-col justify-between bg-lime p-6 hover:bg-black hover:text-white">
                <span class="text-sm uppercase tracking-widest">Règles</span>
                <span class="flex items-end justify-between font-display text-2xl font-medium">Comment jouer <x-arrow class="size-7" /></span>
            </a>
        @endif

        <a href="{{ route('games.index') }}" class="flex min-h-40 sm:min-h-52 flex-col justify-between bg-white p-6 hover:bg-black hover:text-white">
            <span class="text-sm uppercase tracking-widest">Mes parties</span>
            <span class="flex items-end justify-between">
                <span><span class="block font-display text-5xl font-medium">{{ $inProgressCount }}</span><span class="text-sm">en cours</span></span>
                <x-arrow class="size-7" />
            </span>
        </a>

        <a href="{{ route('podium') }}" class="flex min-h-40 sm:min-h-52 flex-col justify-between bg-sun p-6 hover:bg-black hover:text-white">
            <span class="text-sm uppercase tracking-widest">Meilleur score</span>
            <span class="flex items-end justify-between">
                <span><span class="block font-display text-5xl font-medium">{{ $bestScore ?? '—' }}</span><span class="text-sm">points · voir le podium</span></span>
                <x-arrow class="size-7" />
            </span>
        </a>
    </section>
    <div class="border-b border-black"></div>
</x-layout>
