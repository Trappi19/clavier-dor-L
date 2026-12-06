<x-layout :title="$theme->name">
    @include('games.partials.header')

    <div class="card text-center">
        <p class="text-sm uppercase tracking-widest text-slate-400">Thème terminé</p>
        <h1 class="mt-2 text-2xl font-bold sm:text-3xl">{{ $theme->name }}</h1>
        <p class="mt-6 text-5xl font-bold text-gold-400">{{ $themeScore }} <span class="text-lg font-normal text-slate-400">pts</span></p>
        <p class="mt-2 text-slate-400">{{ $correctCount }} bonne{{ $correctCount > 1 ? 's' : '' }} réponse{{ $correctCount > 1 ? 's' : '' }} sur 20</p>

        <form method="POST" action="{{ route('games.next-theme', $game) }}" class="mt-8">
            @csrf
            <button class="btn-primary w-full sm:w-auto">
                {{ $game->current_theme < 5 ? 'Thème suivant →' : 'Voir les résultats 🏆' }}
            </button>
        </form>
        <a href="{{ route('home') }}" class="mt-4 inline-block text-sm text-slate-400 hover:text-slate-100">💾 Sauvegarder et quitter</a>
    </div>
</x-layout>
