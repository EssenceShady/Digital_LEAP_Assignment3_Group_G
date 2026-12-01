/* Digital LEAP flag-sphere renderer.
 *
 * A canvas sphere textured with national flags and the printed Limkokwing
 * Sierra Leone lockup, matching the supplied reference clip. Both the boot
 * splash and the landing seal draw through this file; the caller supplies
 * the canvas, the pace and what to do when the first frame lands.
 * Everything is painted locally — no image request, no network, no library.
 *
 * The texture is an equirectangular atlas: flags are laid out in a grid, the
 * lockup is painted at the centre of the front face, and each screen pixel
 * inside the disc is inverse-rotated to look up its atlas colour. The atlas
 * is 1024 x 512 so the first frame lands quickly on phones.
 */
(function () {
    'use strict';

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
        /* Outer disc with the offset inner disc cut out by the even-odd rule.
           destination-out punched transparent pixels through the whole atlas,
           and those read back as black once the sphere is shaded. */
        var ox = cx + r * 0.34;
        var oy = cy - r * 0.12;
        var ir = r * 0.86;
        g.fillStyle = color;
        g.beginPath();
        g.arc(cx, cy, r, 0, Math.PI * 2, false);
        g.moveTo(ox + ir, oy);
        g.arc(ox, oy, ir, 0, Math.PI * 2, false);
        g.fill('evenodd');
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

    function triangle(g, a1, b1, a2, b2, a3, b3, color) {
        g.fillStyle = color;
        g.beginPath();
        g.moveTo(a1, b1);
        g.lineTo(a2, b2);
        g.lineTo(a3, b3);
        g.closePath();
        g.fill();
    }

    /* One painter per country. Each receives (g, x, y, w, h) for its atlas cell. */
    var FLAGS = {
        sierra: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#1EB53A', '#ffffff', '#0072C6']); },
        nigeria: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#008751', '#ffffff', '#008751'], true); },
        ghana: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#FCD116', '#006B3F']); star(g, x + w / 2, y + h / 2, h * 0.2, '#111111'); },
        kenya: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#ffffff', '#BB0000', '#ffffff', '#006600']); },
        tanzania: function (g, x, y, w, h) {
            g.fillStyle = '#1EB53A';
            g.fillRect(x, y, w, h);
            triangle(g, x + w, y + h * 0.12, x + w, y + h, x, y + h, '#00A3DD');
            g.strokeStyle = '#FCD116';
            g.lineWidth = Math.max(2, h * 0.17);
            g.beginPath(); g.moveTo(x, y + h); g.lineTo(x + w, y); g.stroke();
            g.strokeStyle = '#000000';
            g.lineWidth = Math.max(2, h * 0.12);
            g.beginPath(); g.moveTo(x, y + h); g.lineTo(x + w, y); g.stroke();
        },
        uganda: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#FCDC04', '#D90000', '#000000', '#FCDC04', '#D90000']); disc(g, x + w / 2, y + h / 2, h * 0.2, '#ffffff'); },
        rwanda: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#00A1DE', '#FAD201', '#20603D']); disc(g, x + w * 0.72, y + h * 0.4, h * 0.12, '#E5BE01'); },
        burundi: function (g, x, y, w, h) {
            g.fillStyle = '#CE1126';
            g.fillRect(x, y, w, h);
            g.strokeStyle = '#ffffff';
            g.lineWidth = Math.max(2, h * 0.12);
            g.beginPath(); g.moveTo(x, y); g.lineTo(x + w, y + h); g.moveTo(x + w, y); g.lineTo(x, y + h); g.stroke();
            disc(g, x + w / 2, y + h / 2, h * 0.2, '#ffffff');
            star(g, x + w / 2, y + h / 2, h * 0.12, '#1EB53A');
        },
        ethiopia: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#078930', '#FCDD09', '#DA121A']); disc(g, x + w / 2, y + h / 2, h * 0.15, '#0F47AF'); star(g, x + w / 2, y + h / 2, h * 0.1, '#FCDD09'); },
        eritrea: function (g, x, y, w, h) {
            triangle(g, x, y, x + w, y, x, y + h, '#12A0D7');
            triangle(g, x, y, x + w, y + h, x, y + h, '#0F8B3C');
            triangle(g, x, y, x + w * 0.45, y + h / 2, x, y + h, '#DA121A');
            g.strokeStyle = '#FCDD09';
            g.lineWidth = Math.max(2, h * 0.05);
            g.beginPath(); g.arc(x + w * 0.18, y + h / 2, h * 0.14, Math.PI * 0.9, Math.PI * 2.1); g.stroke();
        },
        djibouti: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#6AB2E7', '#12AD2B']);
            triangle(g, x, y, x + w * 0.5, y + h / 2, x, y + h, '#ffffff');
            star(g, x + w * 0.16, y + h / 2, h * 0.1, '#D7141A');
        },
        somalia: function (g, x, y, w, h) { g.fillStyle = '#4189DD'; g.fillRect(x, y, w, h); star(g, x + w / 2, y + h / 2, h * 0.26, '#ffffff'); },
        sudan: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#D21034', '#ffffff', '#000000']); triangle(g, x, y, x + w * 0.4, y + h / 2, x, y + h, '#007229'); },
        egypt: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#ffffff', '#000000']); disc(g, x + w / 2, y + h / 2, h * 0.09, '#C09300'); },
        libya: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#E70013', '#000000', '#239E46']); crescent(g, x + w / 2, y + h / 2, h * 0.18, '#ffffff'); star(g, x + w / 2 + h * 0.14, y + h / 2, h * 0.07, '#ffffff'); },
        tunisia: function (g, x, y, w, h) { g.fillStyle = '#E70013'; g.fillRect(x, y, w, h); disc(g, x + w / 2, y + h / 2, h * 0.27, '#ffffff'); crescent(g, x + w / 2, y + h / 2, h * 0.17, '#E70013'); star(g, x + w / 2 + h * 0.13, y + h / 2, h * 0.07, '#E70013'); },
        algeria: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#006233', '#ffffff'], true); crescent(g, x + w / 2 + w * 0.03, y + h / 2, h * 0.2, '#D21034'); star(g, x + w / 2 + w * 0.13, y + h / 2, h * 0.09, '#D21034'); },
        morocco: function (g, x, y, w, h) { g.fillStyle = '#C1272D'; g.fillRect(x, y, w, h); star(g, x + w / 2, y + h / 2, h * 0.24, '#006233'); },
        mauritania: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#D01C1F', '#00A95C', '#D01C1F']); crescent(g, x + w / 2, y + h * 0.52, h * 0.2, '#FFD700'); star(g, x + w / 2, y + h * 0.34, h * 0.07, '#FFD700'); },
        mali: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#14B53A', '#FCD116', '#CE1126'], true); },
        guinea: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#FCD116', '#009460'], true); },
        senegal: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#00853F', '#FDEF42', '#E31B23'], true); star(g, x + w / 2, y + h / 2, h * 0.17, '#00853F'); },
        gambia: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#0C1C8C', '#3A7728']); g.fillStyle = '#ffffff'; g.fillRect(x, y + h * 0.3, w, h * 0.06); g.fillRect(x, y + h * 0.63, w, h * 0.06); },
        guinea_bissau: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#FCD116', '#009E49']); g.fillStyle = '#CE1126'; g.fillRect(x, y, w * 0.34, h); star(g, x + w * 0.17, y + h * 0.62, h * 0.12, '#000000'); },
        niger: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#E05206', '#ffffff', '#0DB02B']); disc(g, x + w / 2, y + h / 2, h * 0.12, '#E05206'); },
        burkina: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#EF2B2D', '#009E49']); star(g, x + w / 2, y + h / 2, h * 0.16, '#FCD116'); },
        ivory: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#F77F00', '#ffffff', '#009E60'], true); },
        togo: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#006A4E', '#FFCE00', '#006A4E', '#FFCE00', '#006A4E']);
            g.fillStyle = '#D21034';
            g.fillRect(x, y, w * 0.36, h * 0.4);
            star(g, x + w * 0.18, y + h * 0.2, h * 0.1, '#ffffff');
        },
        benin: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#FCD116', '#E8112D']);
            g.fillStyle = '#008751';
            g.fillRect(x, y, w * 0.34, h);
        },
        cameroon: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#007A5E', '#CE1126', '#FCD116'], true); star(g, x + w / 2, y + h / 2, h * 0.16, '#FCD116'); },
        car: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#003082', '#ffffff', '#009E49', '#FFCE00'], true);
            g.fillStyle = '#D21034';
            g.fillRect(x, y, w * 0.16, h);
            star(g, x + w * 0.08, y + h * 0.5, h * 0.07, '#FFCE00');
        },
        chad: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#002664', '#FECB00', '#C60C30'], true); },
        congo: function (g, x, y, w, h) {
            g.fillStyle = '#009543';
            g.fillRect(x, y, w, h);
            triangle(g, x, y, x + w, y, x + w, y + h, '#FBDE4A');
            triangle(g, x, y + h, x + w, y + h, x, y, '#DC241F');
        },
        drc: function (g, x, y, w, h) {
            g.fillStyle = '#007FFF';
            g.fillRect(x, y, w, h);
            g.strokeStyle = '#F7D618';
            g.lineWidth = h * 0.16;
            g.beginPath(); g.moveTo(x, y); g.lineTo(x + w, y + h); g.stroke();
            g.strokeStyle = '#CE1021';
            g.lineWidth = h * 0.07;
            g.beginPath(); g.moveTo(x, y); g.lineTo(x + w, y + h); g.stroke();
            star(g, x + w * 0.24, y + h * 0.26, h * 0.12, '#F7D618');
        },
        gabon: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#009E60', '#FCD116', '#3A75C4']); },
        eq_guinea: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#3E9A00', '#ffffff', '#E32118']); triangle(g, x, y, x + w * 0.38, y + h / 2, x, y + h, '#0073C6'); },
        angola: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#000000']); g.strokeStyle = '#F9D616'; g.lineWidth = Math.max(2, h * 0.05); g.beginPath(); g.arc(x + w * 0.5, y + h * 0.52, h * 0.13, 0, Math.PI * 2); g.stroke(); },
        zambia: function (g, x, y, w, h) {
            g.fillStyle = '#198A00';
            g.fillRect(x, y, w, h);
            g.fillStyle = '#DE2010';
            g.fillRect(x + w * 0.66, y, w * 0.12, h);
            g.fillStyle = '#000000';
            g.fillRect(x + w * 0.78, y, w * 0.12, h);
            g.fillStyle = '#EF7D00';
            g.fillRect(x + w * 0.9, y, w * 0.1, h);
            g.beginPath(); g.arc(x + w * 0.7, y + h * 0.2, h * 0.07, 0, Math.PI * 2); g.fill();
        },
        malawi: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#CE1126', '#339E35']); disc(g, x + w / 2, y + h * 0.3, h * 0.12, '#CE1126'); },
        mozambique: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#009739', '#F8D000', '#000000', '#F8D000', '#D21034']);
            triangle(g, x, y, x + w * 0.42, y + h / 2, x, y + h, '#D21034');
            star(g, x + w * 0.16, y + h * 0.5, h * 0.08, '#F8D000');
        },
        zimbabwe: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#009739', '#FCE300', '#D21034', '#000000', '#D21034', '#FCE300', '#009739']);
            triangle(g, x, y, x + w * 0.34, y + h / 2, x, y + h, '#ffffff');
            star(g, x + w * 0.12, y + h * 0.5, h * 0.08, '#D21034');
        },
        botswana: function (g, x, y, w, h) {
            g.fillStyle = '#75AADB';
            g.fillRect(x, y, w, h);
            g.fillStyle = '#ffffff';
            g.fillRect(x, y + h * 0.4, w, h * 0.2);
            g.fillStyle = '#000000';
            g.fillRect(x, y + h * 0.45, w, h * 0.1);
        },
        namibia: function (g, x, y, w, h) {
            g.fillStyle = '#003580';
            g.fillRect(x, y, w, h);
            triangle(g, x, y + h, x + w, y + h, x + w, y, '#009543');
            g.strokeStyle = '#ffffff';
            g.lineWidth = Math.max(2, h * 0.08);
            g.beginPath(); g.moveTo(x, y + h); g.lineTo(x + w, y); g.stroke();
            g.strokeStyle = '#D21034';
            g.lineWidth = Math.max(2, h * 0.05);
            g.beginPath(); g.moveTo(x, y + h); g.lineTo(x + w, y); g.stroke();
            disc(g, x + w * 0.2, y + h * 0.24, h * 0.08, '#FFCE00');
        },
        south_africa: function (g, x, y, w, h) {
            g.fillStyle = '#DE3831';
            g.fillRect(x, y, w, h * 0.5);
            g.fillStyle = '#002395';
            g.fillRect(x, y + h * 0.5, w, h * 0.5);
            g.fillStyle = '#ffffff';
            g.fillRect(x, y + h * 0.42, w, h * 0.16);
            g.fillStyle = '#007A4D';
            g.fillRect(x, y + h * 0.46, w, h * 0.08);
            triangle(g, x, y + h * 0.5, x + w * 0.36, y + h * 0.5, x, y + h * 0.08, '#000000');
            triangle(g, x, y + h * 0.5, x + w * 0.36, y + h * 0.5, x, y + h * 0.92, '#000000');
            triangle(g, x, y + h * 0.42, x + w * 0.3, y + h * 0.5, x, y + h * 0.58, '#FFB612');
        },
        madagascar: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#FC3D32', '#007E3A']); g.fillStyle = '#ffffff'; g.fillRect(x, y, w * 0.32, h); },
        comoros: function (g, x, y, w, h) {
            bands(g, x, y, w, h, ['#FFC61E', '#ffffff', '#CE1126', '#3A75C4']);
            crescent(g, x + w * 0.24, y + h * 0.5, h * 0.18, '#ffffff');
            star(g, x + w * 0.34, y + h * 0.32, h * 0.05, '#ffffff');
            star(g, x + w * 0.36, y + h * 0.68, h * 0.05, '#ffffff');
        },
        mauritius: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#EA2839', '#1A206D', '#FFD500', '#00A551']); },
        malaysia: function (g, x, y, w, h) {
            g.fillStyle = '#ffffff';
            g.fillRect(x, y, w, h);
            for (var i = 0; i < 7; i += 1) {
                g.fillStyle = i % 2 ? '#ffffff' : '#CC0001';
                g.fillRect(x, y + (h / 7) * i, w, h / 7);
            }
            g.fillStyle = '#010066';
            g.fillRect(x, y, w * 0.44, h * 0.54);
            star(g, x + w * 0.2, y + h * 0.26, h * 0.12, '#FFCC00');
            crescent(g, x + w * 0.3, y + h * 0.26, h * 0.08, '#FFCC00');
        },
        pakistan: function (g, x, y, w, h) { g.fillStyle = '#01411C'; g.fillRect(x, y, w, h); g.fillStyle = '#ffffff'; g.fillRect(x, y, w * 0.24, h); crescent(g, x + w * 0.62, y + h * 0.44, h * 0.2, '#ffffff'); star(g, x + w * 0.72, y + h * 0.28, h * 0.07, '#ffffff'); },
        bangladesh: function (g, x, y, w, h) { g.fillStyle = '#006A4E'; g.fillRect(x, y, w, h); disc(g, x + w * 0.46, y + h / 2, h * 0.26, '#F42A41'); },
        maldives: function (g, x, y, w, h) { g.fillStyle = '#D21034'; g.fillRect(x, y, w, h); g.fillStyle = '#007E3A'; g.fillRect(x + w * 0.14, y + h * 0.16, w * 0.72, h * 0.68); crescent(g, x + w * 0.52, y + h / 2, h * 0.2, '#ffffff'); },
        saudi: function (g, x, y, w, h) { g.fillStyle = '#006C35'; g.fillRect(x, y, w, h); g.strokeStyle = '#ffffff'; g.lineWidth = Math.max(2, h * 0.035); g.beginPath(); g.moveTo(x + w * 0.16, y + h * 0.44); g.lineTo(x + w * 0.84, y + h * 0.44); g.stroke(); g.beginPath(); g.moveTo(x + w * 0.3, y + h * 0.66); g.lineTo(x + w * 0.7, y + h * 0.66); g.stroke(); },
        uae: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#00732F', '#ffffff', '#000000']); g.fillStyle = '#FF0000'; g.fillRect(x, y, w * 0.26, h); },
        qatar: function (g, x, y, w, h) {
            g.fillStyle = '#ffffff';
            g.fillRect(x, y, w, h);
            g.fillStyle = '#8A1538';
            g.fillRect(x + w * 0.3, y, w * 0.7, h);
            g.beginPath();
            g.moveTo(x + w * 0.3, y);
            for (var i = 0; i < 9; i += 1) {
                g.lineTo(x + w * (i % 2 ? 0.3 : 0.22), y + (h / 9) * (i + 0.5));
            }
            g.lineTo(x + w * 0.3, y + h);
            g.closePath();
            g.fill();
        },
        kuwait: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#007A3D', '#ffffff', '#CE1126']); triangle(g, x, y, x + w * 0.3, y + h / 2, x, y + h, '#000000'); },
        bahrain: function (g, x, y, w, h) { g.fillStyle = '#ffffff'; g.fillRect(x, y, w, h); g.fillStyle = '#CE1126'; g.fillRect(x + w * 0.3, y, w * 0.7, h); g.beginPath(); g.moveTo(x + w * 0.3, y); for (var i = 0; i < 5; i += 1) { g.lineTo(x + w * (i % 2 ? 0.3 : 0.22), y + (h / 5) * (i + 0.5)); } g.lineTo(x + w * 0.3, y + h); g.closePath(); g.fill(); },
        oman: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#ffffff', '#DB161B', '#008000']); g.fillStyle = '#DB161B'; g.fillRect(x, y, w * 0.26, h); },
        jordan: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#ffffff', '#007A3D']); triangle(g, x, y, x + w * 0.4, y + h / 2, x, y + h, '#CE1126'); star(g, x + w * 0.13, y + h * 0.5, h * 0.08, '#ffffff'); },
        palestine: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#ffffff', '#009736']); triangle(g, x, y, x + w * 0.42, y + h / 2, x, y + h, '#EE2A35'); },
        syria: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#ffffff', '#000000']); star(g, x + w * 0.42, y + h / 2, h * 0.07, '#007A3D'); star(g, x + w * 0.58, y + h / 2, h * 0.07, '#007A3D'); },
        iraq: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#CE1126', '#ffffff', '#000000']); g.fillStyle = '#007A3D'; g.fillRect(x + w * 0.36, y + h * 0.4, w * 0.28, h * 0.07); },
        lebanon: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#EE161F', '#ffffff', '#EE161F']); triangle(g, x + w / 2, y + h * 0.2, x + w * 0.7, y + h * 0.8, x + w * 0.3, y + h * 0.8, '#00A651'); },
        turkey: function (g, x, y, w, h) { g.fillStyle = '#E30A17'; g.fillRect(x, y, w, h); crescent(g, x + w * 0.42, y + h / 2, h * 0.22, '#ffffff'); star(g, x + w * 0.6, y + h / 2, h * 0.09, '#ffffff'); },
        azerbaijan: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#0092BC', '#E4002B', '#00AF66']); crescent(g, x + w * 0.46, y + h / 2, h * 0.14, '#ffffff'); star(g, x + w * 0.55, y + h / 2, h * 0.07, '#ffffff'); },
        kazakhstan: function (g, x, y, w, h) { g.fillStyle = '#00AFCA'; g.fillRect(x, y, w, h); disc(g, x + w / 2, y + h * 0.4, h * 0.15, '#FEC50C'); g.fillStyle = '#FEC50C'; g.fillRect(x + w * 0.3, y + h * 0.62, w * 0.4, h * 0.07); },
        kyrgyzstan: function (g, x, y, w, h) {
            g.fillStyle = '#E8112D';
            g.fillRect(x, y, w, h);
            disc(g, x + w / 2, y + h / 2, h * 0.22, '#FFEF00');
            g.strokeStyle = '#E8112D';
            g.lineWidth = Math.max(1, h * 0.02);
            for (var i = 0; i < 8; i += 1) {
                var a2 = (Math.PI / 4) * i;
                g.beginPath();
                g.moveTo(x + w / 2, y + h / 2);
                g.lineTo(x + w / 2 + Math.cos(a2) * h * 0.18, y + h / 2 + Math.sin(a2) * h * 0.18);
                g.stroke();
            }
        },
        uzbekistan: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#1EB53A', '#ffffff', '#0099B5']); g.fillStyle = '#CE1126'; g.fillRect(x, y + h * 0.31, w, h * 0.04); g.fillRect(x, y + h * 0.65, w, h * 0.04); crescent(g, x + w * 0.2, y + h * 0.2, h * 0.09, '#ffffff'); },
        turkmenistan: function (g, x, y, w, h) { g.fillStyle = '#00843D'; g.fillRect(x, y, w, h); g.fillStyle = '#D22630'; g.fillRect(x + w * 0.3, y, w * 0.12, h); crescent(g, x + w * 0.72, y + h * 0.26, h * 0.1, '#ffffff'); star(g, x + w * 0.78, y + h * 0.44, h * 0.04, '#ffffff'); },
        afghanistan: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#000000', '#D32011', '#007A36'], true); disc(g, x + w / 2, y + h / 2, h * 0.09, '#ffffff'); },
        iran: function (g, x, y, w, h) { bands(g, x, y, w, h, ['#239F40', '#ffffff', '#DA0000']); disc(g, x + w / 2, y + h / 2, h * 0.12, '#DA0000'); },
        china: function (g, x, y, w, h) {
            g.fillStyle = '#DE2910';
            g.fillRect(x, y, w, h);
            star(g, x + w * 0.22, y + h * 0.32, h * 0.2, '#FFDE00');
            star(g, x + w * 0.42, y + h * 0.18, h * 0.07, '#FFDE00');
            star(g, x + w * 0.46, y + h * 0.36, h * 0.07, '#FFDE00');
            star(g, x + w * 0.44, y + h * 0.54, h * 0.07, '#FFDE00');
            star(g, x + w * 0.36, y + h * 0.64, h * 0.07, '#FFDE00');
        },
        usa: function (g, x, y, w, h) {
            for (var i = 0; i < 13; i += 1) {
                g.fillStyle = i % 2 ? '#ffffff' : '#B22234';
                g.fillRect(x, y + (h / 13) * i, w, Math.ceil(h / 13) + 1);
            }
            g.fillStyle = '#3C3B6E';
            g.fillRect(x, y, w * 0.44, h * 0.54);
            g.fillStyle = '#ffffff';
            for (var r = 0; r < 4; r += 1) {
                for (var c = 0; c < 5; c += 1) {
                    g.fillRect(x + w * 0.06 + c * w * 0.08, y + h * 0.09 + r * h * 0.11, 3, 3);
                }
            }
        },
        uk: function (g, x, y, w, h) { unionJack(g, x, y, w, h); },
        south_korea: function (g, x, y, w, h) {
            g.fillStyle = '#ffffff';
            g.fillRect(x, y, w, h);
            disc(g, x + w / 2, y + h / 2, h * 0.2, '#CD2E3A');
            g.fillStyle = '#0047A0';
            g.beginPath();
            g.arc(x + w / 2, y + h / 2, h * 0.2, Math.PI, 0);
            g.fill();
            g.fillStyle = '#000000';
            g.fillRect(x + w * 0.16, y + h * 0.16, w * 0.16, h * 0.05);
            g.fillRect(x + w * 0.68, y + h * 0.79, w * 0.16, h * 0.05);
        }
    };

    /* Fixed patchwork, sewn like the reference clip: mostly African flags with
       Malaysia and the crescent nations around the lockup. Spans are 1/16ths. */
    var PLAN = [
        [['mauritania', 2], ['mali', 2], ['niger', 2], ['chad', 2], ['sudan', 2], ['ethiopia', 2], ['somalia', 2], ['senegal', 2]],
        [['kenya', 2], ['ghana', 2], ['nigeria', 1], ['cameroon', 1], ['niger', 1], ['mauritania', 2], ['malaysia', 2], ['morocco', 1], ['tunisia', 1], ['algeria', 1], ['uk', 1], ['egypt', 1]],
        [['guinea', 1], ['sierra', 1], ['car', 1], ['cameroon', 1], ['kenya', 1], ['nigeria', 1], ['mauritania', 1], ['malaysia', 1], ['mali', 1], ['senegal', 1], ['niger', 1], ['chad', 1], ['sudan', 1], ['ethiopia', 1], ['tanzania', 1], ['somalia', 1]],
        [['gambia', 1], ['sierra', 1], ['car', 1], ['togo', 1], ['benin', 1], ['cameroon', 1], ['ghana', 1], ['sudan', 1], ['ethiopia', 1], ['somalia', 1], ['pakistan', 1], ['turkey', 1], ['saudi', 1], ['uae', 1], ['qatar', 1], ['oman', 1]],
        [['sierra', 1], ['usa', 1], ['ivory', 1], ['ghana', 1], ['togo', 1], ['nigeria', 1], ['cameroon', 1], ['morocco', 1], ['algeria', 1], ['libya', 1], ['pakistan', 1], ['china', 1], ['saudi', 1], ['uae', 1], ['djibouti', 1], ['maldives', 1]],
        [['guinea', 1], ['ivory', 1], ['ghana', 1], ['togo', 1], ['nigeria', 1], ['cameroon', 1], ['sierra', 1], ['tanzania', 2], ['uganda', 1], ['kenya', 1], ['ethiopia', 1], ['rwanda', 1], ['burundi', 1], ['car', 1], ['somalia', 1]],
        [['zambia', 1], ['south_korea', 1], ['mozambique', 1], ['zimbabwe', 1], ['botswana', 1], ['namibia', 1], ['angola', 1], ['car', 1], ['cameroon', 1], ['togo', 1], ['ghana', 1], ['ivory', 1], ['nigeria', 1], ['mali', 1], ['senegal', 1], ['gambia', 1]],
        [['south_africa', 2], ['namibia', 2], ['botswana', 2], ['zimbabwe', 2], ['mozambique', 2], ['madagascar', 2], ['comoros', 2], ['mauritius', 2]]
    ];

    function tracked(g, text, cx, y, spacing, strokeWidth) {
        var i;
        var widths = [];
        var total = spacing * (text.length - 1);
        for (i = 0; i < text.length; i += 1) {
            widths[i] = g.measureText(text.charAt(i)).width;
            total += widths[i];
        }
        var x = cx - total / 2;
        if (strokeWidth) { g.lineWidth = strokeWidth; g.strokeStyle = g.fillStyle; }
        g.textAlign = 'left';
        for (i = 0; i < text.length; i += 1) {
            if (strokeWidth) { g.strokeText(text.charAt(i), x, y); } else { g.fillText(text.charAt(i), x, y); }
            x += widths[i] + spacing;
        }
    }

    /* The reference lockup: black panel, outlined LIMKOKWING / UNIVERSITY,
       small solid tagline, and SIERRA LEONE reversed out of a white strip. */
    function paintLockup(g, cx, cy, atlasW) {
        var s = atlasW / 2048;
        var w = 520 * s;
        var h = 236 * s;
        var x = cx - w / 2;
        var y = cy - h / 2;
        var pad = 24 * s;
        var serif = 'Georgia, "Times New Roman", serif';
        g.save();
        g.fillStyle = '#070707';
        g.fillRect(x, y, w, h);
        g.textAlign = 'center';
        g.textBaseline = 'alphabetic';

        g.fillStyle = '#ffffff';
        g.font = '600 ' + (46 * s) + 'px ' + serif;
        tracked(g, 'LIMKOKWING', cx, y + 56 * s, 8 * s, 1.6 * s);
        g.font = '600 ' + (60 * s) + 'px ' + serif;
        tracked(g, 'UNIVERSITY', cx, y + 124 * s, 3 * s, 1.8 * s);

        g.fillStyle = 'rgba(255, 255, 255, .7)';
        g.fillRect(x + pad, y + 138 * s, w - pad * 2, Math.max(1, 2 * s));
        g.fillStyle = '#ffffff';
        g.font = '400 ' + (13 * s) + 'px ' + serif;
        tracked(g, 'OF CREATIVE TECHNOLOGY', cx, y + 160 * s, 7 * s);

        g.fillStyle = '#ffffff';
        g.fillRect(x, y + 178 * s, w, 58 * s);
        g.fillStyle = '#070707';
        g.font = '600 ' + (26 * s) + 'px ' + serif;
        tracked(g, 'SIERRA LEONE', cx, y + 216 * s, 9 * s);
        g.textAlign = 'center';
        g.restore();
    }

    /* ---------------------------------------------------------- atlas */

    var atlasCache = null;

    function buildAtlas(w, h) {
        if (atlasCache !== null && atlasCache.w === w && atlasCache.h === h) {
            return atlasCache.data;
        }
        var atlas = document.createElement('canvas');
        atlas.width = w;
        atlas.height = h;
        var g = atlas.getContext('2d', { willReadFrequently: false });
        if (!g) { return null; }
        var seam = 2;
        g.fillStyle = '#f2efe6';
        g.fillRect(0, 0, w, h);
        var rowH = h / PLAN.length;
        for (var r = 0; r < PLAN.length; r += 1) {
            var row = PLAN[r];
            var units = 0;
            var n;
            for (n = 0; n < row.length; n += 1) { units += row[n][1]; }
            var x = 0;
            for (n = 0; n < row.length; n += 1) {
                var key = row[n][0];
                var cw = (row[n][1] / units) * w;
                var paint = FLAGS[key];
                if (paint) {
                    g.save();
                    g.beginPath();
                    g.rect(x, r * rowH, cw - seam, rowH - seam);
                    g.clip();
                    g.translate(x, r * rowH);
                    paint(g, 0, 0, cw - seam, rowH - seam);
                    g.restore();
                }
                x += cw;
            }
        }
        paintLockup(g, w / 2, h / 2, w);
        try {
            atlasCache = { w: w, h: h, data: g.getImageData(0, 0, w, h).data };
        } catch (error) {
            /* A tainted or oversized canvas: the caller keeps its static image. */
            return null;
        }
        return atlasCache.data;
    }

    /* -------------------------------------------------------- renderer */

    function create(canvas, options) {
        var opts = options || {};
        var SIZE = opts.size || 520;
        var ATLAS_W = opts.atlasWidth || 1024;
        var ATLAS_H = ATLAS_W / 2;
        var spin = typeof opts.spin === 'number' ? opts.spin : 0.05;
        var fps = opts.fps || 30;
        var calm = !!opts.reducedMotion;
        var drag = !!opts.drag;
        var onFail = typeof opts.onFail === 'function' ? opts.onFail : function () {};
        var onReady = typeof opts.onReady === 'function' ? opts.onReady : function () {};
        var isAlive = typeof opts.isAlive === 'function' ? opts.isAlive : function () { return true; };

        if (!canvas || !canvas.getContext) { onFail(); return null; }
        var ctx = canvas.getContext('2d', { alpha: true });
        if (!ctx) { onFail(); return null; }
        canvas.width = SIZE;
        canvas.height = SIZE;

        var atlasData = buildAtlas(ATLAS_W, ATLAS_H);
        if (atlasData === null) { onFail(); return null; }

        var HALF = (SIZE - 1) / 2;
        var RADIUS = HALF - 1;
        var N = SIZE * SIZE;
        var normX;
        var normY;
        var normZ;
        var edge;
        var shadeA;
        var specA;
        var rimA;
        var ready = false;
        var lightX = -0.32;
        var lightY = 0.52;
        var lightZ = 0.79;

        var image = ctx.createImageData(SIZE, SIZE);
        var pixels = image.data;
        var angle = 0.03;       /* yaw */
        var pitch = typeof opts.tilt === 'number' ? opts.tilt : -0.09;
        var last = 0;
        var raf = 0;
        var running = false;
        var destroyed = false;
        var painted = false;
        var dragging = false;
        var lastX = 0;
        var lastY = 0;
        var velocity = 0;

        function paintedNow() {
            if (painted) { return; }
            painted = true;
            onReady();
        }

        /* A third-size draft drawn the moment the texture exists, so the
           sphere is on screen while the sharp one is still being computed.
           The browser smooths it up, and the sharp frame replaces it a paint
           later. */
        function drawCoarse() {
            var qSize = Math.round(SIZE / 3);
            var draft = document.createElement('canvas');
            draft.width = qSize;
            draft.height = qSize;
            var qc = draft.getContext('2d');
            if (!qc) { return false; }
            var qHalf = (qSize - 1) / 2;
            var qRadius = qHalf - 1;
            var qImage = qc.createImageData(qSize, qSize);
            var qPixels = qImage.data;
            var ca = Math.cos(angle);
            var sa = Math.sin(angle);
            var cp = Math.cos(pitch);
            var sp = Math.sin(pitch);
            for (var y = 0; y < qSize; y += 1) {
                for (var x = 0; x < qSize; x += 1) {
                    var out = (y * qSize + x) * 4;
                    var nx = (x - qHalf) / qRadius;
                    var ny = (qHalf - y) / qRadius;
                    var d2 = nx * nx + ny * ny;
                    if (d2 > 1) { continue; }
                    var nz = Math.sqrt(1 - d2);
                    var mx1 = nx * ca - nz * sa;
                    var mz1 = nx * sa + nz * ca;
                    var my0 = ny * cp + mz1 * sp;
                    var mz0 = -ny * sp + mz1 * cp;
                    var u = Math.atan2(mx1, mz0) / (Math.PI * 2) + 0.5;
                    var clampY = my0 > 1 ? 1 : (my0 < -1 ? -1 : my0);
                    var v = 0.5 - Math.asin(clampY) / Math.PI;
                    var tx = (u * ATLAS_W) | 0;
                    var ty = (v * ATLAS_H) | 0;
                    if (tx < 0) { tx = 0; } else if (tx >= ATLAS_W) { tx = ATLAS_W - 1; }
                    if (ty < 0) { ty = 0; } else if (ty >= ATLAS_H) { ty = ATLAS_H - 1; }
                    var src = (ty * ATLAS_W + tx) * 4;
                    var diffuse = nx * lightX + ny * lightY + nz * lightZ;
                    if (diffuse < 0) { diffuse = 0; }
                    var shade = 0.46 + diffuse * 0.78;
                    var spec = nz > 0 ? Math.pow(nx * -0.18 + ny * 0.42 + nz * 0.89, 42) * 90 : 0;
                    var rimT = 1 - nz;
                    var rim = rimT * rimT * rimT * 74;
                    qPixels[out] = Math.min(255, atlasData[src] * shade + spec + rim * 0.55);
                    qPixels[out + 1] = Math.min(255, atlasData[src + 1] * shade + spec + rim * 0.35);
                    qPixels[out + 2] = Math.min(255, atlasData[src + 2] * shade + spec + rim);
                    qPixels[out + 3] = Math.min(1, (1 - Math.sqrt(d2)) * qRadius * 0.5) * 255;
                }
            }
            qc.putImageData(qImage, 0, 0);
            ctx.clearRect(0, 0, SIZE, SIZE);
            ctx.drawImage(draft, 0, 0, SIZE, SIZE);
            paintedNow();
            return true;
        }

        /* The sharp sphere. Lighting is fixed to the sphere, not the rotation,
           so shade, specular and rim are computed once instead of every frame. */
        function buildFull() {
            if (ready || destroyed) { return; }
            normX = new Float32Array(N);
            normY = new Float32Array(N);
            normZ = new Float32Array(N);
            edge = new Float32Array(N);
            shadeA = new Float32Array(N);
            specA = new Float32Array(N);
            rimA = new Float32Array(N);
            for (var i = 0; i < N; i += 1) {
                var px = i % SIZE;
                var py = (i - px) / SIZE;
                var sx = (px - HALF) / RADIUS;
                var sy = (HALF - py) / RADIUS;
                var d2 = sx * sx + sy * sy;
                if (d2 > 1) { continue; }
                var nz = Math.sqrt(1 - d2);
                normX[i] = sx;
                normY[i] = sy;
                normZ[i] = nz;
                edge[i] = Math.min(1, (1 - Math.sqrt(d2)) * RADIUS * 0.5);
                var diffuse = sx * lightX + sy * lightY + nz * lightZ;
                if (diffuse < 0) { diffuse = 0; }
                shadeA[i] = 0.46 + diffuse * 0.78;
                specA[i] = nz > 0 ? Math.pow(sx * -0.18 + sy * 0.42 + nz * 0.89, 42) * 90 : 0;
                var rimT = 1 - nz;
                rimA[i] = rimT * rimT * rimT * 74;
            }
            ready = true;
            draw();
            if (!calm) { start(); }
        }

        function draw() {
            if (!ready) { drawCoarse(); return; }
            var cy = Math.cos(angle);
            var sy = Math.sin(angle);
            var cp = Math.cos(pitch);
            var sp = Math.sin(pitch);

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

                var shade = shadeA[k];
                var spec = specA[k];
                var rim = rimA[k];

                pixels[out] = Math.min(255, atlasData[src] * shade + spec + rim * 0.55);
                pixels[out + 1] = Math.min(255, atlasData[src + 1] * shade + spec + rim * 0.35);
                pixels[out + 2] = Math.min(255, atlasData[src + 2] * shade + spec + rim);
                pixels[out + 3] = alpha * 255;
            }

            ctx.putImageData(image, 0, 0);
            paintedNow();
        }

        function start() {
            if (running || destroyed || calm || !ready) { return; }
            running = true;
            last = 0;
            raf = window.requestAnimationFrame(frame);
        }

        function stop() {
            running = false;
            if (raf) { window.cancelAnimationFrame(raf); }
            raf = 0;
        }

        function frame(now) {
            if (!running) { return; }
            if (!isAlive()) { stop(); return; }
            raf = window.requestAnimationFrame(frame);
            if (now - last < 1000 / fps) { return; }
            var dt = last ? Math.min(0.06, (now - last) / 1000) : 0;
            last = now;
            if (!dragging) {
                angle += spin * dt + velocity;
                velocity *= 0.92;
                if (Math.abs(velocity) < 0.0001) { velocity = 0; }
            }
            draw();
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
            pitch = Math.max(-0.7, Math.min(0.7, pitch + dy * 0.006));
            velocity = dx * 0.0006;
            draw();
            if (event.cancelable) { event.preventDefault(); }
        }

        function pointerUp() {
            dragging = false;
        }

        if (drag) {
            canvas.addEventListener('pointerdown', pointerDown);
            canvas.addEventListener('pointermove', pointerMove, { passive: false });
            canvas.addEventListener('pointerup', pointerUp);
            canvas.addEventListener('pointercancel', pointerUp);
            canvas.addEventListener('pointerleave', pointerUp);
            canvas.style.touchAction = 'none';
        }

        function onVisibility() {
            if (document.hidden) {
                stop();
            } else if (isAlive()) {
                start();
            }
        }
        document.addEventListener('visibilitychange', onVisibility);

        function destroy() {
            destroyed = true;
            stop();
            document.removeEventListener('visibilitychange', onVisibility);
            if (drag) {
                canvas.removeEventListener('pointerdown', pointerDown);
                canvas.removeEventListener('pointermove', pointerMove);
                canvas.removeEventListener('pointerup', pointerUp);
                canvas.removeEventListener('pointercancel', pointerUp);
                canvas.removeEventListener('pointerleave', pointerUp);
            }
        }

        /* Show the draft immediately, then build the sharp sphere as soon as
           the browser has painted it. A double frame lets that paint commit
           without spending a fixed timeout on fast machines. */
        if (!drawCoarse()) {
            buildFull();
        } else {
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(buildFull);
            });
        }

        return {
            destroy: destroy,
            pause: stop,
            resume: function () { if (!destroyed && isAlive()) { start(); } }
        };
    }

    window.LeapGlobe = { create: create };
}());
