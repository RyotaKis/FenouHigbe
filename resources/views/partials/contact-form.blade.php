@php
    $lineInput = 'mt-1 w-full border-0 border-b-2 border-dashed border-brand-brown/30 bg-transparent px-0 py-2 text-brand-brown placeholder:text-brand-brown/35 focus:border-brand-orange focus:outline-none focus:ring-0';
@endphp

{{-- Formulaire de contact présenté comme une carte postale --}}
<div x-data="contactForm" class="postcard relative overflow-hidden rounded-sm bg-[#fffaf0] shadow-warm">
    {{-- Liseré « par avion » --}}
    <div class="postcard-border h-2.5" aria-hidden="true"></div>

    <template x-if="status === 'sent'">
        <div class="relative flex min-h-80 flex-col items-center justify-center gap-4 p-8 text-center">
            <x-postmark id="postmark-sent" label="ENVOYÉ" class="stamp-in h-32 w-32 text-brand-orange" />
            <p class="font-marker text-3xl text-brand-brown sm:text-4xl">Bien reçu, merci !</p>
            <p class="max-w-sm font-medium text-brand-brown/75">Ta carte est arrivée chez nous. On te répond très vite.</p>
            <button type="button" @click="status = 'idle'" class="mt-2 text-xs font-semibold uppercase tracking-caps text-brand-orange underline-offset-4 hover:underline">Écrire une autre carte</button>
        </div>
    </template>

    <form x-show="status !== 'sent'" action="{{ route('contact.send') }}" method="POST" @submit.prevent="submit" class="grid gap-8 p-6 sm:p-8 md:grid-cols-[1.25fr_1fr] md:gap-0">
        @csrf
        {{-- Pot de miel : un robot remplit ce champ invisible, un humain jamais --}}
        <input type="text" name="site_web" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute left-[-9999px] h-0 w-0 opacity-0">

        {{-- Côté gauche : le message --}}
        <div class="order-2 md:order-1 md:border-r-2 md:border-dashed md:border-brand-brown/20 md:pr-8">
            <p class="font-marker text-2xl text-brand-brown sm:text-3xl">Chère équipe Fenou,</p>
            <label class="sr-only" for="message">Message</label>
            <textarea id="message" name="message" rows="7" required maxlength="3000" placeholder="Écris ton message ici…"
                class="postcard-lines mt-3 w-full resize-none border-0 bg-transparent px-0 text-brand-brown placeholder:text-brand-brown/35 focus:outline-none focus:ring-0"></textarea>
        </div>

        {{-- Côté droit : timbre, cachet et « adresse » de l'expéditeur --}}
        <div class="order-1 flex flex-col md:order-2 md:pl-8">
            <div class="flex items-start justify-between gap-4">
                <x-postmark id="postmark-year" :label="date('Y')" class="h-20 w-20 -rotate-12 text-brand-brown/25 sm:h-24 sm:w-24" />
                <div class="stamp rotate-3 transition-transform duration-300 hover:rotate-0 hover:scale-105">
                    <div class="flex h-24 w-20 flex-col items-center justify-between bg-brand-yellow p-2">
                        <img src="/logo/fenou-higbe-dark.png" alt="" width="64" height="40" class="h-auto w-14">
                        <span class="text-[9px] font-bold uppercase tracking-caps text-brand-brown">Bénin</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 space-y-5 md:mt-auto">
                <p class="text-[11px] font-semibold uppercase tracking-caps text-brand-orange">De la part de</p>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-caps text-brand-brown/60" for="nom">Nom</label>
                    <input id="nom" name="nom" required maxlength="100" placeholder="Ton nom" class="{{ $lineInput }}">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-caps text-brand-brown/60" for="email">E-mail</label>
                    <input id="email" name="email" type="email" required maxlength="254" placeholder="toi@exemple.com" class="{{ $lineInput }}">
                </div>
            </div>
        </div>

        <div class="order-3 flex flex-wrap items-center gap-4 md:col-span-2 md:mt-8">
            <button type="submit" :disabled="status === 'loading'"
                class="rounded-full bg-ink px-7 py-3 text-sm font-semibold uppercase tracking-caps text-brand-yellow transition-transform hover:-translate-y-0.5 disabled:opacity-60"
                x-text="status === 'loading' ? 'On poste ta carte…' : 'Poster ma carte ✉'">Poster ma carte ✉</button>
            <p x-show="status === 'error'" x-cloak class="text-sm font-medium text-red-700">La carte n'est pas partie, réessaie dans un instant.</p>
        </div>
    </form>
</div>
