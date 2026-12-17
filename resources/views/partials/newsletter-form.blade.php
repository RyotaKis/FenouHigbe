<div x-data="newsletterForm">
    <p x-show="status === 'sent'" x-cloak class="text-sm text-brand-yellow">Inscription confirmée !</p>

    <form
        x-show="status !== 'sent'"
        action="{{ route('newsletter') }}"
        method="POST"
        @submit.prevent="submit"
        class="flex w-full max-w-xs flex-col gap-2 text-sm"
    >
        @csrf
        {{-- Pot de miel : un robot remplit ce champ invisible, un humain jamais --}}
        <input type="text" name="site_web" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute left-[-9999px] h-0 w-0 opacity-0">
        <label for="newsletter-email">Newsletter</label>
        <div class="flex gap-2">
            <input
                id="newsletter-email"
                name="email"
                type="email"
                required
                placeholder="ton@email.com"
                class="w-full rounded-md border border-stone-700 bg-stone-900 px-3 py-2 text-white placeholder:text-stone-500"
            >
            <button
                type="submit"
                :disabled="status === 'loading'"
                class="shrink-0 rounded-md bg-brand-yellow px-3 py-2 font-semibold text-stone-950 disabled:opacity-60"
            >OK</button>
        </div>
        <p x-show="status === 'error'" x-cloak class="text-xs text-red-400" x-text="message">Une erreur est survenue.</p>
    </form>
</div>
