/* Digital LEAP splash globe.
 *
 * A canvas sphere textured with national flags and the printed Limkokwing
 * Sierra Leone lockup, matching the supplied reference clip: violet galaxy,
 * orbit rings, floating category chips, drag to spin. Everything is drawn
 * locally — no image request, no network, no library.
 *
 * The texture is an equirectangular atlas: flags are painted into a grid,
 * the lockup is painted at the centre of the front face, and each screen
 * pixel inside the disc is inverse-rotated to look up its atlas colour.
 * The static PNG stays behind the canvas as the no-JavaScript fallback.
 */
(function () {
    'use strict';

    var canvas = document.querySelector('[data-leap-globe]');
    if (!canvas || !canvas.getContext) { return; }

    var overlay = document.querySelector('[data-leap-boot]');
    var root = document.documentElement;
    var calm = root.getAttribute('data-reduce-motion') === 'on'
        || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    var SIZE = 520;
    var ATLAS_W = 2048;
    var ATLAS_H = 1024;
    var ctx = canvas.getContext('2d', { alpha: true });
    if (!ctx) {
        root.classList.add('no-globe');
        return;
    }
    canvas.width = SIZE;
    canvas.height = SIZE;

    /* ---------------------------------------------------------- flags */

    function bands(g, x, y, w, h, colors, vertical) {
        var n = colors.length;
        for (var i = 0; i < n; i += 1) {
            g.fillStyle = colors[i];
            if (vertical) {
                g.fillRect(x + (w / n) * i, y, Math.ceil(w / n) + 1, h);
            } else {
                g.fillRect(x, y + (h / n) * i, w, Math.ceil(h / n) + 1);
            }
        }
    }

    function disc(g, cx, cy, r, color) {
        g.fillStyle = color;
        g.beginPath();
        g.arc(cx, cy, r, 0, Math.PI * 2);
        g.fill();
    }

    function star(g, cx, cy, r, color, points) {
        var p = points || 5;
        g.fillStyle = color;
        g.beginPath();
        for (var i = 0; i < p * 2; i += 1) {
            var rad = i % 2 === 0 ? r : r * 0.4;
            var a = (Math.PI / p) * i - Math.PI / 2;
            var px = cx + Math.cos(a) * rad;
            var py = cy + Math.sin(a) * rad;
            if (i === 0) { g.moveTo(px, py); } else { g.lineTo(px, py); }
        }
        g.closePath();
        g.fill();
    }

    function crescent(g, cx, cy, r, color) {
        g.fillStyle = color;
        g.beginPath();
        g.arc(cx, cy, r, 0, Math.PI * 2);
        g.fill();
        g.globalCompositeOperation = 'destination-out';
        g.beginPath();
        g.arc(cx + r * 0.34, cy - r * 0.12, r * 0.86, 0, Math.PI * 2);
        g.fill();
        g.globalCompositeOperation = 'source-over';
    }

    function cross(g, x, y, w, h, color, thickness, nordic) {
        g.fillStyle = color;
        if (nordic) {
            g.fillRect(x + w * 0.32 - thickness / 2, y, thickness, h);
            g.fillRect(x, y + h / 2 - thickness / 2, w, thickness);
        } else {
            g.fillRect(x + w / 2 - thickness / 2, y, thickness, h);
            g.fillRect(x, y + h / 2 - thickness / 2, w, thickness);
        }
    }

    function unionJack(g, x, y, w, h) {
        g.fillStyle = '#012169';
        g.fillRect(x, y, w, h);
        g.save();
        g.beginPath();
        g.rect(x, y, w, h);
        g.clip();
        g.strokeStyle = '#ffffff';
        g.lineWidth = Math.max(3, w * 0.12);
        g.beginPath();
        g.moveTo(x, y);
        g.lineTo(x + w, y + h);
        g.moveTo(x + w, y);
        g.lineTo(x, y + h);
        g.stroke();
        g.strokeStyle = '#C8102E';
        g.lineWidth = Math.max(2, w * 0.05);
        g.beginPath();
        g.moveTo(x, y);
        g.lineTo(x + w, y + h);
        g.moveTo(x + w, y);
        g.lineTo(x, y + h);
        g.stroke();
        g.strokeStyle = '#ffffff';
        g.lineWidth = Math.max(4, w * 0.18);
        g.beginPath();
        g.moveTo(x + w / 2, y);
        g.lineTo(x + w / 2, y + h);
        g.moveTo(x, y + h / 2);
        g.lineTo(x + w, y + h / 2);
        g.stroke();
        g.strokeStyle = '#C8102E';
        g.lineWidth = Math.max(2, w * 0.1);
        g.beginPath();
        g.moveTo(x + w / 2, y);
        g.lineTo(x + w / 2, y + h);
        g.moveTo(x, y + h / 2);
        g.lineTo(x + w, y + h / 2);
        g.stroke();
        g.restore();
    }

    /* Each painter receives (g, x, y, w, h) for one atlas cell. */
    var FLAGS = [
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#1EB53A', '#ffffff', '#0072C6']); },           // Sierra Leone
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#008751', '#ffffff', '#008751'], true); },      // Nigeria
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#FCD116', '#006B3F']); star(g, x + w / 2, y + h / 2, h * 0.2, '#111111'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#ffffff', '#BB0000', '#ffffff', '#006600']); g.fillStyle = '#BB0000'; g.beginPath(); g.moveTo(x + w * 0.25, y); g.lineTo(x + w * 0.4, y); g.lineTo(x + w * 0.4, y + h); g.lineTo(x + w * 0.25, y + h); g.fill(); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#007A4D', '#ffffff', '#002395']); g.fillStyle = '#DE3831'; g.beginPath(); g.moveTo(x, y); g.lineTo(x + w, y); g.lineTo(x, y + h); g.fill(); },
        function (g, x, y, w, h) { g.fillStyle = '#CE1126'; g.fillRect(x, y, w, h); star(g, x + w / 2, y + h / 2, h * 0.24, '#006233'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#00853F', '#FDEF42', '#E31B23'], true); star(g, x + w / 2, y + h / 2, h * 0.17, '#00853F'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#007A5E', '#CE1126', '#FCD116'], true); star(g, x + w / 2, y + h / 2, h * 0.16, '#FCD116'); },
        function (g, x, y, w, h) { g.fillStyle = '#1EB53A'; g.fillRect(x, y, w, h); g.fillStyle = '#00A3DD'; g.beginPath(); g.moveTo(x, y + h); g.lineTo(x + w, y + h); g.lineTo(x + w, y + h * 0.2); g.fill(); g.fillStyle = '#000'; g.beginPath(); g.moveTo(x, y + h); g.lineTo(x, y + h * 0.2); g.lineTo(x + w, y + h); g.fill(); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#FCDC04', '#D90000', '#000000', '#FCDC04', '#D90000']); disc(g, x + w / 2, y + h / 2, h * 0.2, '#ffffff'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#00A1DE', '#FAD201', '#20603D']); disc(g, x + w * 0.72, y + h * 0.4, h * 0.12, '#E5BE01'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#078930', '#FCDD09', '#DA121A']); disc(g, x + w / 2, y + h / 2, h * 0.14, '#0F47AF'); star(g, x + w / 2, y + h / 2, h * 0.11, '#FCDD09'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#0C1C8C', '#3A7728']); g.fillStyle = '#fff'; g.fillRect(x, y + h * 0.3, w, h * 0.06); g.fillRect(x, y + h * 0.63, w, h * 0.06); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#BF0A30', '#ffffff', '#BF0A30', '#ffffff', '#BF0A30', '#ffffff', '#BF0A30']); g.fillStyle = '#002868'; g.fillRect(x, y, w * 0.36, h * 0.4); star(g, x + w * 0.18, y + h * 0.2, h * 0.11, '#fff'); },
        function (g, x, y, w, h) { g.fillStyle = '#fff'; g.fillRect(x, y, w, h); for (var i = 0; i < 7; i += 1) { g.fillStyle = i % 2 ? '#fff' : '#CC0001'; g.fillRect(x, y + (h / 7) * i, w, h / 7); } g.fillStyle = '#010066'; g.fillRect(x, y, w * 0.42, h * 0.54); star(g, x + w * 0.21, y + h * 0.27, h * 0.12, '#FFCC00'); crescent(g, x + w * 0.3, y + h * 0.27, h * 0.09, '#FFCC00'); },
        function (g, x, y, w, h) { g.fillStyle = '#DE2910'; g.fillRect(x, y, w, h); star(g, x + w * 0.22, y + h * 0.34, h * 0.2, '#FFDE00'); star(g, x + w * 0.42, y + h * 0.2, h * 0.07, '#FFDE00'); star(g, x + w * 0.46, y + h * 0.38, h * 0.07, '#FFDE00'); star(g, x + w * 0.44, y + h * 0.56, h * 0.07, '#FFDE00'); star(g, x + w * 0.36, y + h * 0.64, h * 0.07, '#FFDE00'); },
        function (g, x, y, w, h) { g.fillStyle = '#fff'; g.fillRect(x, y, w, h); disc(g, x + w / 2, y + h / 2, h * 0.28, '#BC002D'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#FF9933', '#ffffff', '#138808']); disc(g, x + w / 2, y + h / 2, h * 0.1, '#000080'); },
        function (g, x, y, w, h) { g.fillStyle = '#01411C'; g.fillRect(x, y, w, h); g.fillStyle = '#fff'; g.fillRect(x, y, w * 0.24, h); crescent(g, x + w * 0.62, y + h * 0.44, h * 0.2, '#fff'); star(g, x + w * 0.72, y + h * 0.28, h * 0.08, '#fff'); },
        function (g, x, y, w, h) { g.fillStyle = '#006A4E'; g.fillRect(x, y, w, h); disc(g, x + w * 0.46, y + h / 2, h * 0.26, '#F42A41'); },
        function (g, x, y, w, h) { unionJack(g, x, y, w, h); },
        function (g, x, y, w, h) { for (var i = 0; i < 13; i += 1) { g.fillStyle = i % 2 ? '#fff' : '#B22234'; g.fillRect(x, y + (h / 13) * i, w, h / 13); } g.fillStyle = '#3C3B6E'; g.fillRect(x, y, w * 0.42, h * 0.54); g.fillStyle = '#fff'; for (var r = 0; r < 4; r += 1) { for (var c = 0; c < 5; c += 1) { g.fillRect(x + w * 0.05 + c * w * 0.075, y + h * 0.08 + r * h * 0.11, 2.5, 2.5); } } },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#0055A4', '#ffffff', '#EF4135'], true); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#DD0000', '#FFCE00']); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#009246', '#ffffff', '#CE2B37'], true); },
        function (g, x, y, w, h) { g.fillStyle = '#009C3B'; g.fillRect(x, y, w, h); g.fillStyle = '#FFDF00'; g.beginPath(); g.moveTo(x + w / 2, y + h * 0.14); g.lineTo(x + w * 0.86, y + h / 2); g.lineTo(x + w / 2, y + h * 0.86); g.lineTo(x + w * 0.14, y + h / 2); g.fill(); disc(g, x + w / 2, y + h / 2, h * 0.21, '#002776'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#74ACDF', '#ffffff', '#74ACDF']); disc(g, x + w / 2, y + h / 2, h * 0.1, '#F6B40E'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#006847', '#ffffff', '#CE1126'], true); disc(g, x + w / 2, y + h / 2, h * 0.1, '#8B5A2B'); },
        function (g, x, y, w, h) { g.fillStyle = '#fff'; g.fillRect(x, y, w, h); g.fillStyle = '#D80621'; g.fillRect(x, y, w * 0.25, h); g.fillRect(x + w * 0.75, y, w * 0.25, h); star(g, x + w / 2, y + h / 2, h * 0.24, '#D80621'); },
        function (g, x, y, w, h) { g.fillStyle = '#00247D'; g.fillRect(x, y, w, h); g.fillStyle = '#fff'; star(g, x + w * 0.7, y + h * 0.3, h * 0.1, '#fff'); star(g, x + w * 0.78, y + h * 0.56, h * 0.07, '#fff'); star(g, x + w * 0.62, y + h * 0.64, h * 0.07, '#fff'); star(g, x + w * 0.3, y + h * 0.5, h * 0.06, '#fff'); unionJack(g, x, y, w * 0.42, h * 0.5); },
        function (g, x, y, w, h) { g.fillStyle = '#00247D'; g.fillRect(x, y, w, h); unionJack(g, x, y, w * 0.44, h * 0.5); star(g, x + w * 0.72, y + h * 0.36, h * 0.08, '#CC142B'); star(g, x + w * 0.82, y + h * 0.56, h * 0.08, '#CC142B'); },
        function (g, x, y, w, h) { g.fillStyle = '#009B3A'; g.fillRect(x, y, w, h); g.strokeStyle = '#FED100'; g.lineWidth = h * 0.16; g.beginPath(); g.moveTo(x, y); g.lineTo(x + w, y + h); g.stroke(); g.fillStyle = '#000'; g.fillRect(x + w * 0.45, y, w * 0.1, h); },
        function (g, x, y, w, h) { g.fillStyle = '#DA1A35'; g.fillRect(x, y, w, h); g.fillStyle = '#000'; g.beginPath(); g.moveTo(x, y); g.lineTo(x, y + h); g.lineTo(x + w * 0.55, y); g.fill(); g.fillStyle = '#fff'; g.fillRect(x + w * 0.5, y, w * 0.06, h); },
        function (g, x, y, w, h) { g.fillStyle = '#006C35'; g.fillRect(x, y, w, h); g.strokeStyle = '#fff'; g.lineWidth = Math.max(2, h * 0.035); g.beginPath(); g.moveTo(x + w * 0.18, y + h * 0.7); g.lineTo(x + w * 0.82, y + h * 0.7); g.stroke(); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#00732F', '#ffffff', '#000000']); g.fillStyle = '#FF0000'; g.fillRect(x, y, w * 0.26, h); },
        function (g, x, y, w, h) { g.fillStyle = '#8A1538'; g.fillRect(x, y, w, h); g.fillStyle = '#fff'; for (var i = 0; i < 9; i += 1) { g.beginPath(); g.moveTo(x, y + (h / 9) * i); g.lineTo(x + w * 0.3, y + (h / 9) * (i + 0.5)); g.lineTo(x, y + (h / 9) * (i + 1)); g.fill(); } },
        function (g, x, y, w, h) { g.fillStyle = '#E30A17'; g.fillRect(x, y, w, h); crescent(g, x + w * 0.42, y + h / 2, h * 0.22, '#fff'); star(g, x + w * 0.6, y + h / 2, h * 0.09, '#fff'); },
        function (g, x, y, w, h) { g.fillStyle = '#fff'; g.fillRect(x, y, w, h); disc(g, x + w / 2, y + h / 2, h * 0.2, '#CD2E3A'); g.fillStyle = '#0047A0'; g.beginPath(); g.arc(x + w / 2, y + h / 2, h * 0.2, Math.PI, 0); g.fill(); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#ffffff']); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#A51931', '#ffffff', '#2D2A4A', '#ffffff', '#A51931']); g.fillStyle = '#2D2A4A'; g.fillRect(x, y + h * 0.35, w, h * 0.3); },
        function (g, x, y, w, h) { g.fillStyle = '#DA251D'; g.fillRect(x, y, w, h); star(g, x + w / 2, y + h / 2, h * 0.26, '#FFFF00'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#0038A8', '#CE1126']); g.fillStyle = '#fff'; g.beginPath(); g.moveTo(x, y); g.lineTo(x + w * 0.4, y + h / 2); g.lineTo(x, y + h); g.fill(); disc(g, x + w * 0.12, y + h * 0.3, h * 0.06, '#FCD116'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#ED2939', '#ffffff']); crescent(g, x + w * 0.3, y + h * 0.32, h * 0.16, '#fff'); star(g, x + w * 0.38, y + h * 0.2, h * 0.05, '#fff'); star(g, x + w * 0.42, y + h * 0.32, h * 0.05, '#fff'); star(g, x + w * 0.38, y + h * 0.44, h * 0.05, '#fff'); },
        function (g, x, y, w, h) { g.fillStyle = '#8D153A'; g.fillRect(x, y, w, h); g.fillStyle = '#FF7900'; g.fillRect(x + w * 0.18, y, w * 0.12, h); g.fillStyle = '#00534E'; g.fillRect(x + w * 0.32, y, w * 0.12, h); g.fillStyle = '#FFB700'; g.fillRect(x + w * 0.46, y, w * 0.14, h); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#EE161F', '#ffffff', '#EE161F']); star(g, x + w / 2, y + h / 2, h * 0.16, '#00A651'); },
        function (g, x, y, w, h) { g.fillStyle = '#046A38'; g.fillRect(x, y, w * 0.4, h); g.fillStyle = '#DA020E'; g.fillRect(x + w * 0.4, y, w * 0.6, h); disc(g, x + w * 0.4, y + h / 2, h * 0.22, '#FFE900'); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#AA151B', '#F1BF00', '#AA151B']); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#AE1C28', '#ffffff', '#21468B']); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#FDDA24', '#EF3340'], true); },
        function (g, x, y, w, h) { g.fillStyle = '#006AA7'; g.fillRect(x, y, w, h); cross(g, x, y, w, h, '#FECC00', h * 0.16, true); },
        function (g, x, y, w, h) { g.fillStyle = '#BA0C2F'; g.fillRect(x, y, w, h); cross(g, x, y, w, h, '#fff', h * 0.2, true); cross(g, x, y, w, h, '#00205B', h * 0.1, true); },
        function (g, x, y, w, h) { g.fillStyle = '#C8102E'; g.fillRect(x, y, w, h); cross(g, x, y, w, h, '#fff', h * 0.12, true); },
        function (g, x, y, w, h) { g.fillStyle = '#fff'; g.fillRect(x, y, w, h); cross(g, x, y, w, h, '#002F6C', h * 0.22, true); },
        function (g, x, y, w, h) { g.fillStyle = '#D52B1E'; g.fillRect(x, y, w, h); cross(g, x, y, w, h, '#fff', h * 0.2); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#ffffff', '#DC143C']); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#0057B7', '#FFD700']); },
        function (g, x, y, w, h) { bands(g, x, y, w, h, ['#009A49', '#fff', '#FF7900'], true); }
    ];

    var atlas = document.createElement('canvas');
    atlas.width = ATLAS_W;
    atlas.height = ATLAS_H;
    var a = atlas.getContext('2d', { willReadFrequently: false });
    if (!a) { return; }

    (function paintAtlas() {
        a.fillStyle = '#10261b';
        a.fillRect(0, 0, ATLAS_W, ATLAS_H);
        var rows = 8;
        var cols = 12;
        var cw = ATLAS_W / cols;
        var ch = ATLAS_H / rows;
        var seed = 7;
        for (var r = 0; r < rows; r += 1) {
            for (var c = 0; c < cols; c += 1) {
                seed = (seed * 1103515245 + 12345) & 0x7fffffff;
                var flag = FLAGS[seed % FLAGS.length];
                a.save();
                a.beginPath();
                a.rect(c * cw, r * ch, cw - 2, ch - 2);
                a.clip();
                a.translate(c * cw, r * ch);
                flag(a, 0, 0, cw - 2, ch - 2);
                a.restore();
            }
        }
        paintLockup(a, ATLAS_W / 2, ATLAS_H / 2);
    }());

    function paintLockup(g, cx, cy) {
        var w = 470;
        var h = 300;
        var x = cx - w / 2;
        var y = cy - h / 2;
        g.save();
        g.fillStyle = '#ffffff';
        g.fillRect(x - 6, y - 6, w + 12, h + 12);
        g.fillStyle = '#0a0a0a';
        g.fillRect(x, y, w, h);
        g.fillStyle = '#ffffff';
        g.textAlign = 'center';
        g.textBaseline = 'alphabetic';
        g.font = '600 44px Georgia, "Times New Roman", serif';
        g.fillText('LIMKOKWING', cx, y + 72);
        g.font = '600 62px Georgia, "Times New Roman", serif';
        g.fillText('UNIVERSITY', cx, y + 140);
        g.font = '400 17px Georgia, "Times New Roman", serif';
        g.fillText('O F   C R E A T I V E   T E C H N O L O G Y', cx, y + 178);
        g.fillRect(x + 40, y + 206, w - 80, 2);
        g.font = '600 34px Georgia, "Times New Roman", serif';
        g.fillText('S I E R R A   L E O N E', cx, y + 258);
        g.restore();
    }

    var atlasData;
    try {
        atlasData = a.getImageData(0, 0, ATLAS_W, ATLAS_H).data;
    } catch (error) {
        return;
    }

    /* ------------------------------------------------------- geometry */

    var HALF = (SIZE - 1) / 2;
    var RADIUS = HALF - 1;
    var N = SIZE * SIZE;
    var normX = new Float32Array(N);
    var normY = new Float32Array(N);
    var normZ = new Float32Array(N);
    var edge = new Float32Array(N);

    for (var py = 0; py < SIZE; py += 1) {
        for (var px = 0; px < SIZE; px += 1) {
            var i = py * SIZE + px;
            var sx = (px - HALF) / RADIUS;
            var sy = (HALF - py) / RADIUS;
            var d2 = sx * sx + sy * sy;
            if (d2 <= 1) {
                normX[i] = sx;
                normY[i] = sy;
                normZ[i] = Math.sqrt(1 - d2);
                edge[i] = Math.min(1, (1 - Math.sqrt(d2)) * RADIUS * 0.5);
            }
        }
    }

    var image = ctx.createImageData(SIZE, SIZE);
    var pixels = image.data;
    var angle = 0.32;       /* yaw */
    var tilt = -0.14;       /* pitch, negative lifts the north pole toward us */
    var spin = 0.16;        /* radians per second */
    var last = 0;
    var raf = 0;
    var dragging = false;
    var lastX = 0;
    var lastY = 0;
    var velocity = 0;

    function draw() {
        var cy = Math.cos(angle);
        var sy = Math.sin(angle);
        var cp = Math.cos(tilt);
        var sp = Math.sin(tilt);
        var lightX = -0.32;
        var lightY = 0.52;
        var lightZ = 0.79;

        for (var k = 0; k < N; k += 1) {
            var out = k * 4;
            var alpha = edge[k];
            if (alpha <= 0) {
                pixels[out + 3] = 0;
                continue;
            }
            var nx = normX[k];
            var ny = normY[k];
            var nz = normZ[k];

            /* inverse yaw, then inverse pitch, to find the object point */
            var mx1 = nx * cy - nz * sy;
            var mz1 = nx * sy + nz * cy;
            var my0 = ny * cp + mz1 * sp;
            var mz0 = -ny * sp + mz1 * cp;

            var u = Math.atan2(mx1, mz0) / (Math.PI * 2) + 0.5;
            var v = 0.5 - Math.asin(my0 > 1 ? 1 : (my0 < -1 ? -1 : my0)) / Math.PI;
            var tx = (u * ATLAS_W) | 0;
            var ty = (v * ATLAS_H) | 0;
            if (tx < 0) { tx = 0; } else if (tx >= ATLAS_W) { tx = ATLAS_W - 1; }
            if (ty < 0) { ty = 0; } else if (ty >= ATLAS_H) { ty = ATLAS_H - 1; }
            var src = (ty * ATLAS_W + tx) * 4;

            var diffuse = nx * lightX + ny * lightY + nz * lightZ;
            if (diffuse < 0) { diffuse = 0; }
            var shade = 0.46 + diffuse * 0.78;

            var spec = nz > 0 ? Math.pow(nx * -0.18 + ny * 0.42 + nz * 0.89, 42) * 90 : 0;
            var rim = Math.pow(1 - nz, 3) * 74;

            pixels[out] = Math.min(255, atlasData[src] * shade + spec + rim * 0.55);
            pixels[out + 1] = Math.min(255, atlasData[src + 1] * shade + spec + rim * 0.35);
            pixels[out + 2] = Math.min(255, atlasData[src + 2] * shade + spec + rim);
            pixels[out + 3] = alpha * 255;
        }

        ctx.putImageData(image, 0, 0);
    }

    function alive() {
        return overlay && overlay.isConnected && !overlay.hidden;
    }

    function frame(now) {
        if (!alive()) { raf = 0; return; }
        raf = window.requestAnimationFrame(frame);
        if (now - last < 1000 / 30) { return; }
        var dt = last ? Math.min(0.06, (now - last) / 1000) : 0;
        last = now;
        if (!dragging) {
            angle += spin * dt + velocity;
            velocity *= 0.92;
            if (Math.abs(velocity) < 0.0001) { velocity = 0; }
        }
        draw();
    }

    function start() {
        if (calm) {
            angle = 0.42;
            tilt = -0.1;
            draw();
            return;
        }
        draw();
        raf = window.requestAnimationFrame(frame);
    }

    function pointerDown(event) {
        dragging = true;
        velocity = 0;
        var point = event.touches ? event.touches[0] : event;
        lastX = point.clientX;
        lastY = point.clientY;
        if (canvas.setPointerCapture && event.pointerId !== undefined) {
            try { canvas.setPointerCapture(event.pointerId); } catch (error) { /* ignore */ }
        }
    }

    function pointerMove(event) {
        if (!dragging) { return; }
        var point = event.touches ? event.touches[0] : event;
        var dx = point.clientX - lastX;
        var dy = point.clientY - lastY;
        lastX = point.clientX;
        lastY = point.clientY;
        angle += dx * 0.008;
        tilt = Math.max(-0.7, Math.min(0.7, tilt + dy * 0.006));
        velocity = dx * 0.0006;
        draw();
        if (event.cancelable) { event.preventDefault(); }
    }

    function pointerUp() {
        dragging = false;
    }

    canvas.addEventListener('pointerdown', pointerDown);
    canvas.addEventListener('pointermove', pointerMove, { passive: false });
    canvas.addEventListener('pointerup', pointerUp);
    canvas.addEventListener('pointercancel', pointerUp);
    canvas.addEventListener('pointerleave', pointerUp);
    canvas.style.touchAction = 'none';

    start();

    /* Stop the loop as soon as the overlay fades, and redraw if the tab
       returns while the splash is still up. */
    document.addEventListener('visibilitychange', function () {
        if (document.hidden && raf) {
            window.cancelAnimationFrame(raf);
            raf = 0;
        } else if (!document.hidden && !raf && alive() && !calm) {
            last = 0;
            raf = window.requestAnimationFrame(frame);
        }
    });
}());