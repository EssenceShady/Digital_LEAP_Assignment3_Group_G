/* Landing seal and dashboard seal: the same flag sphere the splash draws,
 * turning slowly. The supplied static image under each canvas is the first
 * paint and the fallback. A loop stops when its seal leaves the viewport or
 * the tab is hidden, so a reader further down a page is not paying for it.
 */
(function () {
    'use strict';

    if (!window.LeapGlobe) { return; }

    var root = document.documentElement;
    var calm = root.getAttribute('data-reduce-motion') === 'on'
        || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    var seals = [];

    function mount(canvas, size) {
        var seal = canvas.parentNode;
        var globe = window.LeapGlobe.create(canvas, {
            size: size,
            spin: 0.14,
            tilt: -0.16,
            fps: 18,
            reducedMotion: calm,
            onReady: function () { seal.classList.add('is-live'); }
        });
        if (globe === null) { return; }
        seals.push({ seal: seal, globe: globe, visible: true });
    }

    Array.prototype.forEach.call(document.querySelectorAll('[data-hero-globe]'), function (canvas) {
        mount(canvas, 300);
    });
    Array.prototype.forEach.call(document.querySelectorAll('[data-dash-globe]'), function (canvas) {
        mount(canvas, 216);
    });

    if (seals.length === 0) { return; }

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                seals.forEach(function (item) {
                    if (item.seal !== entry.target) { return; }
                    item.visible = entry.isIntersecting;
                    if (item.visible && !document.hidden) { item.globe.resume(); }
                    else { item.globe.pause(); }
                });
            });
        }, { threshold: 0.05 });
        seals.forEach(function (item) { observer.observe(item.seal); });
    }

    document.addEventListener('visibilitychange', function () {
        seals.forEach(function (item) {
            if (document.hidden) { item.globe.pause(); }
            else if (item.visible) { item.globe.resume(); }
        });
    });
}());
