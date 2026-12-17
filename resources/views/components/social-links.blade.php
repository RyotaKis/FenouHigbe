@props(['links' => [], 'variant' => 'light', 'size' => 'sm'])

@php
    $icons = [
        'facebook' => 'fab-facebook-f',
        'instagram' => 'fab-instagram',
        'tiktok' => 'fab-tiktok',
        'whatsapp' => 'fab-whatsapp',
        'youtube' => 'fab-youtube',
        'linkedin' => 'fab-linkedin-in',
    ];
    $labels = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'tiktok' => 'TikTok',
        'whatsapp' => 'WhatsApp',
        'youtube' => 'YouTube',
        'linkedin' => 'LinkedIn',
    ];
    $dim = $size === 'sm' ? 'h-8 w-8' : 'h-9 w-9';
    $icon = $size === 'sm' ? 'h-3 w-3' : 'h-3.5 w-3.5';
    $style = $variant === 'dark'
        ? 'border-white/20 text-white/70 hover:border-brand-yellow hover:text-brand-yellow'
        : 'border-stone-200 text-stone-500 hover:border-brand-orange hover:text-brand-orange';
@endphp

<ul {{ $attributes->class('flex gap-3') }}>
    @foreach ($links as $link)
        <li>
            <a
                href="{{ $link['href'] }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="{{ $labels[$link['platform']] }}"
                class="flex items-center justify-center border transition-colors {{ $dim }} {{ $style }}"
            >
                @svg($icons[$link['platform']], $icon . ' fill-current', ['aria-hidden' => 'true'])
            </a>
        </li>
    @endforeach
</ul>
