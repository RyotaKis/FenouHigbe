<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Administration' }} — Fenou Higbé</title>
    <link rel="icon" href="/favicon.ico">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-50 font-sans text-neutral-900 antialiased">
    @php
        $groups = [
            'Vue d\'ensemble' => ['admin.dashboard' => 'Tableau de bord'],
            'Contenu du site' => [
                'admin.contenu' => 'Textes & images des pages',
                'admin.mise-en-page' => 'Mise en page — Accueil',
                'admin.editions' => 'Éditions du Tour',
                'admin.galerie' => 'Galerie photo',
                'admin.partenaires' => 'Partenaires',
                'admin.chiffres' => 'Chiffres clés',
            ],
            'Activité' => ['admin.messages' => 'Messages de contact', 'admin.newsletter' => 'Newsletter'],
        ];
    @endphp
    <div x-data="{ menu: false }" class="min-h-screen md:flex">
        {{-- Barre du haut sur mobile --}}
        <div class="flex items-center justify-between border-b border-neutral-200 bg-white px-5 py-3 md:hidden">
            <img src="{{ \App\Support\Content::logos()['header'] }}" alt="Fenou Higbé" class="h-7 w-auto">
            <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()" class="rounded-md border border-neutral-200 px-3 py-1.5 text-sm font-medium">Menu</button>
        </div>

        <aside :class="menu ? 'block' : 'hidden md:block'" class="w-full shrink-0 border-r border-neutral-200 bg-white md:w-64">
            <div class="hidden border-b border-neutral-100 p-6 md:block">
                <a href="/" title="Voir le site"><img src="{{ \App\Support\Content::logos()['header'] }}" alt="Fenou Higbé" class="h-8 w-auto"></a>
            </div>
            <nav class="flex flex-col gap-6 p-6 text-sm">
                @foreach ($groups as $label => $items)
                    <div>
                        <p class="px-3 text-[10px] font-semibold uppercase tracking-caps text-neutral-400">{{ $label }}</p>
                        <div class="mt-2 flex flex-col gap-1">
                            @foreach ($items as $route => $itemLabel)
                                @php($active = request()->routeIs($route) || request()->routeIs($route.'.*'))
                                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                                    class="rounded-md px-3 py-2 font-medium transition-colors hover:bg-brand-cream hover:text-neutral-900 {{ $active ? 'bg-brand-cream text-neutral-900' : 'text-neutral-600' }}">{{ $itemLabel }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="p-6 pt-0">
                @csrf
                <button type="submit" class="w-full rounded-md border border-neutral-200 px-3 py-2 text-sm font-medium text-neutral-600 hover:bg-neutral-100">Se déconnecter</button>
            </form>
        </aside>

        <main class="min-w-0 flex-1 p-5 sm:p-10">
            @if (session('status'))
                <p role="status" class="mb-6 rounded-lg bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                {{-- Au lieu d'un échec silencieux : on dit ce qui n'a pas marché --}}
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-semibold">L'opération n'a pas abouti.</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
