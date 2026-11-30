{{--
    Landing page loader, once per session: the crest sits inside a gold progress
    ring, then the crest and name glide into their places in the header.
    Progress follows real readiness (page parsed, crest, fonts, hero poster).
    A click or key skips ahead; scroll or touch fades it out at once.
    No JS or reduced motion: never shown. Inline so it does not wait for deferred scripts.
--}}
<div class="mc-intro" aria-hidden="true" data-intro data-poster="{{ asset('frontend/mcc/img/hero-poster.webp') }}">
    <div class="mc-intro-bg"></div>
    <div class="mc-intro-body">
        <div class="mc-intro-emblem">
            <svg viewBox="0 0 200 200" focusable="false">
                <circle class="mc-intro-track" cx="100" cy="100" r="96"/>
                <circle class="mc-intro-ring" cx="100" cy="100" r="96" pathLength="100" data-intro-ring/>
                <circle class="mc-intro-head" cx="196" cy="100" r="3" data-intro-head/>
            </svg>
            <img src="{{ asset('frontend/mcc/img/logo-512.webp') }}" alt="" width="216" height="216" fetchpriority="high" data-intro-crest>
        </div>
        <p class="mc-intro-name" data-intro-name>Maestro Crown School &amp; College</p>
    </div>
    <p class="mc-intro-foot">Savar, Dhaka <i></i> Since 2014</p>
</div>
<script>
    (function () {
        var root = document.documentElement;
        var el = document.querySelector('[data-intro]');
        try {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || sessionStorage.getItem('mc-intro')) { el.remove(); return; }
            sessionStorage.setItem('mc-intro', '1');
        } catch (e) { el.remove(); return; }

        var MIN = 900, MAX = 3200; // ms: long enough to read, never longer than MAX
        var ring = el.querySelector('[data-intro-ring]'), head = el.querySelector('[data-intro-head]');
        var crest = el.querySelector('[data-intro-crest]'), name = el.querySelector('[data-intro-name]');
        var total = 4, ready = 0, shown = 0, began = null, finished = false;
        var events = ['pointerdown', 'keydown', 'wheel', 'touchstart'];

        root.classList.add('intro-play', 'intro-hide-crest', 'intro-hide-name');
        window.mcIntroPending = true; // landing.js holds the hero entrance until we say so

        function mark() { ready++; }
        function track(img) {
            if (img.complete) { mark(); return; }
            img.addEventListener('load', mark, { once: true });
            img.addEventListener('error', mark, { once: true });
        }
        track(crest);
        var poster = new Image(); poster.src = el.getAttribute('data-poster'); track(poster);
        // The name appears only once its typeface is in, so it never swaps font on screen.
        function showName() { el.classList.add('has-font'); }
        if (document.fonts && document.fonts.load) {
            var done = function () { showName(); mark(); };
            document.fonts.load('600 32px Fraunces').then(done, done);
        } else { showName(); mark(); }
        setTimeout(showName, 700);
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mark, { once: true }); else mark();

        function paint(p) {
            ring.style.strokeDashoffset = 100 * (1 - p);
            head.style.transform = 'rotate(' + (360 * p) + 'deg)';
        }
        function lines(node) {
            var range = document.createRange();
            range.selectNodeContents(node);
            return range.getClientRects();
        }
        function glide(node, from, to) {
            var x = to.left + to.width / 2 - from.left - from.width / 2;
            var y = to.top + to.height / 2 - from.top - from.height / 2;
            node.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + (to.width / from.width) + ')';
        }
        function exit(fly) {
            var logo = document.querySelector('.mc-header .mc-brand img');
            var title = document.querySelector('.mc-header .mc-brand-name');
            fly = fly && logo && title && window.scrollY < 4;
            // Narrow headers wrap the name onto two lines: then only the crest travels.
            var flyName = fly && lines(title).length === 1;

            el.classList.add('is-done', fly ? 'is-flying' : 'is-fading');
            if (!flyName) { el.classList.add('is-name-static'); root.classList.remove('intro-hide-name'); }
            if (fly) {
                var from = crest.getBoundingClientRect(); // also commits the starting styles
                glide(crest, from, logo.getBoundingClientRect());
                if (flyName) glide(name, lines(name)[0], lines(title)[0]);
            } else {
                root.classList.remove('intro-hide-crest');
            }
            setTimeout(function () {
                window.mcIntroPending = false;
                document.dispatchEvent(new CustomEvent('mc:intro-done'));
            }, fly ? 350 : 0);
            setTimeout(function () {
                root.classList.remove('intro-play', 'intro-hide-crest', 'intro-hide-name');
                el.remove();
            }, fly ? 900 : 450); // 900: both have landed
        }
        function finish(fly, hold) {
            if (finished) return;
            finished = true;
            events.forEach(function (type) { window.removeEventListener(type, skip); });
            paint(1);
            showName();
            setTimeout(function () { exit(fly); }, hold);
        }
        function skip(e) { finish(!e || e.type === 'pointerdown' || e.type === 'keydown', 0); }
        function frame(now) {
            if (finished) return;
            if (began === null) began = now;
            var t = now - began;
            var goal = t >= MAX ? 1 : Math.min(t / MIN, 0.12 + 0.88 * ready / total);
            shown = Math.min(goal, shown + Math.max((goal - shown) * 0.2, 0.012));
            paint(shown);
            if (shown >= 0.999) finish(true, 180); else requestAnimationFrame(frame);
        }

        events.forEach(function (type) { window.addEventListener(type, skip, { passive: true }); });
        requestAnimationFrame(frame);
        setTimeout(function () { finish(false, 0); }, MAX + 800); // animation frames pause in background tabs
    })();
</script>
