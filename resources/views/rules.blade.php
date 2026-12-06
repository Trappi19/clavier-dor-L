<x-layout title="Règles">
    <h1 class="text-2xl font-bold sm:text-3xl">Règles du jeu</h1>

    <div class="mt-6 space-y-4">
        <section class="card">
            <h2 class="text-lg font-semibold text-gold-400">Déroulement</h2>
            <ul class="mt-3 list-inside list-disc space-y-1 text-slate-300">
                <li>5 thèmes : Culture générale, Musique, Cinéma, Sport, Géographie</li>
                <li>20 questions par thème, tirées au hasard, 4 réponses dont 1 seule correcte</li>
                <li>La partie est sauvegardée automatiquement après chaque réponse</li>
            </ul>
        </section>

        <section class="card">
            <h2 class="text-lg font-semibold text-gold-400">Points</h2>
            <ul class="mt-3 list-inside list-disc space-y-1 text-slate-300">
                <li>Bonne réponse : <strong>+1</strong></li>
                <li>Les 3 dernières questions de chaque thème sont des <strong>Boss</strong> : <strong>+2</strong></li>
                <li>Score de base maximal : 100 points (hors bonus et malus de rôle)</li>
            </ul>
        </section>

        <section class="card">
            <h2 class="text-lg font-semibold text-gold-400">Rôles</h2>
            <p class="mt-2 text-slate-400">Chaque rôle donne accès à un bouton d'action unique.</p>
            <dl class="mt-3 space-y-2 text-slate-300">
                @foreach ($roles as $role)
                    <div><dt class="inline font-semibold">{{ $role->name }} :</dt> <dd class="inline">{{ $role->description }}</dd></div>
                @endforeach
            </dl>
        </section>
    </div>
</x-layout>
