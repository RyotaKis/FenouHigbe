@php
    $siteTitle = 'Fenou Higbé — Le marché des jeunes entrepreneurs béninois';
    $pageTitle = isset($title) ? "{$title} — Fenou Higbé" : $siteTitle;
    $pageDescription = $description ?? \App\Support\Data::SITE_DESCRIPTION;
    $isHome = request()->is('/');
@endphp
<!DOCTYPE html>
<html lang="fr" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#24160f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="/favicon.ico">

    {{-- Aperçu affiché quand le lien est partagé sur WhatsApp, Facebook, etc. --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="Fenou Higbé">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url('/og.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Le public du Fenou Higbé à Cotonou">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ url('/og.jpg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-100 focus:rounded-full focus:bg-brand-yellow focus:px-5 focus:py-2.5 focus:font-semibold focus:text-stone-950">
        Aller au contenu
    </a>

    @include('partials.header')

    <main id="contenu" class="flex-1 pt-[72px] md:pt-14">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Bouton « Réserver mon stand » flottant (sur l'accueil, après le hero) --}}
    <a
        x-data="stickyCta({{ $isHome ? 'true' : 'false' }})"
        href="{{ \App\Support\Data::whatsapp(\App\Support\Data::EXPOSANT_MESSAGE) }}"
        target="_blank"
        rel="noopener noreferrer"
        :tabindex="visible ? null : -1"
        :aria-hidden="visible ? null : 'true'"
        :class="visible ? 'translate-y-0 opacity-100' : 'pointer-events-none translate-y-4 opacity-0'"
        {{-- Sur l'accueil, caché dès le départ (avant même le chargement du script) --}}
        @if ($isHome) style="opacity:0" :style="{ opacity: visible ? 1 : 0 }" @endif
        class="fixed bottom-[max(1rem,env(safe-area-inset-bottom))] right-4 z-40 inline-flex items-center gap-2 rounded-full bg-brand-orange px-5 py-3 text-xs font-semibold uppercase tracking-caps text-white shadow-warm transition duration-300 hover:brightness-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow sm:bottom-6 sm:right-6"
    >
        @svg('fab-whatsapp', 'h-[1.1em] w-[1.1em] text-lg fill-current', ['aria-hidden' => 'true'])
        Réserver mon stand
    </a>

    @include('partials.lightbox')
</body>
</html>
