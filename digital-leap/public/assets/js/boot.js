/* Digital LEAP boot splash.
 *
 * Loaded synchronously from <head> so the overlay exists from the first paint.
 * It runs once per tab: the marker is written to sessionStorage straight away,
 * and the overlay is display:none unless html has .leap-booting, so ordinary
 * in-app navigations never flash it. With no storage or no JavaScript the
 * splash is simply skipped and the page behaves exactly as before.
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var KEY = 'leap.booted';
    var booted = false;

    try { booted = window.sessionStorage.getItem(KEY) === '1'; } catch (error) { booted = true; }
    if (booted) { return; }

    var calm = root.getAttribute('data-reduce-motion') === 'on'
        || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    // splash-globe.js announces 'leap:globe' once the first globe frame is on
    // screen. The five seconds run from that moment, so a slow phone still
    // gets the full hold instead of watching an empty stage; the ceiling stops
    // a very slow build from trapping the workspace, and the no-globe timer
    // below closes the splash if the globe never arrives at all.
    var MIN = calm ? 600 : 5000;
    var MAX = calm ? 1600 : 6500;
    var started = Date.now();
    var leaving = false;
    var anchor = 0;

    root.classList.add('leap-booting');
    try { window.sessionStorage.setItem(KEY, '1'); } catch (error) { /* no storage */ }

    function leave() {
        if (leaving) { return; }
        leaving = true;
        var overlay = document.querySelector('[data-leap-boot]');
        root.classList.remove('leap-booting');
        if (!overlay) { return; }
        overlay.classList.add('is-leaving');
        window.setTimeout(function () {
            overlay.hidden = true;
        }, calm ? 0 : 500);
    }

    document.addEventListener('leap:globe', function () {
        if (anchor) { return; }
        anchor = Date.now();
        var wait = Math.min(MIN, Math.max(1200, 9000 - (anchor - started)));
        window.setTimeout(leave, wait);
    }, { once: true });

    window.setTimeout(function () {
        if (anchor) { return; }
        anchor = Date.now();
        leave();
    }, MAX);
}());