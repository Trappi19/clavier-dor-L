<x-layout>
    <section class="py-8 text-center sm:py-16">
        <div class="mx-auto mb-6 grid size-20 place-items-center rounded-3xl bg-gold-400 text-4xl text-slate-950 shadow-lg shadow-gold-400/20">⌨</div>
        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Clavier <span class="text-gold-400">d'Or</span></h1>
        <p class="mx-auto mt-4 max-w-xl text-slate-400">
            5 thèmes, 100 questions, des boss et 7 rôles de développeur.
            Décroche le Clavier d'Or, sur ordinateur comme sur téléphone.
        </p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('register') }}" class="btn-primary">Créer un compte</a>
            <a href="{{ route('login') }}" class="btn-secondary">J'ai déjà un compte</a>
        </div>
        <a href="{{ route('rules') }}" class="mt-6 inline-block text-sm text-slate-400 underline-offset-4 hover:underline">Lire les règles</a>
    </section>
</x-layout>
