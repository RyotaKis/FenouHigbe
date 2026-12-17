@props(['image', 'alt' => '', 'imageSide' => 'left'])

{{--
    Texte + photo.
    - Ordinateur : photo à côté du texte.
    - Mobile/tablette : le texte passe par-dessus la photo (voile marron).
--}}
<div class="reveal relative overflow-hidden rounded-2xl shadow-warm lg:grid lg:grid-cols-2 lg:items-center lg:gap-12 lg:overflow-visible lg:rounded-none lg:shadow-none">
    <div class="absolute inset-0 lg:relative lg:inset-auto lg:aspect-4/5 lg:overflow-hidden lg:rounded-2xl lg:shadow-warm {{ $imageSide === 'left' ? 'lg:order-first' : 'lg:order-last' }}">
        <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
        <div aria-hidden="true" class="absolute inset-0 bg-linear-to-t from-ink/90 via-ink/65 to-ink/30 lg:hidden"></div>
    </div>
    <div class="relative px-5 py-10 text-white sm:px-8 sm:py-14 lg:p-0 lg:text-stone-900">
        {{ $slot }}
    </div>
</div>
