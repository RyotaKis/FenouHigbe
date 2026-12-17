@php
    use App\Support\Content;
    $impact = $content['impact'] ?? null;
@endphp
<x-chapter-section tone="gold">
    <blockquote class="mx-auto max-w-3xl text-center font-display text-2xl italic leading-snug sm:text-4xl">
        @if (! empty($content['impact_quote']['quote']))
            {{ $content['impact_quote']['quote'] }}
        @else
            &laquo; Ici, les jeunes entrepreneurs béninois ne rêvent pas — <span class="not-italic">ils vendent, apprennent et tissent des liens</span>. &raquo;
        @endif
    </blockquote>
</x-chapter-section>

<x-chapter-section tone="cream">
    <x-section-heading
        :eyebrow="Content::pick($impact, 'eyebrow', 'L\'impact')"
        :title="Content::pick($impact, 'title', 'Ce que ça change')"
        :intro="Content::pick($impact, 'intro', 'Des centaines de jeunes trouvent leur premier client, ou leur premier investisseur.')"
    />
    <ul class="mt-8 grid gap-x-8 gap-y-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($impactItems as $item)
            <li class="flex gap-3 text-stone-700">
                <span aria-hidden="true" class="mt-0.5 font-bold text-brand-orange">✓</span>
                <span>{{ $item['text'] ?? '' }}</span>
            </li>
        @endforeach
    </ul>
    @include('home.visitor-reviews')
</x-chapter-section>
