@extends('admin.layout', ['title' => 'Éditions du Tour'])

@php($statusLabel = ['a_venir' => 'À venir', 'en_cours' => 'En cours', 'terminee' => 'Terminée'])

@section('content')
    <h1 class="text-2xl font-bold">Éditions du Tour</h1>
    <p class="mt-2 text-sm text-neutral-500">Le statut (À venir, En cours, Terminée) est calculé automatiquement à partir des dates.</p>

    @if (count($editions) === 0)
        <p class="mt-4 rounded-lg bg-amber-50 p-4 text-sm text-amber-900">
            Aucune édition enregistrée : le site affiche pour l'instant le calendrier par défaut. Pour le rendre modifiable ici,
            exécute le fichier <code class="mx-1">supabase/seed-editions-2026.sql</code> dans Supabase (SQL Editor) ou ajoute les éditions ci-dessous.
        </p>
    @endif

    <form method="POST" action="{{ route('admin.editions') }}" class="mt-6 grid gap-4 rounded-xl bg-white p-6 shadow-sm sm:grid-cols-2">
        @csrf
        @include('admin.edition-fields', ['edition' => null])
        <button type="submit" class="w-fit rounded-full bg-brand-green px-6 py-2 font-semibold text-white sm:col-span-2">Ajouter l'édition</button>
    </form>

    <div class="mt-8 divide-y divide-neutral-200 rounded-xl bg-white shadow-sm">
        @foreach ($editions as $edition)
            <details class="group px-6 py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                    <div>
                        <p class="font-semibold">{{ $edition['ville'] }}</p>
                        <p class="text-sm text-neutral-500">{{ $edition['date_debut'] }} → {{ $edition['date_fin'] }} · {{ $statusLabel[$edition['statut']] }}</p>
                    </div>
                    <span class="text-sm text-brand-green group-open:hidden">Modifier</span>
                    <span class="hidden text-sm text-neutral-500 group-open:inline">Fermer</span>
                </summary>
                <form method="POST" action="{{ route('admin.editions.update', $edition['id']) }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf @method('PUT')
                    @include('admin.edition-fields', ['edition' => $edition])
                    <button type="submit" class="w-fit rounded-full bg-brand-green px-6 py-2 font-semibold text-white">Enregistrer</button>
                </form>
                <form method="POST" action="{{ route('admin.editions.delete', $edition['id']) }}" class="mt-3" onsubmit="return confirm('Supprimer cette édition et ses photos ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600">Supprimer cette édition</button>
                </form>
            </details>
        @endforeach
    </div>
@endsection
