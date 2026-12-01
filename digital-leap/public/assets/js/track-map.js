'use strict';

/*
 * Site map for student attendance. Everything is drawn locally from the saved
 * coordinates: a 500 m ring round the organisation's pin, the student's
 * recorded check-ins, and — after permission — a live position marker with an
 * accuracy circle. No tiles, no geocoding, no network beyond the page itself.
 */
(function () {
    var cards = document.querySelectorAll('[data-track-map]');
    if (!cards.length) { return; }

    var NS = 'http://www.w3.org/2000/svg';
    var W = 720;
    var H = 460;
    var PAD = 52;
    var TICKS = [25, 50, 100, 250, 500, 1000, 2000, 5000, 10000, 20000];
    var METRES_PER_DEG = 111320;

    function el(name, attrs) {
        var node = document.createElementNS(NS, name);
        if (attrs) {
            Object.keys(attrs).forEach(function (key) {
                node.setAttribute(key, attrs[key]);
            });
        }
        return node;
    }

    function label(value, attrs) {
        var text = el('text', attrs || {});
        text.appendChild(document.createTextNode(value));
        return text;
    }

    function formatDistance(metres) {
        if (!isFinite(metres)) { return ''; }
        return metres < 1000 ? Math.round(metres) + ' m' : (metres / 1000).toFixed(1) + ' km';
    }

    cards.forEach(function (card) {
        var svg = card.querySelector('[data-track-svg]');
        if (!svg) { return; }

        var siteLat = parseFloat(card.getAttribute('data-site-lat'));
        var siteLng = parseFloat(card.getAttribute('data-site-lng'));
        var ring = parseFloat(card.getAttribute('data-ring-m')) || 500;
        if (!isFinite(siteLat) || !isFinite(siteLng)) { return; }

        var events = [];
        try {
            var parsed = JSON.parse(card.getAttribute('data-events') || '[]');
            if (Array.isArray(parsed)) { events = parsed; }
        } catch (error) {
            events = [];
        }

        var readout = card.querySelector('[data-track-readout]');
        var locate = card.querySelector('[data-track-locate]');
        var mPerLng = METRES_PER_DEG * Math.cos(siteLat * Math.PI / 180);
        var you = null;
        var watchId = null;
        var lastWatchPaint = 0;

        function project(lat, lng) {
            return {
                x: (lng - siteLng) * mPerLng,
                y: (siteLat - lat) * METRES_PER_DEG
            };
        }

        function paint() {
            var points = [];
            events.forEach(function (event) {
                var lat = parseFloat(event.lat);
                var lng = parseFloat(event.lng);
                if (isFinite(lat) && isFinite(lng)) {
                    points.push({ metres: project(lat, lng), event: event });
                }
            });

            var minX = -ring;
            var maxX = ring;
            var minY = -ring;
            var maxY = ring;
            points.forEach(function (point) {
                minX = Math.min(minX, point.metres.x);
                maxX = Math.max(maxX, point.metres.x);
                minY = Math.min(minY, point.metres.y);
                maxY = Math.max(maxY, point.metres.y);
            });

            var youMetres = null;
            if (you !== null) {
                youMetres = project(you.lat, you.lng);
                minX = Math.min(minX, youMetres.x);
                maxX = Math.max(maxX, youMetres.x);
                minY = Math.min(minY, youMetres.y);
                maxY = Math.max(maxY, youMetres.y);
            }

            var pad = Math.max(ring * 0.18, 45);
            minX -= pad;
            maxX += pad;
            minY -= pad;
            maxY += pad;

            var ppm = Math.min((W - PAD * 2) / (maxX - minX), (H - PAD * 2) / (maxY - minY));
            var midX = (minX + maxX) / 2;
            var midY = (minY + maxY) / 2;

            function sx(metres) { return W / 2 + (metres - midX) * ppm; }
            function sy(metres) { return H / 2 - (metres - midY) * ppm; }

            var paintGroup = svg.querySelector('[data-track-paint]');
            if (!paintGroup) {
                paintGroup = el('g', { 'data-track-paint': '' });
                svg.appendChild(paintGroup);
            }
            while (paintGroup.firstChild) {
                paintGroup.removeChild(paintGroup.firstChild);
            }

            var ringX = sx(0);
            var ringY = sy(0);
            var ringR = ring * ppm;

            paintGroup.appendChild(el('circle', {
                'class': 'track-ring',
                cx: ringX.toFixed(1),
                cy: ringY.toFixed(1),
                r: ringR.toFixed(1)
            }));
            paintGroup.appendChild(el('circle', {
                'class': 'track-ring-inner',
                cx: ringX.toFixed(1),
                cy: ringY.toFixed(1),
                r: (ringR / 2).toFixed(1)
            }));
            paintGroup.appendChild(label(Math.round(ring) + ' m site ring', {
                'class': 'track-ring-label',
                x: ringX.toFixed(1),
                y: (ringY - ringR - 10).toFixed(1),
                'text-anchor': 'middle'
            }));

            if (youMetres !== null) {
                paintGroup.appendChild(el('line', {
                    'class': 'track-link',
                    x1: sx(youMetres.x).toFixed(1),
                    y1: sy(youMetres.y).toFixed(1),
                    x2: ringX.toFixed(1),
                    y2: ringY.toFixed(1)
                }));
            }

            points.forEach(function (point) {
                var cx = sx(point.metres.x);
                var cy = sy(point.metres.y);
                if (cx < -20 || cx > W + 20 || cy < -20 || cy > H + 20) { return; }
                var dot = el('circle', {
                    'class': 'track-dot ' + (point.event.type === 'check_out' ? 'is-out' : 'is-in'),
                    cx: cx.toFixed(1),
                    cy: cy.toFixed(1),
                    r: 6
                });
                var title = el('title');
                title.appendChild(document.createTextNode(
                    (point.event.type === 'check_out' ? 'Check out' : 'Check in') + ' at ' + (point.event.time || '')
                ));
                dot.appendChild(title);
                paintGroup.appendChild(dot);
            });

            var pin = el('g', {
                'class': 'track-pin',
                transform: 'translate(' + ringX.toFixed(1) + ' ' + ringY.toFixed(1) + ')'
            });
            pin.appendChild(el('circle', { 'class': 'track-pin-halo', r: 18 }));
            pin.appendChild(el('circle', { 'class': 'track-pin-body', r: 8 }));
            pin.appendChild(el('circle', { 'class': 'track-pin-core', r: 3 }));
            pin.appendChild(label('Site pin', { y: -24, 'text-anchor': 'middle' }));
            paintGroup.appendChild(pin);

            if (youMetres !== null) {
                var ux = sx(youMetres.x);
                var uy = sy(youMetres.y);
                var accuracy = isFinite(you.accuracy) ? Math.max(you.accuracy, 8) : 0;
                if (accuracy > 0) {
                    paintGroup.appendChild(el('circle', {
                        'class': 'track-accuracy',
                        cx: ux.toFixed(1),
                        cy: uy.toFixed(1),
                        r: (accuracy * ppm).toFixed(1)
                    }));
                }
                var me = el('g', { 'class': 'track-you', transform: 'translate(' + ux.toFixed(1) + ' ' + uy.toFixed(1) + ')' });
                me.appendChild(el('circle', { 'class': 'track-you-pulse', r: 13 }));
                me.appendChild(el('circle', { 'class': 'track-you-body', r: 7 }));
                paintGroup.appendChild(me);
                paintGroup.appendChild(label('You', {
                    'class': 'track-you-label',
                    x: ux.toFixed(1),
                    y: (uy + 26).toFixed(1),
                    'text-anchor': 'middle'
                }));

                var dLat = you.lat - siteLat;
                var dLng = you.lng - siteLng;
                var metres = Math.sqrt(Math.pow(dLat * METRES_PER_DEG, 2) + Math.pow(dLng * mPerLng, 2));
                if (readout) {
                    readout.textContent = 'You are ' + formatDistance(metres) + ' from the site pin — '
                        + (metres <= ring ? 'inside' : 'outside') + ' the ' + Math.round(ring) + ' m ring.';
                    readout.classList.toggle('is-outside', metres > ring);
                }
            }

            paintGroup.appendChild(el('path', {
                'class': 'track-compass',
                d: 'M0 -14 L6 8 L0 3 L-6 8 Z',
                transform: 'translate(' + (W - 34) + ' 40)'
            }));
            paintGroup.appendChild(label('N', {
                'class': 'track-compass-label',
                x: W - 34,
                y: 64,
                'text-anchor': 'middle'
            }));

            var tick = TICKS[0];
            TICKS.forEach(function (value) {
                if (value * ppm <= 150) { tick = value; }
            });
            var barY = H - 28;
            paintGroup.appendChild(el('line', {
                'class': 'track-scale-bar',
                x1: 28,
                y1: barY,
                x2: (28 + tick * ppm).toFixed(1),
                y2: barY
            }));
            paintGroup.appendChild(label(tick >= 1000 ? (tick / 1000) + ' km' : tick + ' m', {
                'class': 'track-scale-label',
                x: 28,
                y: barY + 18
            }));
        }

        function setLocate(textValue, busy) {
            if (!locate) { return; }
            locate.textContent = textValue;
            locate.disabled = !!busy;
        }

        function applyPosition(position) {
            you = {
                lat: position.coords.latitude,
                lng: position.coords.longitude,
                accuracy: position.coords.accuracy
            };
            paint();
            setLocate('Location on', false);
        }

        function locationRefused() {
            setLocate('Show my location', false);
            if (readout) {
                readout.textContent = 'Location was not shared. The map still shows the site ring and your saved check-ins.';
                readout.classList.remove('is-outside');
            }
        }

        function watch() {
            if (watchId !== null || !navigator.geolocation || !navigator.geolocation.watchPosition) { return; }
            watchId = navigator.geolocation.watchPosition(function (position) {
                var now = Date.now();
                if (now - lastWatchPaint < 2000) { return; }
                lastWatchPaint = now;
                applyPosition(position);
            }, function () {}, { enableHighAccuracy: true, maximumAge: 5000, timeout: 20000 });
        }

        if (locate) {
            locate.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    if (readout) {
                        readout.textContent = 'This browser cannot share a location. The site ring and saved check-ins are still shown.';
                    }
                    return;
                }
                setLocate('Finding you…', true);
                navigator.geolocation.getCurrentPosition(function (position) {
                    applyPosition(position);
                    watch();
                }, locationRefused, { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 });
            });
        }

        paint();

        // If the student has already allowed location for this site, follow it
        // quietly; only an explicit press opens the browser prompt.
        if (navigator.permissions && navigator.permissions.query) {
            navigator.permissions.query({ name: 'geolocation' }).then(function (status) {
                if (status.state === 'granted') {
                    navigator.geolocation.getCurrentPosition(function (position) {
                        applyPosition(position);
                        watch();
                    }, function () {}, { enableHighAccuracy: true, timeout: 12000, maximumAge: 30000 });
                }
            }).catch(function () {});
        }
    });

    // An open session keeps counting while the page stays open, the way a
    // live tracker's timer does. The server value is the starting point.
    var clock = document.querySelector('[data-track-clock]');
    if (clock && clock.getAttribute('data-open') === '1') {
        var base = parseInt(clock.getAttribute('data-seconds'), 10) || 0;
        var started = Date.now();
        var tick = function () {
            var minutes = Math.floor((base + (Date.now() - started) / 1000) / 60);
            var hours = Math.floor(minutes / 60);
            var rest = minutes % 60;
            clock.textContent = hours > 0 ? hours + ' h ' + (rest < 10 ? '0' : '') + rest + ' m' : rest + ' min';
        };
        window.setInterval(tick, 15000);
    }
})();
