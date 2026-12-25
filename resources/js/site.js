/* Public website. The student portal keeps using app.js. */
import Alpine from 'alpinejs';

const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const root = document.documentElement;

/* Rank: the chosen belt recolours the whole site and is remembered. */
Alpine.store('rank', {
    value: root.dataset.rank || 'white',
    set(rank) {
        if (rank === this.value) return;
        this.value = rank;
        root.dataset.rank = rank;
        try { localStorage.setItem('rank', rank); } catch { /* private mode */ }
        window.dispatchEvent(new CustomEvent('rankchange', { detail: rank }));
    },
});

Alpine.data('siteHeader', () => ({
    open: false,
    init() {
        this.$watch('open', (open) => { root.style.overflow = open ? 'hidden' : ''; });
        window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => { if (e.matches) this.open = false; });
    },
}));

/* Class finder: picks the best program for an age and a way of training. */
Alpine.data('classFinder', (programs) => ({
    programs,
    age: 27,
    style: 'gi',
    get match() {
        const fits = this.programs.filter((p) => this.age >= (p.min ?? 0) && this.age <= (p.max ?? 120));
        const score = (p) => {
            const women = /wom[ae]n/i.test(`${p.audience} ${p.name}`);
            const nogi = /no-?gi/i.test(p.name);
            if (this.style === 'women') return women ? 3 : nogi ? 0 : 1;
            if (women) return -1;
            return (this.style === 'nogi') === nogi ? 2 : 0;
        };
        return fits.sort((a, b) => score(b) - score(a))[0] ?? null;
    },
    get reason() {
        const p = this.match;
        if (!p) return 'We have no regular class for this age yet. Contact us and we will find a way in.';
        if (p.max && p.max < 18) return `At ${this.age}, you train with others your own age and size.`;
        if (this.style === 'women' && /wom[ae]n/i.test(`${p.audience} ${p.name}`)) return 'Women train with women here, at every level.';
        if (this.style === 'nogi' && /no-?gi/i.test(p.name)) return 'Shorts and a rash guard, no jacket to grab. Fast and athletic.';
        return 'Start in the gi. Grips slow things down, so the basics have time to sink in.';
    },
}));

/* Trial booking: the pass fills in while the visitor types. */
Alpine.data('trialPass', (sessions, selected, name) => ({
    sessions,
    selected: String(selected ?? ''),
    name: name ?? '',
    get session() {
        return this.sessions[this.selected] ?? null;
    },
}));

/* Rail: arrows, and dragging with a mouse. Touch uses the browser's own scrolling. */
Alpine.data('rail', () => ({
    atStart: true,
    atEnd: false,
    overflows: false,
    init() {
        const rail = this.$refs.rail;
        rail.addEventListener('scroll', () => this.measure(), { passive: true });
        new ResizeObserver(() => this.measure()).observe(rail);
        this.measure();
        this.drag(rail);
    },
    measure() {
        const { scrollLeft, scrollWidth, clientWidth } = this.$refs.rail;
        this.overflows = scrollWidth - clientWidth > 4;
        this.atStart = scrollLeft < 4;
        this.atEnd = scrollLeft > scrollWidth - clientWidth - 4;
        this.$refs.rail.classList.toggle('is-draggable', this.overflows);
    },
    /* Scroll positions at which each card rests against the left edge */
    stops() {
        const rail = this.$refs.rail;
        const end = rail.scrollWidth - rail.clientWidth;
        const cards = [...rail.querySelectorAll('li')];
        return cards.map((card) => Math.min(end, card.offsetLeft - cards[0].offsetLeft));
    },
    glide(left) {
        this.$refs.rail.scrollTo({ left, behavior: still ? 'auto' : 'smooth' });
    },
    /* Move by as many cards as are fully visible */
    step(direction) {
        const rail = this.$refs.rail;
        const stops = this.stops();
        const card = stops[1] || rail.clientWidth;
        const target = rail.scrollLeft + direction * Math.max(1, Math.floor(rail.clientWidth / card) - 1) * card;
        this.glide(nearest(stops, target));
    },
    drag(rail) {
        let from = null;
        let moved = false;
        let speed = 0;
        let settle;

        const tighten = () => { if (!from) rail.classList.remove('is-loose'); };
        rail.addEventListener('scrollend', tighten);

        rail.addEventListener('pointerdown', (e) => {
            moved = false;
            if (e.pointerType !== 'mouse' || e.button !== 0 || !this.overflows || e.target.closest('video, iframe')) return;
            from = { x: e.clientX, left: rail.scrollLeft, lastX: e.clientX, time: e.timeStamp };
            speed = 0;
        });
        window.addEventListener('pointermove', (e) => {
            if (!from) return;
            if (!moved) {
                if (Math.abs(e.clientX - from.x) < 6) return;
                moved = true;
                clearTimeout(settle);
                rail.classList.add('is-loose', 'is-dragging');
            }
            const elapsed = e.timeStamp - from.time;
            if (elapsed > 0) speed = (from.lastX - e.clientX) / elapsed;
            from.lastX = e.clientX;
            from.time = e.timeStamp;
            rail.scrollLeft = from.left + from.x - e.clientX;
        });
        const release = (e) => {
            if (!from) return;
            const flick = e.timeStamp - from.time < 80 ? speed * 220 : 0;
            from = null;
            if (!moved) return;
            rail.classList.remove('is-dragging');
            this.glide(nearest(this.stops(), rail.scrollLeft + flick));
            settle = setTimeout(tighten, 900); // for browsers without scrollend
        };
        window.addEventListener('pointerup', release);
        window.addEventListener('pointercancel', release);

        /* Letting go of a drag must not press play */
        rail.addEventListener('click', (e) => {
            if (!moved) return;
            moved = false;
            e.preventDefault();
            e.stopPropagation();
        }, true);
        rail.addEventListener('dragstart', (e) => e.preventDefault());
    },
}));

