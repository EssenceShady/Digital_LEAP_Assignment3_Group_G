/* Digital LEAP splash globe wiring.
 *
 * The shared renderer in globe-sphere.js paints the sphere on the boot
 * overlay. This file mounts it, tells boot.js when the first frame is up and
 * stops the loop once the splash leaves.
 */
(function () {
    'use strict';

    var canvas = document.querySelector('[data-leap-globe]');
    var overlay = document.querySelector('[data-leap-boot]');
    var root = document.documentElement;

    /* The overlay markup sits in every page. Only paint the globe when this
       page actually booted; otherwise the hidden canvas would build an atlas
       and run a loop behind every screen for no reason. */
    if (!canvas || !overlay || !root.classList.contains('leap-booting')) { return; }

    var calm = root.getAttribute('data-reduce-motion') === 'on'
        || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    var announced = false;

    function announce() {
        if (announced) { return; }
        announced = true;
        document.dispatchEvent(new CustomEvent('leap:globe'));
    }

    /* Without the renderer there is nothing to draw, so the splash must still
       leave on time instead of holding the workspace behind an empty stage. */
    function showFallback() {
        announce();
    }

    function alive() {
        return overlay.isConnected && !overlay.hidden
            && root.classList.contains('leap-booting');
    }

    if (!window.LeapGlobe) { showFallback(); return; }

    window.LeapGlobe.create(canvas, {
        size: 520,
        drag: true,
        reducedMotion: calm,
        isAlive: alive,
        onFail: showFallback,
        onReady: announce
    });
}());
