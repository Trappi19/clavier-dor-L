<x-layout :full="true">
    <section class="grid border-b border-black lg:grid-cols-2">
        <div class="flex flex-col justify-between gap-10 bg-brand p-6 sm:p-10 lg:min-h-[calc(100vh-5rem)]">
            <h1 class="font-display text-5xl leading-[1.05] font-medium tracking-tight sm:text-7xl">
                Décroche le clavier d'or.
            </h1>
            <div>
                <p class="max-w-md text-lg">
                    5 thèmes, 100 questions, des boss et 7 rôles de développeur.
                    Sur ordinateur comme sur téléphone.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="btn-primary sm:w-64">Créer un compte <x-arrow /></a>
                    <a href="{{ route('login') }}" class="btn sm:w-64">Se connecter <x-arrow /></a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-px border-t border-black bg-black lg:border-t-0 lg:border-l">
            @foreach ($themes as $theme)
                <div @class(['flex min-h-36 flex-col justify-between p-5 sm:min-h-48 sm:p-6', 'col-span-2' => $loop->first])
                     style="background-color: {{ $theme->color() }}">
                    <span class="text-sm">0{{ $theme->position }}</span>
                    <span class="font-display text-xl font-medium sm:text-2xl">{{ $theme->name }}</span>
                </div>
            @endforeach
            <a href="{{ route('rules') }}" class="col-span-2 flex min-h-36 flex-col justify-between bg-white p-5 hover:bg-black hover:text-white sm:min-h-48 sm:p-6">
                <span class="text-sm">Règles</span>
                <span class="flex items-center justify-between font-display text-xl font-medium sm:text-2xl">Lire <x-arrow class="size-6" /></span>
            </a>
        </div>
    </section>
</x-layout>
