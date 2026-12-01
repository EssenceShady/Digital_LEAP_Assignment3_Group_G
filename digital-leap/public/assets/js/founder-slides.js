/* Founder band: the four supplied portraits of Tan Sri Limkokwing crossfade
 * behind the quote. The first frame stays put when motion is reduced or the
 * device asks for it, and the loop stops while the band is off-screen or the
 * tab is hidden, so a reader lower down the page pays nothing for it.
 */
(function () {
    'use strict';

    var root = document.querySelector('[data-founder-slides]');
    if (root === null) { return; }

    var slides = root.querySelectorAll('.founder-slide');
    if (slides.length < 2) { return; }

    var calm = document.documentElement.getAttribute('data-reduce-motion') === 'on'
        || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    if (calm) { return; }

    var step = parseInt(root.getAttribute('data-founder-interval'), 10) || 7000;
    var current = 0;
    var timer = null;
    var visible = false;

    function show(next) {
        slides[current].classList.remove('is-active');
        slides[next].classList.add('is-active');
        current = next;
    }

    function start() {
        if (timer !== null || !visible || document.hidden) { return; }
        timer = window.setInterval(function () {
            show((current + 1) % slides.length);
        }, step);
    }

    function stop() {
        if (timer === null) { return; }
        window.clearInterval(timer);
        timer = null;
    }

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            visible = entries[0].isIntersecting;
            if (visible) { start(); } else { stop(); }
        }, { threshold: 0.15 }).observe(root);
    } else {
        visible = true;
        start();
    }

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) { stop(); } else { start(); }
    });
}());
