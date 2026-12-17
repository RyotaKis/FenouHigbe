@extends('layouts.site')

@section('content')
    @include('home.hero', ['hero' => $content['hero'] ?? null])

    {{-- Chapitres dans l'ordre choisi dans l'admin (Mise en page) --}}
    @foreach ($chapters as $chapter)
        @include("home.chapters.{$chapter}")
    @endforeach
@endsection
