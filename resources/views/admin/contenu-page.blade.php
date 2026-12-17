@extends('admin.layout', ['title' => $page['label']])

@php($input = 'mt-1 w-full rounded-md border border-neutral-300 px-3 py-2')

@section('content')
    <a href="{{ route('admin.contenu') }}" class="text-sm text-neutral-500 hover:text-neutral-900">← Toutes les pages</a>
    <h1 class="mt-2 text-2xl font-bold">{{ $page['label'] }}</h1>

    <div class="mt-6 flex flex-col gap-6">
        @foreach ($page['sections'] as $section)
            @if ($section['kind'] === 'list')
                @php($items = $content[$section['key']]['items'] ?? [])
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="font-semibold">{{ $section['label'] }}</p>
                    <p class="mt-1 text-xs text-neutral-400">Tant que cette liste est vide, le site affiche son contenu par défaut. Dès qu'un élément est ajouté ici, il remplace entièrement la liste par défaut.</p>

                    @if (count($items) > 0)
                        <ul class="mt-4 divide-y divide-neutral-200">
                            @foreach ($items as $index => $item)
                                <li class="flex items-start justify-between gap-4 py-3">
                                    <div class="min-w-0 text-sm">
                                        @foreach ($section['fields'] as $field)
                                            @if (! empty($item[$field['key']]))
                                                <p class="break-words"><span class="text-neutral-400">{{ $field['label'] }} : </span>{{ $item[$field['key']] }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                    <form method="POST" action="{{ route('admin.contenu.delete', [$page['slug'], $section['key'], $index]) }}" onsubmit="return confirm('Supprimer cet élément ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="shrink-0 text-sm text-red-600">Supprimer</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <form method="POST" action="{{ route('admin.contenu.add', [$page['slug'], $section['key']]) }}" class="mt-4 grid gap-3 border-t border-neutral-100 pt-4 sm:grid-cols-2">
                        @csrf
                        @foreach ($section['fields'] as $field)
                            @include('admin.content-field', ['value' => '', 'wide' => $field['type'] !== 'text'])
                        @endforeach
                        <button type="submit" class="w-fit rounded-full bg-brand-green px-6 py-2 text-sm font-semibold text-white sm:col-span-2">Ajouter « {{ $section['itemLabel'] }} »</button>
                    </form>
                </div>
            @else
                @php($current = $content[$section['key']] ?? [])
                <form method="POST" action="{{ route('admin.contenu.save', [$page['slug'], $section['key']]) }}" class="grid gap-4 rounded-xl bg-white p-6 shadow-sm">
                    @csrf
                    <p class="font-semibold">{{ $section['label'] }}</p>
                    @foreach ($section['fields'] as $field)
                        @include('admin.content-field', ['value' => $current[$field['key']] ?? '', 'wide' => false])
                    @endforeach
                    <button type="submit" class="w-fit rounded-full bg-brand-green px-6 py-2 font-semibold text-white">Enregistrer</button>
                </form>
            @endif
        @endforeach
    </div>
@endsection
