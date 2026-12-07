# Image assets: what each file is and where it came from

Every image the running application serves lives in
`digital-leap/public/assets/img/`. Nothing is loaded from a CDN, a font
service or any other host: the CSP is `script-src 'self'`, and the service
worker precaches the shell.

## Every scene is the team's own material

The landing page and the sign-in surface carry photographs the owner supplied,
not generated scenes. The landing hero is the **flag-waving crowd** outside the
university building (`hero-crowd`); the inset beside it is the **campus wall**
(`campus-wall`); the workflow band is the **table of students reviewing
documents** (`internship-table`); the evidence section carries the **board
members in front of the flags** (`board-members`); the founder band turns
four **portraits of Tan Sri Limkokwing** (`founder-1` to `founder-4`); the
closing band shows the
**Demo Week poster** (`demo-poster`); and the strip above the sign-in form is
the crowd photograph again. The only work done on any of them is local cropping,
resampling and WebP encoding. No content was added, removed, extended or
restyled, so none is captioned "illustrative".

On 29 November 2026 every supplied photograph was enhanced in place: each 1x
WebP was re-encoded from the original export at a higher quality, the half-size
candidates were resampled from the master instead of a lossy copy, and a
sharpened 2x candidate was derived for each scene. Retina screens now fetch the
`-2x` file through `srcset`, and the full-viewport sign-in backdrop uses CSS
`image-set()`, so the hero, workflow band, evidence photo, poster and sign-in
background are no longer stretched from a sub-1x file. Nothing was redrawn,
recoloured or replaced with generated imagery: the pass is resampling, unsharp
masking and WebP/JPEG re-encoding only, and the `sizes` attributes were
corrected to the measured layout widths.

The earlier generated `campus-hero*.jpg` scene and its "Illustrative scene"
caption were retired on 26 November 2026 at the owner's request; the three files
were deleted, and no template or stylesheet references them. The graduation
backdrop (`campus-graduation*.jpg`) and the old wide campus photo
(`campus-flags*.jpg`) were retired on 28 November 2026 when the landing and
sign-in pages were rebuilt; the files remain for reference, but nothing serves
them.

The globes are likewise the owner's artwork: the **flag sphere** is a circular
crop of the supplied globe poster, used as the landing seal, the orb halo and
the back face of the boot coin; the **earth globe** (`earth-globe`) is the
supplied earth render used as the coin's front face. The splash turns them as
one coin, then zooms the Sierra Leone flag.

## Provenance table

