<x-chapter-section tone="gold" class="text-center">
    <div class="reveal" style="--reveal-delay: 10%">
        <blockquote class="mx-auto mt-6 max-w-4xl font-display text-3xl leading-tight sm:text-5xl">
            @if (! empty($content['manifeste']['quote']))
                {{ $content['manifeste']['quote'] }}
            @else
                &laquo; Ce n'est pas un simple événement. C'est un <span class="italic underline decoration-2 underline-offset-8">mouvement</span>. &raquo;
            @endif
        </blockquote>
    </div>
</x-chapter-section>
