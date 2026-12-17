@extends('admin.layout', ['title' => 'Newsletter'])

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">Newsletter</h1>
        <div class="flex items-center gap-4">
            <p class="text-sm text-neutral-500">{{ count($subscribers) }} abonné(s)</p>
            @if (count($subscribers) > 0)
                <a href="{{ route('admin.newsletter.csv') }}" class="rounded-full border border-neutral-300 px-4 py-1.5 text-sm font-medium hover:bg-neutral-100">Télécharger en CSV</a>
            @endif
        </div>
    </div>

    <div class="mt-6 divide-y divide-neutral-200 rounded-xl bg-white shadow-sm">
        @forelse ($subscribers as $s)
            <p class="px-6 py-3 text-sm">{{ $s['email'] }}</p>
        @empty
            <p class="px-6 py-4 text-sm text-neutral-400">Aucun abonné pour l'instant.</p>
        @endforelse
    </div>
@endsection
