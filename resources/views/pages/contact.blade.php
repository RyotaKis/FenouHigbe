@extends('layouts.site', [
    'title' => 'Contact',
    'description' => 'Devenir exposant ou partenaire du Fenou Higbé, ou simplement nous écrire : WhatsApp, téléphone, e-mail et formulaire.',
])

@php
    use App\Support\Content;
    use App\Support\Data;

    $coordonnees = $content['coordonnees'] ?? null;
    $telephone = Content::pick($coordonnees, 'telephone', '+229 01 9735 1639 · +229 01 9627 1395');
    $email = Content::pick($coordonnees, 'email', 'packaging.fenou@gmail.com');
    $numeros = array_map('trim', explode('·', $telephone));

    // Trois notes épinglées : la discussion démarre directement sur WhatsApp
    $ctas = [
        ['icon' => 'fas-store', 'title' => 'Devenir exposant', 'description' => 'Réserve ton stand et présente tes produits ou services au prochain marché Fenou Higbé.', 'message' => 'Bonjour, je souhaite devenir exposant au Fenou Higbé.', 'tilt' => '-1.5deg'],
        ['icon' => 'fas-handshake', 'title' => 'Devenir partenaire', 'description' => 'Accompagne le mouvement Fenou Higbé et gagne en visibilité auprès de sa communauté.', 'message' => 'Bonjour, je souhaite devenir partenaire du Fenou Higbé.', 'tilt' => '1deg'],
        ['icon' => 'fas-users', 'title' => 'Rejoindre la communauté', 'description' => 'Reste connecté aux actualités, aux prochaines éditions et aux temps forts du Fenou Higbé.', 'message' => 'Bonjour, je souhaite rejoindre la communauté Fenou Higbé.', 'tilt' => '-0.75deg'],
    ];
@endphp

@section('content')
    <x-poster-page tone="cream">
        <div class="mx-auto max-w-5xl px-5 pt-10 sm:px-10 sm:pt-14">
            <x-poster-heading
                :eyebrow="Content::pick($content['hero'] ?? null, 'eyebrow', 'Une question ?')"
                :title="Content::pick($content['hero'] ?? null, 'title', 'Écris-nous !')"
                :intro="Content::pick($content['hero'] ?? null, 'intro', 'Écris-nous, on te répond au plus vite.')"
            />

            <div class="mt-12 grid gap-8 sm:grid-cols-3 sm:gap-6">
                @foreach ($ctas as $index => $cta)
                    <div class="reveal" style="--reveal-delay: {{ $index * 10 }}%">
                        <a href="{{ Data::whatsapp($cta['message']) }}" target="_blank" rel="noopener noreferrer" style="rotate: {{ $cta['tilt'] }}"
                            class="group relative flex h-full flex-col bg-white p-6 pt-8 shadow-warm-sm transition-all duration-300 hover:-translate-y-1 hover:rotate-0! hover:shadow-warm">
                            {{-- Bout de scotch --}}
                            <span aria-hidden="true" class="absolute -top-3 left-1/2 h-6 w-20 -translate-x-1/2 -rotate-3 bg-brand-yellow/60"></span>
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-ink text-brand-yellow transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
                                @svg($cta['icon'], 'h-5 w-5 fill-current', ['aria-hidden' => 'true'])
                            </div>
                            <h3 class="mt-4 font-display text-lg font-bold text-brand-brown">{{ $cta['title'] }}</h3>
                            <p class="mt-2 flex-1 text-sm text-brand-brown/75">{{ $cta['description'] }}</p>
                            <span class="mt-5 inline-flex w-fit items-center gap-2 text-xs font-semibold uppercase tracking-caps text-brand-orange">
                                @svg('fab-whatsapp', 'h-4 w-4 fill-current', ['aria-hidden' => 'true']) Discuter sur WhatsApp
                                <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Ligne directe --}}
            <div class="reveal mt-12 flex flex-col gap-6 rounded-sm bg-brand-brown p-6 text-brand-cream sm:flex-row sm:items-center sm:justify-between sm:p-7" style="--reveal-delay: 20%">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-caps text-brand-yellow">Ligne directe</p>
                    <div class="mt-3 flex flex-wrap gap-x-8 gap-y-3 text-sm font-medium">
                        @foreach ($numeros as $numero)
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $numero) }}" class="flex items-center gap-2 transition-colors hover:text-brand-yellow">
                                @svg('fas-phone', 'h-3.5 w-3.5 fill-current text-brand-yellow', ['aria-hidden' => 'true']) {{ $numero }}
                            </a>
                        @endforeach
                        <a href="mailto:{{ $email }}" class="flex items-center gap-2 transition-colors hover:text-brand-yellow">
                            @svg('fas-envelope', 'h-3.5 w-3.5 fill-current text-brand-yellow', ['aria-hidden' => 'true']) {{ $email }}
                        </a>
                    </div>
                </div>
                <x-social-links :links="Data::socials()" variant="dark" />
            </div>

            {{-- Formulaire en carte postale --}}
            <section id="formulaire" class="mb-10 mt-16 scroll-mt-24">
                <div class="flex items-end gap-3">
                    <h2 class="font-marker -rotate-2 text-3xl text-brand-brown sm:text-4xl">Ou envoie-nous une carte !</h2>
                    <svg viewBox="0 0 60 50" aria-hidden="true" class="mb-[-1.5rem] hidden h-12 w-14 text-brand-orange sm:block">
                        <path d="M4 6 C 26 4, 44 14, 46 40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                        <path d="M36 32 L46 42 L54 30" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="reveal mt-8" style="--reveal-delay: 10%">
                    <div class="float" style="--float-r: -0.6deg">
                        @include('partials.contact-form')
                    </div>
                </div>
            </section>
        </div>
    </x-poster-page>
@endsection
