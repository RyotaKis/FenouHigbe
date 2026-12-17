@extends('admin.layout', ['title' => 'Chiffres clés'])

@section('content')
    <h1 class="text-2xl font-bold">Chiffres clés</h1>

    <form method="POST" action="{{ route('admin.chiffres') }}" class="mt-6 flex flex-wrap items-end gap-4 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label class="text-sm font-medium" for="valeur">Valeur</label>
            <input id="valeur" name="valeur" required maxlength="30" placeholder="12" class="mt-1 w-32 rounded-md border border-neutral-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium" for="label">Label</label>
            <input id="label" name="label" required maxlength="120" placeholder="villes visitées" class="mt-1 w-64 max-w-full rounded-md border border-neutral-300 px-3 py-2">
        </div>
        <button type="submit" class="rounded-full bg-brand-green px-6 py-2 font-semibold text-white">Ajouter</button>
    </form>

    <div class="mt-8 divide-y divide-neutral-200 rounded-xl bg-white shadow-sm">
        @forelse ($stats as $stat)
            <div class="flex items-center justify-between px-6 py-4">
                <p><span class="font-black">{{ $stat['valeur'] }}</span> <span class="text-neutral-500">{{ $stat['label'] }}</span></p>
                <form method="POST" action="{{ route('admin.chiffres.delete', $stat['id']) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600">Supprimer</button>
                </form>
            </div>
        @empty
            <p class="px-6 py-4 text-sm text-neutral-400">Aucun chiffre pour l'instant.</p>
        @endforelse
    </div>
@endsection
