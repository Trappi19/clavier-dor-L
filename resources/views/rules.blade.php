<x-layout title="Règles" :full="true">
    <section class="border-b border-black bg-sun p-6 sm:p-10">
        <h1 class="font-display text-4xl font-medium sm:text-6xl">Règles du jeu</h1>
    </section>

    <section class="grid gap-px border-b border-black bg-black lg:grid-cols-2">
        <div class="bg-white p-6 sm:p-10">
            <p class="label">Déroulement</p>
            <ul class="mt-4 space-y-3">
                <li>5 thèmes : Culture générale, Musique, Cinéma, Sport, Géographie.</li>
                <li>20 questions par thème, tirées au hasard, 4 réponses dont une seule correcte.</li>
                <li>La partie est sauvegardée automatiquement après chaque réponse.</li>
            </ul>
        </div>
        <div class="bg-white p-6 sm:p-10">
            <p class="label">Points</p>
            <ul class="mt-4 space-y-3">
                <li>Bonne réponse : <strong>+1</strong>.</li>
                <li>Les 3 dernières questions de chaque thème sont des <strong>boss</strong> : <strong>+2</strong>.</li>
                <li>Score de base maximal : 100 points, hors bonus et malus de rôle.</li>
            </ul>
        </div>
    </section>

    <h2 class="border-b border-black px-6 py-3 text-xs font-medium uppercase tracking-widest sm:px-10">Rôles</h2>
    <section class="grid gap-px border-b border-black bg-black sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($roles as $role)
            <div class="bg-white p-6">
                <p class="font-display text-xl font-medium">{{ $role->name }}</p>
                <p class="mt-2 text-sm text-black/70">{{ $role->description }}</p>
            </div>
        @endforeach
    </section>
</x-layout>
