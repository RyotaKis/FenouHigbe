@props(['value', 'label', 'tone' => 'light'])

<div {{ $attributes }}>
    <p
        x-data="statCounter(@js($value))"
        class="tabular-nums whitespace-nowrap font-display text-[1.6rem] font-bold leading-none tracking-tight sm:text-4xl xl:text-5xl {{ $tone === 'dark' ? 'text-brand-yellow' : 'text-stone-950' }}"
    >{{ $value }}</p>
    <p class="mt-3 text-[11px] font-semibold uppercase leading-snug tracking-caps {{ $tone === 'dark' ? 'text-white/60' : 'text-stone-500' }}">
        {{ $label }}
    </p>
</div>
