<div class="flex items-center justify-center {{ $venture['darkImage'] ? 'bg-brown' : 'bg-white' }} {{ $class }}">
    @if ($venture['image'])
        <img src="{{ $venture['image'] }}" alt="" loading="lazy" class="max-h-full w-auto object-contain">
    @else
        <span class="font-display text-4xl font-black text-brand-orange">{{ mb_strtoupper(mb_substr($venture['name'], 0, 2)) }}</span>
    @endif
</div>
