@extends('layouts.site', ['title' => 'Page introuvable'])

@section('content')
    <div class="grain relative flex min-h-[70vh] flex-col items-center justify-center overflow-hidden bg-brown px-6 text-center text-white">
        <div class="fade-in flex flex-col items-center" style="--fade-y: 20px">
            <img src="{{ \App\Support\Content::logos()['footer'] }}" alt="Fenou Higbé" width="608" height="306" class="h-10 w-auto">
            <p class="mt-6 font-display text-lg italic text-brand-yellow">Perdu en chemin ?</p>
            <h1 class="mt-3 text-6xl font-bold tracking-tight sm:text-8xl">404</h1>
            <p class="mt-4 max-w-md text-white/75">Cette page n'existe pas, ou plus. Le Fenou Higbé continue plus loin.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <x-cta-link href="/">Retour à l'accueil</x-cta-link>
                <x-cta-link href="/tour-2026" variant="ghost-dark">Voir le Tour 2026</x-cta-link>
            </div>
        </div>
    </div>
@endsection
