<x-layout :title="$theme->name" :full="true">
    @include('games.partials.header')

    <section class="border-b border-black p-6 sm:p-10" style="background-color: {{ $theme->color() }}">
        <span class="tag">Thème terminé</span>
        <h1 class="mt-6 font-display text-4xl leading-tight font-medium sm:text-6xl">{{ $theme->name }}</h1>
    </section>

    <section class="grid gap-px border-b border-black bg-black sm:grid-cols-3">
        <div class="bg-white p-6 sm:p-10">
            <p class="label">Points du thème</p>
            <p class="font-display text-6xl font-medium">{{ $themeScore }}</p>
        </div>
        <div class="bg-white p-6 sm:p-10">
            <p class="label">Bonnes réponses</p>
            <p class="font-display text-6xl font-medium">{{ $correctCount }}<span class="text-2xl text-black/40">/20</span></p>
        </div>
        <div class="flex flex-col justify-end gap-3 bg-white p-6 sm:p-10">
            <form method="POST" action="{{ route('games.next-theme', $game) }}">
                @csrf
                <button class="btn-primary w-full">
                    {{ $game->current_theme < 5 ? 'Thème suivant' : 'Voir les résultats' }} <x-arrow />
                </button>
            </form>
            <a href="{{ route('home') }}" class="btn w-full">Sauvegarder et quitter <x-arrow /></a>
        </div>
    </section>
    <x-debug-menu :game="$game" />
</x-layout>