const nearest = (stops, target) => stops.reduce((a, b) => (Math.abs(b - target) < Math.abs(a - target) ? b : a));

/* Video review: plays on request, and only one at a time. */
Alpine.data('clip', () => ({
    playing: false,
    failed: false,
    play() {
        const video = this.$refs.video;
        this.failed = false;
        this.playing = true;
        window.dispatchEvent(new CustomEvent('clip-play', { detail: this.$root }));
        if (!video) return; // social posts: the template creates their player
        video.play().catch((error) => {
            if (error.name === 'AbortError') return;
            this.stop();
            this.failed = true;
        });
        this.$nextTick(() => video.focus({ preventScroll: true }));
    },
    stop() {
        this.$refs.video?.pause();
        this.playing = false;
    },
}));

/* Phone showcase: tabs choose a screen, and a swipe on the phone does the same. */
Alpine.data('showcase', (count) => ({
    at: 0,
    from: null,
    grab(e) {
        this.from = e.clientX;
    },
    swipe(e) {
        if (this.from === null) return;
        const distance = e.clientX - this.from;
        this.from = null;
        if (Math.abs(distance) < 40) return;
        this.at = Math.max(0, Math.min(count - 1, this.at - Math.sign(distance)));
    },
}));

window.Alpine = Alpine;
Alpine.start();

/* Headline: two lines wrestle for width as the pointer moves. */
document.querySelectorAll('[data-grapple]').forEach((el) => {
    if (still || !window.matchMedia('(pointer: fine)').matches) return;
    let queued = false;
    window.addEventListener('pointermove', (e) => {
        if (queued || window.scrollY > window.innerHeight) return;
        queued = true;
        requestAnimationFrame(() => {
            queued = false;
            el.style.setProperty('--push', (e.clientX / window.innerWidth).toFixed(3));
        });
    }, { passive: true });
});

/* Cards that lean towards the pointer */
if (!still) {
    document.querySelectorAll('[data-lean]').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
            if (e.pointerType !== 'mouse') return;
            const r = el.getBoundingClientRect();
            el.style.setProperty('--lx', ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
            el.style.setProperty('--ly', ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
        });
        el.addEventListener('pointerleave', () => {
            el.style.setProperty('--lx', 0);
            el.style.setProperty('--ly', 0);
        });
    });
}

/* Sections marked data-enter bring their cards in once. */
if (!still && 'IntersectionObserver' in window) {
    const arrivals = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
        if (!isIntersecting) return;
        target.classList.remove('is-waiting');
        arrivals.unobserve(target);
    }), { rootMargin: '0px 0px -20% 0px' });
    document.querySelectorAll('[data-enter]').forEach((el) => {
        if (el.getBoundingClientRect().top < window.innerHeight) return;
        el.classList.add('is-waiting');
        arrivals.observe(el);
    });
}

/* The 3D code is only downloaded on pages that show a belt. */
const stages = document.querySelectorAll('[data-belt]');
if (stages.length) {
    import('./belt.js')
        .then(({ mountBelt }) => stages.forEach((host) => mountBelt(host, { rank: Alpine.store('rank').value, still })))
        .catch((error) => console.warn('3D belt unavailable:', error));
}
