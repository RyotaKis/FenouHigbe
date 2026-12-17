@extends('layouts.site', ['title' => 'Galerie — '.$edition['ville']])

@section('content')
    <x-poster-page>
        <div class="mx-auto max-w-6xl px-5 pt-10 sm:px-10 sm:pt-14">
            <a href="/galerie" class="text-xs font-semibold uppercase tracking-caps text-brand-brown/80 underline underline-offset-4 hover:text-brand-brown">← Toutes les éditions</a>
            <div class="mt-6">
                <x-poster-heading
                    :eyebrow="\App\Support\Editions::start($edition['date_debut'])->locale('fr')->isoFormat('DD MMMM YYYY')"
                    :title="$edition['ville']"
                    :intro="$edition['description'] ?? null"
                />
            </div>
            @if (count($photos) > 0)
                <x-masonry-grid :photos="$photos" />
            @else
                <div class="mt-10 rounded-2xl border border-ink/10 bg-white/60 p-6 sm:p-8">
                    <p class="font-display text-xl font-bold">Les photos de cette étape arrivent bientôt.</p>
                    <p class="mt-2 text-stone-600">En attendant, retrouvez les temps forts du Fenou Higbé dans la galerie.</p>
                    <a href="/galerie" class="mt-5 inline-flex rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-caps text-white transition hover:bg-brand-orange">Voir la galerie →</a>
                </div>
            @endif
        </div>
    </x-poster-page>
@endsection
