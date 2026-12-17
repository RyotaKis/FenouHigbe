@extends('admin.layout', ['title' => 'Contenu des pages'])

@section('content')
    <h1 class="text-2xl font-bold">Contenu des pages</h1>
    <p class="mt-2 text-sm text-neutral-500">Modifie les textes et images de chaque page du site public, sans toucher au code. Les champs laissés vides gardent le contenu par défaut du site.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        @foreach ($pages as $page)
            @php($n = count($page['sections']))
            <a href="{{ route('admin.contenu.page', $page['slug']) }}" class="rounded-xl bg-white p-6 shadow-sm transition hover:shadow-md">
                <p class="font-semibold">{{ $page['label'] }}</p>
                <p class="mt-1 text-sm text-neutral-500">{{ $n }} section{{ $n > 1 ? 's' : '' }} éditable{{ $n > 1 ? 's' : '' }}</p>
            </a>
        @endforeach
    </div>
@endsection
