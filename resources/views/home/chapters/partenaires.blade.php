@php
    use App\Support\Content;
    use App\Support\Data;
    $section = $content['partenaires'] ?? null;
@endphp
<x-chapter-section tone="light" class="text-center">
    <x-section-heading
        :eyebrow="Content::pick($section, 'eyebrow', 'Ils nous accompagnent')"
        :title="Content::pick($section, 'title', count($partners) > 0 ? 'Nos partenaires' : 'Devenez partenaire du mouvement')"
        :intro="Content::pick($section, 'intro', 'Entreprises, institutions, médias : soutenez la jeunesse entrepreneuriale et gagnez en visibilité auprès d\'une communauté de plus de 500 000 abonnés.')"
        align="center"
    />

    {{-- Logos des partenaires actifs (admin → Partenaires) --}}
    @if (count($partners) > 0)
        <div class="mt-12">
            <ul class="flex flex-wrap items-center justify-center gap-x-10 gap-y-8">
                @foreach ($partners as $partner)
                    <li>
                        @if (! empty($partner['site_url']))<a href="{{ $partner['site_url'] }}" target="_blank" rel="noopener noreferrer">@endif
                        <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['nom'] }}" loading="lazy" decoding="async" height="48" class="h-12 w-auto max-w-[160px] object-contain opacity-80 grayscale transition hover:opacity-100 hover:grayscale-0">
                        @if (! empty($partner['site_url']))</a>@endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-10 flex flex-wrap justify-center gap-4">
        <x-cta-link :href="Data::whatsapp(Data::PARTENAIRE_MESSAGE)" variant="solid-dark" external>Devenir partenaire</x-cta-link>
    </div>
</x-chapter-section>
