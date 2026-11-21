import './bootstrap';
import Alpine from 'alpinejs';
import { initMadarGlobe } from './madar-globe';

window.Alpine = Alpine;
window.initMadarGlobe = initMadarGlobe;

/* ------------------------------------------------------------------ *
 * MADAR Theme Engine — Light / Dark / System
 * ------------------------------------------------------------------ */

Alpine.data('madarTheme', () => ({
    mode: localStorage.getItem('madar-theme') || 'system',
    open: false,
    init() {
        this.apply();
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (this.mode === 'system') this.apply();
        });
    },
    setMode(newMode) {
        this.mode = newMode;
        localStorage.setItem('madar-theme', newMode);
        this.apply();
        this.open = false;
    },
    apply() {
        let isDark = false;
        if (this.mode === 'dark') {
            isDark = true;
        } else if (this.mode === 'light') {
            isDark = false;
        } else {
            isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }
        document.documentElement.dataset.theme = this.mode;
        document.documentElement.classList.toggle('dark', isDark);
        window.dispatchEvent(new CustomEvent('madar:theme-changed', { detail: { mode: this.mode, isDark } }));
    }
}));

/* ------------------------------------------------------------------ *
 * Alpine components — existing public/customer/admin behaviour
 * ------------------------------------------------------------------ */

Alpine.data('copyable', (value = '') => ({
    value,
    copied: false,
    async copy() {
        try {
            await navigator.clipboard.writeText(String(this.value));
            this.copied = true;
            window.setTimeout(() => { this.copied = false; }, 2000);
        } catch (error) {
            this.copied = false;
        }
    },
}));

Alpine.data('sidebar', () => ({
    open: false,
    toggle() { this.open = !this.open; },
    close() { this.open = false; },
}));

Alpine.data('madarHeader', () => ({
    scrolled: false,
    mobileOpen: false,
    languageOpen: false,
    currencyOpen: false,
    init() {
        this.onScroll();
        window.addEventListener('scroll', () => this.onScroll(), { passive: true });
        window.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                this.mobileOpen = false;
                this.languageOpen = false;
                this.currencyOpen = false;
            }
        });
    },
    onScroll() { this.scrolled = window.scrollY > 12; },
    toggleMobile() { this.mobileOpen = !this.mobileOpen; },
    closeMobile() { this.mobileOpen = false; },
}));

/* Elegant search sheet connected to the signature hero. */
Alpine.data('madarSearch', (initial = 'packages') => ({
    tab: initial,
    open: false,
    select(tab) { this.tab = tab; this.open = true; },
    toggle() { this.open = !this.open; },
    close() { this.open = false; },
}));

/* MADAR ORBIT — DB-linked mood discovery. Buttons are real links; the JS
   only enhances them by setting an active state and revealing the matching
   package rail. No package data lives in JavaScript. */
Alpine.data('madarMood', (initial = '') => ({
    mood: initial,
    select(mood) {
        this.mood = this.mood === mood ? '' : mood;
        window.dispatchEvent(new CustomEvent('madar:mood', { detail: { mood: this.mood } }));
    },
    clear() {
        this.mood = '';
        window.dispatchEvent(new CustomEvent('madar:mood', { detail: { mood: '' } }));
    },
}));

Alpine.data('madarToast', () => ({
    message: '',
    tone: 'success',
    visible: false,
    init() {
        window.addEventListener('madar:toast', (event) => {
            this.message = String(event.detail?.message ?? '');
            this.tone = event.detail?.tone === 'error' ? 'error' : 'success';
            this.visible = this.message !== '';
            window.setTimeout(() => { this.visible = false; }, 4000);
        });
    },
}));

/* Newsletter UI is intentionally non-persistent until a real mailing provider is connected. */
Alpine.data('madarNewsletter', () => ({
    submit(event) {
        const form = event.currentTarget;
        window.madarToast(form.dataset.demoMessage || '', 'success');
        form.reset();
    },
}));

Alpine.start();

/* ------------------------------------------------------------------ *
 * MADAR Motion Language — see docs/MADAR_MOTION_SYSTEM.md
 * ------------------------------------------------------------------ */

const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/* Hero choreography starts only after the DOM is ready. CSS keeps layers
   hidden until `.is-ready`, so no flash of unstyled/unsequenced content. */
const markReady = () => root.classList.add('is-ready');
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', markReady, { once: true });
} else {
    markReady();
}

/* Scroll reveal — one-shot, grouped, never dependent on JS for access. */
const revealSelectors = '.reveal:not(.is-visible), .reveal-image:not(.is-visible)';

