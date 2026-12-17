@extends('admin.layout', ['title' => 'Tableau de bord'])

@section('content')
    <h1 class="text-2xl font-bold">Vue d'ensemble</h1>
    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach ($tiles as $label => $value)
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <p class="text-2xl font-black">{{ $value }}</p>
                <p class="mt-1 text-sm text-neutral-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>
@endsection
