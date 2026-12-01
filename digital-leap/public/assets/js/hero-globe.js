/* Landing seal: the same flag sphere the splash draws, turning slowly.
 *
 * The supplied static image under the canvas is the first paint and the
 * fallback. The loop stops when the seal leaves the viewport or the tab is
 * hidden, so a visitor reading further down the page is not paying for it.
 */
(function () {
    'use strict';

    var canvas = document.querySelector('[data-hero-globe]');
    if (!canvas || !window.LeapGlobe) { return; }

    var seal = canvas.parentNode;
    var root = document.documentElement;
    var calm = root.getAttribute('data-reduce-motion') === 'on'
        || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    var globe = window.LeapGlobe.create(canvas, {
        size: 300,
        spin: 0.14,
        tilt: -0.16,
        fps: 18,
        reducedMotion: calm,
        onReady: function () { seal.classList.add('is-live'); }
    });

    if (globe === null) { return; }

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    globe.resume();
                } else {
                    globe.pause();
                }
            });
        }, { threshold: 0.05 }).observe(seal);
    }
}());
