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
    // The static globe is painted under the canvas from the first frame, so
    // the hold can start as soon as the splash has been seen once. It starts
    // earlier if the live sphere paints first (splash-globe.js announces
    // 'leap:globe'), and the ceiling below closes the splash if neither
    // signal arrives. Five seconds then run from the anchor, not from load,
    // so a slow phone still gets the full hold without a blank stage.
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

    function anchorNow() {
        if (anchor) { return; }
        anchor = Date.now();
        var wait = Math.min(MIN, Math.max(1200, 9000 - (anchor - started)));
        window.setTimeout(leave, wait);
    }

    document.addEventListener('leap:globe', anchorNow, { once: true });

    // Two frames put the first painted splash on screen before the clock
    // starts; one frame would run before that paint commits.
    window.requestAnimationFrame(function () {
        window.requestAnimationFrame(anchorNow);
    });

    window.setTimeout(function () {
        if (anchor) { return; }
        anchor = Date.now();
        leave();
    }, MAX);
}());