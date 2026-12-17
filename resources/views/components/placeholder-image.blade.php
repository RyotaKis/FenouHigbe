@props(['description', 'aspectRatio' => '4/3', 'seed' => null])

@php
    $gradients = [
        'linear-gradient(135deg, var(--color-ink) 0%, var(--color-brand-brown) 100%)',
        'linear-gradient(135deg, var(--color-brand-orange) 0%, var(--color-brand-yellow) 100%)',
        'linear-gradient(135deg, var(--color-brand-brown) 0%, var(--color-ink) 100%)',
        'linear-gradient(135deg, var(--color-brand-yellow) 0%, var(--color-brand-orange) 100%)',
    ];
    $hash = 0;
    foreach (mb_str_split($seed ?? $description) as $char) {
        $hash = ($hash * 31 + mb_ord($char)) % 4294967296;
    }
    $dots = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40'%3E%3Ccircle cx='2' cy='2' r='2' fill='%23ffffff' fill-opacity='0.18'/%3E%3C/svg%3E";
@endphp

<div
    role="img"
    aria-label="{{ $description }}"
    {{ $attributes->class('relative overflow-hidden') }}
    style="aspect-ratio: {{ $aspectRatio }}; background-image: {{ $gradients[$hash % 4] }}, url(&quot;{{ $dots }}&quot;); background-size: cover, 40px 40px;"
></div>
