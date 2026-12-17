@extends('admin.layout', ['title' => 'Galerie'])

@php($villeById = array_column($editions, 'ville', 'id'))

@section('content')
    <h1 class="text-2xl font-bold">Galerie</h1>
    <p class="mt-2 text-sm text-neutral-500">Les photos sélectionnées ici sont automatiquement redimensionnées et compressées avant envoi (et leurs données de localisation retirées) — tu peux importer des photos brutes directement.</p>

    <div x-data="galleryUploader" x-init="editionId = @js($editions[0]['id'] ?? '')" class="mt-6 rounded-xl bg-white p-6 shadow-sm">
        <p class="font-semibold">Ajouter des photos</p>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-sm font-medium" for="edition">Édition</label>
                <select id="edition" x-model="editionId" class="mt-1 w-full rounded-md border border-neutral-300 px-3 py-2">
                    @foreach ($editions as $edition)
                        <option value="{{ $edition['id'] }}">{{ $edition['ville'] }} — {{ $edition['date_debut'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium" for="photos">Photos (plusieurs possibles)</label>
                <input id="photos" type="file" accept="image/*" multiple @change="files = [...$event.target.files]" class="mt-1 block w-full text-sm">
            </div>
        </div>
        <p x-show="uploading" x-cloak class="mt-4 text-sm text-neutral-500" x-text="`Envoi… ${done} / ${files.length}`"></p>
        <p x-show="error" x-cloak class="mt-4 text-sm text-red-600" x-text="error"></p>
        <button type="button" @click="send" :disabled="uploading || !files.length || !editionId" class="mt-4 rounded-full bg-brand-green px-6 py-2 font-semibold text-white disabled:opacity-40" x-text="uploading ? 'Envoi en cours…' : 'Envoyer les photos'">Envoyer les photos</button>
        @if (count($editions) === 0)
            <p class="mt-4 text-sm text-neutral-400">Crée d'abord une édition (page « Éditions du Tour ») avant d'ajouter des photos.</p>
        @endif
    </div>

    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
        @forelse ($photos as $photo)
            <div class="group relative">
                <img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] ?? '' }}" loading="lazy" class="aspect-square w-full rounded-md object-cover">
                <p class="mt-1 truncate text-xs text-neutral-500">{{ $villeById[$photo['edition_id']] ?? '—' }}</p>
                <form method="POST" action="{{ route('admin.galerie.delete', $photo['id']) }}" onsubmit="return confirm('Supprimer cette photo ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="absolute right-1 top-1 rounded-full bg-black/60 px-2 py-0.5 text-xs text-white opacity-100 transition-opacity sm:opacity-0 sm:group-hover:opacity-100">Suppr.</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-neutral-400">Aucune photo pour l'instant.</p>
        @endforelse
    </div>
@endsection