if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.02, rootMargin: '100px 0px 100px 0px' });

    const observeReveals = () => {
        document.querySelectorAll(revealSelectors).forEach((node) => revealObserver.observe(node));
    };
    observeReveals();
    window.addEventListener('madar:content', observeReveals);
} else {
    document.querySelectorAll(revealSelectors).forEach((node) => node.classList.add('is-visible'));
}

/* MADAR ORBIT — measure each path so stroke drawing is exact at any size. */
const sizeOrbits = () => {
    document.querySelectorAll('.orbit-mark .orbit-path').forEach((path) => {
        try {
            const length = path.getTotalLength();
            if (Number.isFinite(length) && length > 0) {
                path.style.setProperty('--orbit-length', String(Math.ceil(length)));
            }
        } catch (error) {
            /* Non-path elements or detached SVGs: leave the CSS fallback. */
        }
    });
};
sizeOrbits();
window.addEventListener('load', sizeOrbits, { once: true });
window.addEventListener('resize', sizeOrbits, { passive: true });

/* Animated counters — only for clearly labelled local/demo statistics. */
const formatNumber = (value) => new Intl.NumberFormat(root.lang || 'en').format(value);

const animateCounter = (node) => {
    const target = Number(node.dataset.counter || '0');
    const suffix = node.dataset.suffix || '';
    if (!Number.isFinite(target)) return;

    if (reduceMotion.matches) {
        node.textContent = formatNumber(target) + suffix;
        return;
    }

    const duration = 1100;
    const started = performance.now();
    const frame = (now) => {
        const progress = Math.min((now - started) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        node.textContent = formatNumber(Math.round(target * eased)) + suffix;
        if (progress < 1) requestAnimationFrame(frame);
    };
    requestAnimationFrame(frame);
};

if ('IntersectionObserver' in window) {
    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            animateCounter(entry.target);
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.5 });
    document.querySelectorAll('[data-counter]').forEach((node) => counterObserver.observe(node));
} else {
    document.querySelectorAll('[data-counter]').forEach(animateCounter);
}

/* Subtle hero parallax — disabled for reduced motion and always passive. */
const heroMedia = document.querySelector('[data-hero-parallax]');
if (heroMedia && !reduceMotion.matches) {
    let ticking = false;
    const move = () => {
        const offset = Math.min(window.scrollY * 0.1, 120);
        heroMedia.style.transform = `translate3d(0, ${offset}px, 0) scale(1.04)`;
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(move);
    }, { passive: true });
}

/* Image fallback: never leave a broken image icon as the permanent result. */
document.addEventListener('error', (event) => {
    const image = event.target;
    if (!(image instanceof HTMLImageElement) || image.dataset.fallbackApplied === '1') return;

    const fallback = image.dataset.fallback || '/images/fallback.svg';
    image.dataset.fallbackApplied = '1';
    image.dataset.originalSrc = image.currentSrc || image.src;

    if (fallback && !image.src.endsWith(fallback)) {
        image.src = fallback;
        image.classList.add('img-fallback');
    }

    console.warn('[MADAR image] source failed; fallback applied.', {
        source: image.dataset.originalSrc,
        fallback,
    });
}, true);

/* Remove image skeletons once the real image is painted. */
document.addEventListener('load', (event) => {
    const image = event.target;
    if (!(image instanceof HTMLImageElement)) return;
    const skeleton = image.closest('[data-image-skeleton]');
    if (skeleton) skeleton.classList.remove('is-loading');
}, true);

/* Mood selection announces state to the package rail without blocking the
   real navigation links — the underlying packages come from the database. */
window.addEventListener('madar:mood', (event) => {
    const mood = String(event.detail?.mood ?? '');
    document.querySelectorAll('[data-mood-group]').forEach((group) => {
        const matches = mood === '' || group.dataset.moodGroup === mood;
        group.hidden = !matches;
        if (matches) group.classList.add('is-visible');
    });
});

/* Header shadow state also fed by Alpine, kept here for no-JS contexts. */
const header = document.querySelector('.site-header');
if (header) {
    const syncHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();
}

/* Toast helper available to inline scripts without allowing inline handlers. */
window.madarToast = (message, tone = 'success') => {
    window.dispatchEvent(new CustomEvent('madar:toast', { detail: { message, tone } }));
};

/* Initialize MADAR 3D Globe when canvas container is present */
const startGlobe = () => {
    if (document.getElementById('madar-globe-canvas')) {
        initMadarGlobe('madar-globe-canvas', 'madar-globe-hud');
    }
};
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startGlobe, { once: true });
} else {
    startGlobe();
}
window.addEventListener('madar:content', startGlobe);
