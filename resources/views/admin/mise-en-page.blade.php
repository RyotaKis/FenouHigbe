@extends('admin.layout', ['title' => 'Mise en page — Accueil'])

@php($labels = \App\Support\HomeLayout::LABELS)

@section('content')
    <h1 class="text-2xl font-bold">Mise en page — Accueil</h1>
    <p class="mt-2 max-w-2xl text-sm text-neutral-500">Le hero (le tout premier écran) reste toujours en tête de page. Pour les chapitres suivants, réordonne-les avec les flèches ou masque-en certains sans les supprimer.</p>

    <ul class="mt-6 divide-y divide-neutral-200 rounded-xl bg-white shadow-sm">
        @foreach ($layout['order'] as $index => $key)
            @php($hidden = in_array($key, $layout['hidden'], true))
            <li class="flex items-center justify-between gap-4 px-6 py-4 {{ $hidden ? 'opacity-50' : '' }}">
                <div>
                    <p class="font-semibold">{{ $labels[$key] ?? $key }}</p>
                    @if ($hidden)<p class="text-xs uppercase tracking-caps text-neutral-400">Masqué</p>@endif
                </div>
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.mise-en-page.move', [$key, 'up']) }}">
                        @csrf
                        <button type="submit" @disabled($index === 0) aria-label="Monter" class="rounded-md border border-neutral-200 px-2.5 py-1.5 text-sm disabled:opacity-30">↑</button>
                    </form>
                    <form method="POST" action="{{ route('admin.mise-en-page.move', [$key, 'down']) }}">
                        @csrf
                        <button type="submit" @disabled($index === count($layout['order']) - 1) aria-label="Descendre" class="rounded-md border border-neutral-200 px-2.5 py-1.5 text-sm disabled:opacity-30">↓</button>
                    </form>
                    <form method="POST" action="{{ route('admin.mise-en-page.toggle', $key) }}">
                        @csrf
                        <button type="submit" class="rounded-md border border-neutral-200 px-3 py-1.5 text-sm font-medium text-neutral-600 hover:bg-neutral-50">{{ $hidden ? 'Afficher' : 'Masquer' }}</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
@endsection
