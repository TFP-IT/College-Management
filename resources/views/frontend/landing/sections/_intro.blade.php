{{--
    Landing page loader: crest inside a gold progress ring, once per session.
    Progress follows real readiness (page parsed, crest, fonts, hero poster).
    Any click, key, scroll or touch skips it. No JS or reduced motion: never shown.
    The script is inline so it does not wait for the deferred page scripts.
--}}
<div class="mc-intro" aria-hidden="true" data-intro data-poster="{{ asset('frontend/mcc/img/hero-poster.webp') }}">
    <div class="mc-intro-panel mc-intro-panel--accent"></div>
    <div class="mc-intro-panel">
        <div class="mc-intro-body">
            <div class="mc-intro-emblem">
                <svg viewBox="0 0 200 200" focusable="false">
                    <circle class="mc-intro-track" cx="100" cy="100" r="96"/>
                    <circle class="mc-intro-ring" cx="100" cy="100" r="96" pathLength="100" data-intro-ring/>
                </svg>
                <img src="{{ asset('frontend/mcc/img/logo-512.webp') }}" alt="" width="216" height="216" fetchpriority="high" data-intro-crest>
            </div>
            <p class="mc-intro-name">Maestro Crown School &amp; College</p>
        </div>
        <p class="mc-intro-foot">Savar, Dhaka <i></i> Since 2014</p>
    </div>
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
        var ring = el.querySelector('[data-intro-ring]');
        var total = 4, ready = 0, shown = 0, began = null, finished = false;
        var events = ['pointerdown', 'keydown', 'wheel', 'touchstart'];

        root.classList.add('intro-play');
        window.mcIntroPending = true; // landing.js holds the hero entrance until we lift

        function mark() { ready++; }
        function track(img) {
            if (img.complete) { mark(); return; }
            img.addEventListener('load', mark, { once: true });
            img.addEventListener('error', mark, { once: true });
        }
        track(el.querySelector('[data-intro-crest]'));
        var poster = new Image(); poster.src = el.getAttribute('data-poster'); track(poster);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(mark, mark); else mark();
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mark, { once: true }); else mark();

        function lift() {
            window.mcIntroPending = false;
            document.dispatchEvent(new CustomEvent('mc:intro-done'));
        }
        function finish(skipped) {
            if (finished) return;
            finished = true;
            events.forEach(function (name) { window.removeEventListener(name, skip); });
            ring.style.strokeDashoffset = 0;
            setTimeout(function () {
                el.classList.add('is-done');
                setTimeout(lift, 300);
                setTimeout(function () { el.remove(); root.classList.remove('intro-play'); }, 1200);
            }, skipped ? 0 : 220);
        }
        function skip() { finish(true); }
        function frame(now) {
            if (finished) return;
            if (began === null) began = now;
            var t = now - began;
            var goal = t >= MAX ? 1 : Math.min(t / MIN, 0.12 + 0.88 * ready / total);
            shown = Math.min(goal, shown + Math.max((goal - shown) * 0.2, 0.012));
            ring.style.strokeDashoffset = 100 * (1 - shown);
            if (shown >= 0.999) finish(false); else requestAnimationFrame(frame);
        }

        events.forEach(function (name) { window.addEventListener(name, skip, { passive: true }); });
        requestAnimationFrame(frame);
        setTimeout(skip, MAX + 800); // animation frames pause in background tabs
    })();
</script>
