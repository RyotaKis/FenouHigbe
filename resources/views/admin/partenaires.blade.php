@extends('admin.layout', ['title' => 'Partenaires'])

@php($input = 'mt-1 w-full rounded-md border border-neutral-300 px-3 py-2')

@section('content')
    <h1 class="text-2xl font-bold">Partenaires</h1>
    <p class="mt-1 text-sm text-neutral-500">Logos affichés en bande sur la page publique — jamais de tarifs ici.</p>

    <form method="POST" action="{{ route('admin.partenaires') }}" class="mt-6 grid gap-4 rounded-xl bg-white p-6 shadow-sm sm:grid-cols-2">
        @csrf
        <div>
            <label class="text-sm font-medium" for="nom">Nom</label>
            <input id="nom" name="nom" required maxlength="200" value="{{ old('nom') }}" class="{{ $input }}">
        </div>
        <div x-data="imageField(@js(old('logo_url', '')))">
            <label class="text-sm font-medium" for="logo_url">Logo (adresse ou fichier)</label>
            <input id="logo_url" name="logo_url" type="url" required x-model="url" class="{{ $input }}">
            <input type="file" accept="image/*" @change="pick" class="mt-2 block w-full text-sm" aria-label="Envoyer un logo">
            <p x-show="uploading" x-cloak class="mt-1 text-xs text-neutral-500">Envoi…</p>
            <p x-show="error" x-cloak class="mt-1 text-xs text-red-600" x-text="error"></p>
        </div>
        <div class="sm:col-span-2">
            <label class="text-sm font-medium" for="site_url">Site web (optionnel)</label>
            <input id="site_url" name="site_url" type="url" value="{{ old('site_url') }}" class="{{ $input }}">
        </div>
        <button type="submit" class="w-fit rounded-full bg-brand-green px-6 py-2 font-semibold text-white sm:col-span-2">Ajouter le partenaire</button>
    </form>

    <div class="mt-8 divide-y divide-neutral-200 rounded-xl bg-white shadow-sm">
        @forelse ($partners as $partner)
            <div class="flex items-center justify-between gap-4 px-6 py-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $partner['logo_url'] }}" alt="" loading="lazy" class="h-8 w-16 object-contain">
                    <p class="font-semibold">{{ $partner['nom'] }}</p>
                </div>
                <form method="POST" action="{{ route('admin.partenaires.delete', $partner['id']) }}" onsubmit="return confirm('Supprimer ce partenaire ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600">Supprimer</button>
                </form>
            </div>
        @empty
            <p class="px-6 py-4 text-sm text-neutral-400">Aucun partenaire pour l'instant.</p>
        @endforelse
    </div>
@endsection
