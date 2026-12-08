/* Class routine page: class / group / day switches and the live "now" state, in Dhaka time. */
(function () {
    'use strict';
    var data = window.MCC_ROUTINE;
    var box = document.querySelector('[data-rt]');
    if (!data || !box) return;

    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
    var toMin = function (hhmm) { var p = hhmm.split(':'); return +p[0] * 60 + +p[1]; };
    var pretty = function (hhmm) {
        var m = toMin(hhmm), h = Math.floor(m / 60), mm = m % 60;
        return ((h + 11) % 12 + 1) + ':' + (mm < 10 ? '0' : '') + mm + (h < 12 ? ' AM' : ' PM');
    };
    var store = function (k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } };

    /* ── Class switch ── */
    var classBtns = $$('[data-rt-class-btn]', box);
    var setClass = function (key) {
        box.setAttribute('data-rt-class-current', key);
        classBtns.forEach(function (b) { b.setAttribute('aria-selected', b.getAttribute('data-rt-class-btn') === key ? 'true' : 'false'); });
        $$('[data-rt-panel]', box).forEach(function (p) { p.hidden = p.getAttribute('data-rt-panel') !== key; });
        store('mcc.routine.class', key);
        if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    };
    classBtns.forEach(function (b) { b.addEventListener('click', function () { setClass(b.getAttribute('data-rt-class-btn')); }); });

    /* ── Group filter ── */
    var groupBtns = $$('[data-rt-group-btn]', box);
    var setGroup = function (key) {
        box.setAttribute('data-rt-group', key);
        groupBtns.forEach(function (b) {
            var on = b.getAttribute('data-rt-group-btn') === key;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        store('mcc.routine.group', key);
    };
    groupBtns.forEach(function (b) { b.addEventListener('click', function () { setGroup(b.getAttribute('data-rt-group-btn')); }); });

    /* ── Day tabs (mobile agenda) ── */
    var setDay = function (key) {
        $$('[data-rt-day-btn]', box).forEach(function (b) { b.setAttribute('aria-selected', b.getAttribute('data-rt-day-btn') === key ? 'true' : 'false'); });
        $$('[data-rt-list]', box).forEach(function (l) { l.hidden = l.getAttribute('data-rt-list') !== key; });
    };
    $$('[data-rt-day-btn]', box).forEach(function (b) { b.addEventListener('click', function () { setDay(b.getAttribute('data-rt-day-btn')); }); });

    var savedClass = store('mcc.routine.class');
    if (savedClass && box.querySelector('[data-rt-panel="' + savedClass + '"]')) setClass(savedClass);
    var savedGroup = store('mcc.routine.group');
    if (savedGroup && box.querySelector('[data-rt-group-btn="' + savedGroup + '"]')) setGroup(savedGroup);

    /* ── Live state ── */
    var dayKeys = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
    var periods = data.periods;
    var classPeriods = periods.filter(function (p) { return !p['break']; });
    var dayStart = toMin(periods[0].start), dayEnd = toMin(periods[periods.length - 1].end);

    var dhakaNow = function () {
        var parts = {};
        new Intl.DateTimeFormat('en-GB', { timeZone: data.tz, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
            .formatToParts(new Date()).forEach(function (p) { parts[p.type] = p.value; });
        return { day: parts.weekday.slice(0, 3).toLowerCase(), min: +parts.hour * 60 + +parts.minute };
    };
    var subjectAt = function (classKey, day, periodKey) {
        var i = classPeriods.findIndex(function (p) { return p.key === periodKey; });
        var row = data.classes[classKey].week[day];
        return row && i > -1 ? row[i] : '';
    };
    var nextSchoolDay = function (from) {
        var i = dayKeys.indexOf(from);
        for (var n = 1; n <= 7; n++) { var d = dayKeys[(i + n) % 7]; if (data.days.indexOf(d) > -1) return d; }
        return data.days[0];
    };
    var periodName = function (p) { return p.special ? 'Special class' : p.label + ' period'; };

    var el = {
        status: box.ownerDocument.querySelector('[data-rt-status]'),
        clock: box.ownerDocument.querySelector('[data-rt-clock]'),
        meter: box.ownerDocument.querySelector('[data-rt-meter]'),
        live: box.ownerDocument.querySelector('[data-rt-live]'),
        when: $$('[data-rt-when]'),
        classes: $$('[data-rt-class]')
    };
    var firstRun = true;

    var tick = function () {
        var now = dhakaNow();
        var isSchoolDay = data.days.indexOf(now.day) > -1;
        var inHours = isSchoolDay && now.min >= dayStart && now.min < dayEnd;
        var current = inHours ? periods.find(function (p) { return now.min >= toMin(p.start) && now.min < toMin(p.end); }) : null;

        // Grid highlights
        $$('.is-today, .is-now').forEach(function (n) { n.classList.remove('is-today', 'is-now'); });
        if (isSchoolDay) {
            $$('[data-rt-day="' + now.day + '"], [data-rt-day-btn="' + now.day + '"]', box).forEach(function (n) { n.classList.add('is-today'); });
        }
        if (current) {
            $$('[data-rt-day="' + now.day + '"] [data-rt-cell="' + current.key + '"], [data-rt-list="' + now.day + '"] [data-rt-cell="' + current.key + '"]', box)
                .forEach(function (n) { n.classList.add('is-now'); });
            var bell = box.querySelector('[data-rt-bell="' + current.key + '"]');
            if (bell) {
                bell.classList.add('is-now');
                var pct = (now.min - toMin(current.start)) / (toMin(current.end) - toMin(current.start)) * 100;
                bell.style.setProperty('--pct', pct.toFixed(1) + '%');
            }
        }
        if (firstRun) { setDay(isSchoolDay ? now.day : nextSchoolDay(now.day)); firstRun = false; }

        // "Now" band
        var target, targetDay = now.day, label;
        if (current) {
            target = current;
            label = current['break'] ? 'Break time' : 'Now · ' + periodName(current);
        } else {
            if (isSchoolDay && now.min < dayStart) { target = classPeriods[0]; label = 'Starts today at ' + pretty(target.start); }
            else { targetDay = nextSchoolDay(now.day); target = classPeriods[0]; label = 'Next class · ' + data.dayNames[targetDay] + ', ' + pretty(target.start); }
        }
        el.live.hidden = !current;
        el.status.textContent = label;
        el.clock.textContent = current ? pretty(current.start) + ' – ' + pretty(current.end) : (isSchoolDay && now.min < dayStart ? 'Classes begin soon' : 'No classes right now');
        el.meter.style.width = inHours ? ((now.min - dayStart) / (dayEnd - dayStart) * 100).toFixed(1) + '%' : '0%';

        var showP = current && current['break'] ? classPeriods[classPeriods.findIndex(function (p) { return toMin(p.start) >= toMin(current.end); })] : target;
        el.when.forEach(function (w) { w.textContent = current && !current['break'] ? '· now' : '· ' + periodName(showP); });
        el.classes.forEach(function (n) {
            n.textContent = subjectAt(n.getAttribute('data-rt-class'), current && !current['break'] ? now.day : targetDay, showP.key) || '—';
        });
    };
    tick();
    setInterval(tick, 30000);
})();