| File | Pixels | Bytes | Used by | Provenance |
| --- | --- | --- | --- | --- |
| `hero-crowd.jpg` | 828 × 540 | 111,025 | Landing hero lead (`srcset` 828w) and the sign-in strip above the form | **Team-supplied photograph** of students celebrating on campus. Locally cropped and resampled; no content changed |
| `hero-crowd.webp` | 828 × 540 | 117,762 | Same two places, WebP 1× candidate | Re-encoded 29 Nov 2026 at higher quality from the supplied export |
| `hero-crowd-sm.jpg` | 414 × 270 | 38,560 | `srcset` 414w candidate — 1× phones and narrow windows | Downscaled from `hero-crowd.jpg`; chosen only when the layout needs ≤414 px |
| `hero-crowd-sm.webp` | 414 × 270 | 45,734 | WebP 414w candidate | Resampled 29 Nov 2026 from the master, not from a lossy copy |
| `hero-crowd-2x.jpg` / `.webp` | 1656 × 1080 | 401,618 / 343,706 | Hero 1656w candidate; sign-in `image-set()` 2x | Bicubic upscale of the supplied export with a mild unsharp mask; no content changed |
| `campus-wall.png` | 537 × 561 | 336,483 | Landing hero inset (`.home-hero-side`), PNG fallback | **Team-supplied photograph** of the university building. Cropped and resampled |
| `campus-wall.webp` | 537 × 561 | 40,074 | Same inset, WebP 1× candidate | Re-encoded 29 Nov 2026 at higher quality from the PNG master |
| `campus-wall-sm.webp` | 269 × 281 | 16,656 | WebP 269w candidate for 1× widths | Resampled 29 Nov 2026 from the master |
| `campus-wall-2x.jpg` / `.webp` | 1074 × 1122 | 148,206 / 99,482 | Inset 1074w candidate | Bicubic upscale with a mild unsharp mask; no content changed |
| `internship-table.jpg` | 679 × 452 | 57,726 | Landing workflow band (`.home-band`) | **Team-supplied photograph** of students reviewing placement documents. Resampled |
| `internship-table.webp` | 679 × 452 | 64,630 | Same band, WebP 1× candidate | Re-encoded 29 Nov 2026 at higher quality |
| `internship-table-sm.jpg` | 340 × 226 | 20,996 | `srcset` 340w candidate, JPEG fallback | Downscaled from `internship-table.jpg` |
| `internship-table-sm.webp` | 340 × 226 | 23,268 | WebP 340w candidate | Resampled 29 Nov 2026 from the master |
| `internship-table-2x.jpg` / `.webp` | 1358 × 904 | 224,556 / 170,528 | Band 1358w candidate — the band is ~1200 px wide at desktop | Bicubic upscale with a mild unsharp mask; no content changed |
| `board-members.jpg` | 1080 × 565 | 110,163 | Landing evidence section (`.home-evidence-photo`) | **Team-supplied photograph** of board members before the flags. Resampled |
| `board-members.webp` | 1080 × 565 | 105,004 | Same section, WebP 1× candidate | Re-encoded 29 Nov 2026 at higher quality |
| `board-members-sm.jpg` | 540 × 283 | 41,499 | `srcset` 540w candidate, JPEG fallback | Downscaled from `board-members.jpg` |
| `board-members-sm.webp` | 540 × 282 | 43,356 | WebP 540w candidate | Resampled 29 Nov 2026 from the master |
| `board-members-2x.jpg` / `.webp` | 1600 × 837 | 251,107 / 175,062 | Evidence photo 1600w candidate | Bicubic upscale with a mild unsharp mask; no content changed |
| `demo-poster.jpg` | 495 × 620 | 83,285 | Landing closing band (`.home-cta-poster`) | **Team-supplied artwork**, the Demo Week poster. No content changed |
| `founder-1.jpg` | 500 × 250 | 17,652 | Founder band slideshow, frame 1 (`.home-founder-media`) | **Team-supplied photograph** of Tan Sri Limkokwing. Colour ×1.06, contrast ×1.05, sharpness ×1.2; no content changed |
| `founder-2.jpg` | 900 × 631 | 69,246 | Founder band slideshow, frame 4 | **Team-supplied photograph** at the desk with the awards. Same mild enhancement; no content changed |
| `founder-3.jpg` | 701 × 438 | 55,317 | Founder band slideshow, frame 2 | **Team-supplied photograph** with the trophies. Same mild enhancement; no content changed |
| `founder-4.jpg` | 547 × 365 | 35,363 | Founder band slideshow, frame 3 | **Team-supplied photograph** at the graduation podium. Same mild enhancement; no content changed |
| `demo-poster.webp` | 495 × 620 | 83,860 | Same figure, WebP 1× candidate | Re-encoded 29 Nov 2026 at higher quality |
| `demo-poster-sm.jpg` | 248 × 310 | 27,137 | `srcset` 248w candidate, JPEG fallback | Downscaled from `demo-poster.jpg` |
| `demo-poster-sm.webp` | 248 × 310 | 28,596 | WebP 248w candidate | Resampled 29 Nov 2026 from the master |
| `demo-poster-2x.jpg` / `.webp` | 990 × 1240 | 287,662 / 220,896 | Poster 990w candidate | Bicubic upscale with a mild unsharp mask; no content changed |
| `earth-globe.jpg` | 447 × 447 | 43,360 | Boot splash coin, front face (PNG-free JPEG fallback) | **Team-supplied earth render.** Circular crop; no content changed |
| `earth-globe.webp` | 447 × 447 | 39,290 | Splash coin front face, WebP candidate | Lossy WebP of the JPEG |
| `earth-globe-sm.jpg` | 224 × 224 | 13,338 | `srcset` 224w candidate for 1× splash sizes | Downscaled from `earth-globe.jpg` |
| `earth-globe-sm.webp` | 224 × 224 | 10,092 | WebP 224w candidate | Lossy WebP of the small JPEG |
| `globe-flag-sphere.png` | 340 × 340 | 192,590 | Splash orb halo and coin back face (PNG fallback), landing seal (PNG fallback) | **Team-supplied artwork.** Circular crop of the supplied globe poster, soft edge and warm rim retained |
| `globe-flag-sphere.webp` | 340 × 340 | 22,002 | Same three places, WebP candidate | Lossy WebP of the PNG; served first through `<picture>` |
| `campus-flags.jpg` | 1320 × 741 | 261,246 | Retired 28 November 2026; nothing serves it | Team-supplied photograph, kept for reference only |
| `campus-flags-960.jpg` | 960 × 539 | 109,329 | Retired with `campus-flags.jpg` | Downscaled copy, kept for reference only |
| `campus-graduation.jpg` | 1904 × 680 | 229,138 | Retired 28 November 2026; nothing serves it | Team-supplied photograph, kept for reference only |
| `campus-graduation-960.jpg` | 960 × 343 | 91,675 | Retired with `campus-graduation.jpg` | Downscaled copy, kept for reference only |
| `limkokwing-graduation.jpg` | 952 × 340 | 112,666 | Not referenced by the running app | The supplied graduation photograph at its original export size |
| `leap-badge.png` | 1330 × 1060 | 430,346 | Brand only; kept for the report and previews | Trimmed from `docs/brand-source/leap-badge.jpeg` (supplied badge) |
| `leap-globe.png` | 456 × 456 | 474,886 | Not referenced by the running app | Circular crop of `docs/brand-source/limkokwing-globe.png`, white removed |
| `leap-mark.png` | 1158 × 625 | 154,292 | Not referenced by the running app (social/splash plate) | Badge plate cut from the supplied badge |
| `leap-wordmark-ink.png` | 1013 × 566 | 78,374 | Superseded 3 December by `leap-logo-mark.png`; kept for earlier report figures | Transparent "Leap" + arc cut from the supplied badge, charcoal |
| `leap-wordmark-ivory.png` | 1013 × 566 | 79,673 | Superseded 3 December; kept for earlier report figures | Same cut-out, ivory |
| `leap-wordmark-gold.png` | 1013 × 566 | 79,825 | Superseded 3 December; kept for earlier report figures | Same cut-out, gold |
| `leap-logo.png` | 1000 × 796 | 128,332 | Sign-in brand tile (`.logo-tile`); topbar, auth nav and landing header as the white `.brand-badge` stamp (3 December) | **Owner-supplied artwork.** Full official LEAP lockup cut from the supplied photograph `WhatsApp Image 2026-11-24 at 2.16.23 PM.jpeg` (levels-corrected, white paper background kept), no redraw |
| `leap-logo-mark.png` | 720 × 390 | 29,441 | Install page header, footers, PWA install prompt | Same supplied photograph: tight opaque crop of the black "Leap" plate (source rows 59–685, cols 101–1258) |
| `diva-logo.png` | 840 × 823 | 209,458 | Preview/screenshots only | DIVA brain mark, part of the supplied badge |
| `diva-mark.png` | 256 × 256 | 42,076 | DIVA page header | 96 px derivative of the DIVA mark, enlarged for retina |
| `diva-mark-sm.png` | 96 × 96 | 11,159 | Corner launcher and DIVA header | Compact transparent draft of the same mark |
| `icon-192.png` | 192 × 192 | 55,491 | Web app manifest, favicon, apple-touch-icon, shortcuts | Gold LEAP wordmark on a charcoal/sage gradient tile, rounded 22%; rasterised locally from the supplied gold wordmark |
| `icon-512.png` | 512 × 512 | 325,021 | Web app manifest, install surfaces | Same tile at 512 px |
| `icon-maskable-512.png` | 512 × 512 | 323,598 | Web app manifest `purpose: maskable`; precached by the service worker | Full-bleed version (no rounded corners) with the wordmark at 54% width so Android's circle/squircle crop cannot clip it |
| `limkokwing-logo.png` | 130 × 75 | 16,201 | Footer (`site-foot`) and the LUCT lockup | University logo, used to identify the institution |

