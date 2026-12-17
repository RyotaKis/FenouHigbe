import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import { compressImage } from './compress-image';

/*
 * Comportements interactifs du site (remplacent les composants React
 * de l'ancienne version). Chaque bloc est branché dans les vues Blade
 * avec x-data="nom(...)".
 */

/** En-tête : se cache quand on descend, revient dès qu'on remonte. */
Alpine.data('siteHeader', (isHome = false) => ({
    hidden: false,
    pastHero: !isHome,
    lastY: 0,
    frame: 0,
    init() {
        this.lastY = window.scrollY;
        this.update();
        window.addEventListener('scroll', () => {
            if (!this.frame) this.frame = requestAnimationFrame(() => this.update());
        }, { passive: true });
    },
    update() {
        this.frame = 0;
        const y = window.scrollY;
        const delta = y - this.lastY;
        if (y < 80) {
            this.hidden = false;
            this.lastY = y;
        } else if (Math.abs(delta) > 8) {
            this.hidden = delta > 0;
            this.lastY = y;
        }
        // Sur l'accueil, le compte à rebours de la barre n'apparaît qu'après le hero
        if (isHome) {
            const hero = document.getElementById('hero');
            this.pastHero = hero ? hero.getBoundingClientRect().bottom <= 72 : true;
        }
    },
}));

/** Compte à rebours jusqu'à une date ISO (barre de navigation et hero). */
Alpine.data('countdown', (targetIso) => ({
    ready: false,
    fini: false,
    jours: 0,
    heures: 0,
    minutes: 0,
    secondes: 0,
    init() {
        this.tick();
        setInterval(() => this.tick(), 1000);
    },
    tick() {
        const diff = Math.max(0, new Date(targetIso).getTime() - Date.now());
        this.jours = Math.floor(diff / 86_400_000);
        this.heures = Math.floor((diff / 3_600_000) % 24);
        this.minutes = Math.floor((diff / 60_000) % 60);
        this.secondes = Math.floor((diff / 1_000) % 60);
        this.fini = diff === 0;
        this.ready = true;
    },
    pad(value) {
        return this.ready ? String(value).padStart(2, '0') : '--';
    },
}));

/** Menu mobile (tiroir à droite). */
Alpine.data('mobileNav', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    close() {
        this.open = false;
        this.$refs.trigger?.focus();
    },
    init() {
        this.$watch('open', (open) => {
            document.documentElement.style.overflow = open ? 'hidden' : '';
        });
    },
}));

/** Bouton « Réserver mon stand » flottant, masqué au-dessus du hero de l'accueil. */
Alpine.data('stickyCta', (isHome = false) => ({
    visible: !isHome,
    init() {
        if (!isHome) return;
        const update = () => {
            this.visible = window.scrollY > window.innerHeight * 0.7;
        };
        update();
        window.addEventListener('scroll', update, { passive: true });
    },
}));

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Chiffre clé qui défile de 0 à sa valeur (« +500 », « 1 200 »…). La valeur
 * finale est déjà dans le HTML (visible sans JavaScript, lisible par Google) :
 * l'animation ne se joue que si le chiffre est encore hors de l'écran.
 */
Alpine.data('statCounter', (raw) => ({
    init() {
        const match = String(raw).match(/^([^\d]*)([\d\s]+)([\s\S]*)$/);
        if (!match || reducedMotion()) return;
        const [, prefix, numberPart, suffix] = match;
        const digits = numberPart.replace(/\s/g, '');
        if (!digits) return;
        const target = parseInt(digits, 10);
        const grouped = numberPart.includes(' ');
        const leadingZero = digits.length > 1 && digits.startsWith('0');
        const format = (n) => {
            let s = String(Math.round(n));
            if (leadingZero) s = s.padStart(digits.length, '0');
            if (grouped) s = s.replace(/\B(?=(\d{3})+(?!\d))/g, '\u00a0');
            return prefix + s + suffix;
        };

        if (this.$el.getBoundingClientRect().top <= window.innerHeight) return;
        this.$el.textContent = format(0);

        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            observer.disconnect();
            const start = performance.now();
            const step = (now) => {
                const t = Math.min((now - start) / 1400, 1);
                this.$el.textContent = format(target * (1 - Math.pow(1 - t, 3)));
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }, { rootMargin: '-10% 0px' });
        observer.observe(this.$el);
    },
}));

/** Bouton « aimanté » qui suit légèrement la souris. */
Alpine.data('magnetic', () => ({
    style: '',
    move(event) {
        if (reducedMotion()) return;
        const rect = event.currentTarget.getBoundingClientRect();
        const x = (event.clientX - rect.left - rect.width / 2) * 0.35;
        const y = (event.clientY - rect.top - rect.height / 2) * 0.35;
        this.style = `transform: translate(${x}px, ${y}px)`;
    },
    reset() {
        this.style = '';
    },
}));

/** Carte qui s'incline en 3D sous la souris, avec un reflet doré. */
Alpine.data('tilt', (max = 8) => ({
    style: '',
    glow: '',
    move(event) {
        if (reducedMotion()) return;
        const rect = this.$el.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width;
        const y = (event.clientY - rect.top) / rect.height;
        this.style = `transform: perspective(800px) rotateX(${(0.5 - y) * 2 * max}deg) rotateY(${(x - 0.5) * 2 * max}deg)`;
        this.glow = `background: radial-gradient(240px circle at ${x * 100}% ${y * 100}%, color-mix(in oklab, var(--color-brand-yellow) 18%, transparent), transparent 70%)`;
    },
    reset() {
        this.style = '';
    },
}));

