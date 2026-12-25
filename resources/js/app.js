import './bootstrap';
import Alpine from 'alpinejs';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/* --------------------------------------------------------------------------
 * Scroll reveal
 * Usage:
 *   <div class="reveal-up">…</div>
 *   <div data-stagger="90"> <div class="reveal-up">…</div> … </div>
 * Children of [data-stagger] receive an incremental --reveal-delay.
 * Animations play once, then the observer lets go of the element.
 * ------------------------------------------------------------------------ */
function initReveal() {
    document.querySelectorAll('[data-stagger]').forEach((group) => {
        const step = parseInt(group.dataset.stagger, 10) || 90;
        const base = parseInt(group.dataset.staggerBase, 10) || 0;
        group.querySelectorAll(':scope > [class*="reveal-"]').forEach((el, i) => {
            el.style.setProperty('--reveal-delay', `${base + i * step}ms`);
        });
    });

    const targets = document.querySelectorAll('[class*="reveal-"]');

    if (reduceMotion.matches || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.12 },
    );

    targets.forEach((el) => observer.observe(el));

    // Safety net: anything still hidden after load (e.g. very tall elements
    // that never hit the threshold) becomes visible.
    window.addEventListener('load', () => {
        setTimeout(() => {
            targets.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    el.classList.add('is-visible');
                }
            });
        }, 400);
    });
}

/* --------------------------------------------------------------------------
 * Restrained hero parallax (desktop pointer devices only)
 * ------------------------------------------------------------------------ */
function initParallax() {
    const items = document.querySelectorAll('[data-parallax]');
    if (!items.length || reduceMotion.matches) return;

    const desktop = window.matchMedia('(min-width: 1024px) and (pointer: fine)');
    let ticking = false;

    const update = () => {
        ticking = false;
        if (!desktop.matches) {
            items.forEach((el) => (el.style.transform = ''));
            return;
        }
        const y = window.scrollY;
        items.forEach((el) => {
            const speed = parseFloat(el.dataset.parallax) || 0.15;
            // Only animate while the hero is on screen
            if (y < window.innerHeight * 1.2) {
                el.style.transform = `translate3d(0, ${(y * speed).toFixed(1)}px, 0)`;
            }
        });
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        },
        { passive: true },
    );
    desktop.addEventListener?.('change', update);
    update();
}

/* --------------------------------------------------------------------------
 * Alpine components
 * ------------------------------------------------------------------------ */

// Sticky header: transparent over a hero, solid once the page scrolls.
Alpine.data('siteHeader', (overHero = false) => ({
    open: false,
    scrolled: false,
    overHero,
    get solid() {
        return this.open || this.scrolled || !this.overHero;
    },
    init() {
        const onScroll = () => (this.scrolled = window.scrollY > 24);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        this.$watch('open', (value) => {
            document.documentElement.style.overflow = value ? 'hidden' : '';
        });
        window.matchMedia('(min-width: 768px)').addEventListener?.('change', (e) => {
            if (e.matches) this.open = false;
        });
    },
}));

// Sliding active-link indicator for the desktop navigation.
Alpine.data('navIndicator', () => ({
    x: 0,
    w: 0,
    visible: false,
    init() {
        this.$nextTick(() => this.reset());
        document.fonts?.ready.then(() => this.reset());
        window.addEventListener('resize', () => this.reset(), { passive: true });
    },
    moveTo(el) {
        if (!el) return;
        this.x = el.offsetLeft;
        this.w = el.offsetWidth;
        this.visible = true;
    },
    reset() {
        const active = this.$el.querySelector('[aria-current="page"]');
        if (active) {
            this.moveTo(active);
        } else {
            this.visible = false;
        }
    },
}));

// Simple accessible carousel (used for testimonials when reviews exist).
Alpine.data('carousel', (count = 0) => ({
    index: 0,
    count,
    prev() {
        this.index = (this.index - 1 + this.count) % this.count;
    },
    next() {
        this.index = (this.index + 1) % this.count;
    },
    go(i) {
        this.index = i;
    },
}));

// Counts a number up once when it scrolls into view.
Alpine.data('countUp', (target = 0, duration = 1400) => ({
    value: reduceMotion.matches ? target : 0,
    init() {
        if (reduceMotion.matches || !('IntersectionObserver' in window)) {
            this.value = target;
            return;
        }
        const io = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            io.disconnect();
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 4);
                this.value = Math.round(target * eased);
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }, { threshold: 0.5 });
        io.observe(this.$el);
    },
}));

window.Alpine = Alpine;
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initReveal();
        initParallax();
    });
} else {
    initReveal();
    initParallax();
}