The two originals in `docs/brand-source/` are the supplied artwork; everything
derived from them is recolouring and cut-out work done locally, not redrawing.
`docs/brand-preview/` holds preview exports of the same family. The crowd,
campus, table, board and poster photographs and the earth render are likewise
the team's own files, cropped and resampled rather than redrawn.

## Rules that follow from the table

1. **The wordmark is never placed on a photograph.** Use the ink variant on
   light surfaces and the ivory or gold variant on dark ones.
2. **Do not stretch the wordmark.** Its ratio is 1.79 : 1; height 28–40 px in
   headers.
3. **Do not upscale the globes.** The flag sphere is a 340 px crop shown at most
   ~210 CSS px (the seal and the orb halo), and the earth globe is 447 px shown
   at most 288 CSS px on the splash coin. Both stay sharp at 1× and 1.5×
   density; above that the browser is enlarging them. Neither is ever stretched
   wider than square.
4. **Any picture that is not a photograph says so.** The landing and sign-in
   photographs are real and are captioned for place (“Limkokwing students ·
   campus event”, “Campus, Freetown”, “Limkokwing students”), and the closing
   poster is captioned “End of Semester Demo Week”. If a generated image is
   ever added it must carry an “Illustrative scene” caption instead. Team-
   supplied photographs are enhanced in place — resampled, sharpened, never
   swapped for a generated stand-in.
5. **Keep the size budget.** Each new picture ships three candidates: the full
   WebP for high-density screens, the small WebP/JPEG for 1× widths, and the
   full JPEG or PNG as a fallback. A 390 px phone at 2× selects the full WebP —
   87 KB for the hero crowd, 76 KB for the board, 66 KB for the poster, 48 KB
   for the table and 32 KB for the campus wall, all under the 120 KB target;
   the 39 KB earth WebP is the only splash image. When a scene is re-exported,
   re-check every candidate, the byte count and the `srcset` descriptors
   together.
6. **The launcher splash is the same charcoal as the app.** Android draws its
   own splash from `manifest.webmanifest` (icon on `background_color`), so the
   manifest name is the short “Digital LEAP”, `background_color` and
   `theme_color` stay `#0b0d0c`, and the icon must be the gold-on-charcoal tile.
   A cream or white manifest tile is how the old splash reappeared after the
   in-app flag-globe sequence was redesigned.