/** Image qui glisse plus lentement que la page (désactivé sur mobile). */
Alpine.data('parallax', (offset = 40) => ({
    y: 0,
    init() {
        if (reducedMotion() || window.matchMedia('(max-width: 767px)').matches) return;
        const update = () => {
            const rect = this.$el.getBoundingClientRect();
            const progress = (window.innerHeight - rect.top) / (window.innerHeight + rect.height);
            this.y = (Math.min(1, Math.max(0, progress)) * 2 - 1) * offset;
        };
        update();
        window.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
    },
}));

/** Trait orange qui se remplit le long d'une frise au fil du défilement. */
Alpine.data('timelineProgress', () => ({
    scale: 0,
    init() {
        if (reducedMotion()) {
            this.scale = 1;
            return;
        }
        const update = () => {
            const rect = this.$el.getBoundingClientRect();
            const start = window.innerHeight * 0.8;
            const end = window.innerHeight * 0.6;
            const progress = (start - rect.top) / (rect.height + start - end);
            this.scale = Math.min(1, Math.max(0, progress));
        };
        update();
        window.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
    },
}));

/** Visionneuse photo plein écran (galerie, initiatives). */
Alpine.data('lightbox', () => ({
    photos: [],
    index: -1,
    get current() {
        return this.photos[this.index] ?? null;
    },
    show(photos, index = 0) {
        this.photos = photos;
        this.index = index;
        // Une image après : la fiche qui vient de se fermer rend d'abord le défilement.
        requestAnimationFrame(() => {
            if (this.current) document.documentElement.style.overflow = 'hidden';
        });
    },
    close() {
        this.index = -1;
        document.documentElement.style.overflow = '';
    },
    next() {
        if (this.photos.length) this.index = (this.index + 1) % this.photos.length;
    },
    prev() {
        if (this.photos.length) this.index = (this.index - 1 + this.photos.length) % this.photos.length;
    },
}));

/** Page Initiatives : filtre par catégorie et fiche « En savoir plus ». */
Alpine.data('initiatives', () => ({
    filter: 'toutes',
    fiche: null, // index de l'initiative ouverte
    open(index) {
        this.fiche = index;
    },
    closeFiche() {
        this.fiche = null;
    },
    visible(category) {
        return this.filter === 'toutes' || this.filter === category;
    },
}));

/** Formulaire de contact « carte postale ». */
Alpine.data('contactForm', () => ({
    status: 'idle',
    async submit(event) {
        const form = event.target;
        this.status = 'loading';
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            if (!res.ok) throw new Error('request failed');
            form.reset();
            this.status = 'sent';
        } catch {
            this.status = 'error';
        }
    },
}));

/** Inscription à la newsletter. */
Alpine.data('newsletterForm', () => ({
    status: 'idle',
    message: '',
    async submit(event) {
        const form = event.target;
        this.status = 'loading';
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                this.status = 'error';
                this.message = {
                    rate_limited: 'Trop de tentatives, réessaie dans quelques minutes.',
                    invalid_email: 'Adresse e-mail invalide.',
                }[data.error] ?? 'Une erreur est survenue, réessaie dans un instant.';
                return;
            }
            form.reset();
            this.status = 'sent';
        } catch {
            this.status = 'error';
            this.message = 'Une erreur est survenue, réessaie dans un instant.';
        }
    },
}));

/**
 * Admin : champ image. L'image est réduite et recompressée dans le
 * navigateur (ce qui retire aussi les données EXIF : lieu, appareil…)
 * avant d'être envoyée au serveur.
 */
Alpine.data('imageField', (current = '') => ({
    url: current,
    uploading: false,
    error: '',
    async pick(event) {
        const file = event.target.files?.[0];
        if (!file) return;
        this.uploading = true;
        this.error = '';
        try {
            this.url = await uploadImage(file, 'contenu');
        } catch (e) {
            this.error = e.message;
        } finally {
            this.uploading = false;
            event.target.value = '';
        }
    },
}));

/** Admin : envoi de plusieurs photos dans la galerie d'une édition. */
Alpine.data('galleryUploader', () => ({
    editionId: '',
    files: [],
    done: 0,
    uploading: false,
    error: '',
    async send() {
        if (!this.editionId || !this.files.length) return;
        this.uploading = true;
        this.error = '';
        this.done = 0;
        try {
            for (const file of this.files) {
                const url = await uploadImage(file, `galerie/${this.editionId}`);
                const res = await fetch('/admin/galerie/photos', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() },
                    body: JSON.stringify({ edition_id: this.editionId, url, alt: file.name.replace(/\.[^.]+$/, '') }),
                });
                if (!res.ok) throw new Error((await res.json().catch(() => ({}))).error ?? 'Enregistrement de la photo impossible.');
                this.done++;
            }
            window.location.reload();
        } catch (e) {
            this.error = e.message;
            this.uploading = false;
        }
    },
}));

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function uploadImage(file, folder) {
    const blob = await compressImage(file);
    const body = new FormData();
    body.append('image', blob, file.name.replace(/\.[^.]+$/, '') + '.jpg');
    body.append('folder', folder);
    const res = await fetch('/admin/upload', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.error ?? 'Envoi de l\'image impossible.');
    return data.url;
}

Alpine.plugin(focus);
window.Alpine = Alpine;
Alpine.start();
