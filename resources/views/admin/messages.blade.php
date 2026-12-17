@extends('admin.layout', ['title' => 'Messages de contact'])

@section('content')
    <h1 class="text-2xl font-bold">Messages de contact</h1>
    <div class="mt-6 divide-y divide-neutral-200 rounded-xl bg-white shadow-sm">
        @forelse ($messages as $m)
            <div class="px-6 py-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <p class="font-semibold">{{ $m['nom'] }}</p>
                    @if (! empty($m['created_at']))
                        <p class="text-xs text-neutral-400">{{ \Carbon\Carbon::parse($m['created_at'])->timezone('Africa/Porto-Novo')->locale('fr')->isoFormat('D MMM YYYY, HH:mm') }}</p>
                    @endif
                </div>
                <a href="mailto:{{ $m['email'] }}" class="text-sm text-neutral-500 hover:underline">{{ $m['email'] }}</a>
                <p class="mt-2 whitespace-pre-line text-sm text-neutral-700">{{ $m['message'] }}</p>
            </div>
        @empty
            <p class="px-6 py-4 text-sm text-neutral-400">Aucun message pour l'instant.</p>
        @endforelse
    </div>
@endsection
