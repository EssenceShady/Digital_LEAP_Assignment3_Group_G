# Screenshots for the user guide and report

The captures live in `pwa/`. They were taken from the running application at
`http://localhost/Digital_LEAP_Assignment3_Group_G/digital-leap/` on the seeded
demo accounts, with browser chrome cropped out.

## Naming

`<role>-<page>-<width>.png`, where `<role>` is the account used
(student, supervisor, mentor, coordinator, management, admin), `<page>` is the
route shown, and `<width>` is the viewport width in pixels: `1440` for desktop,
`360` for the narrow layout. Six further files cover offline and sync states and
use their own widths (`420` for the offline page, `460` for the sync strip).

## Current set

154 files: 74 pages captured at both widths (148 files) plus six state shots.

- `student-*` (17) — dashboard, apply, career fair, preferences, placement,
  logbook list, new logbook, self-evaluation, report, results, profile,
  messages, notifications, DIVA, DIVA report check, guidebook, settings
- `supervisor-*` (9) — dashboard, queue, evaluation, profile, messages,
  notifications, DIVA, guidebook, settings
- `mentor-*` (13) — dashboard, students, visits, visit form, evaluation,
  logbook, reports, profile, messages, notifications, DIVA, guidebook, settings
- `coordinator-*` (14) — dashboard, applications, placements, allocation, visits,
  organisations, grades, printable grades, profile, messages, notifications,
  DIVA, guidebook, settings
- `management-*` (8) — dashboard, KPIs, printable KPIs, profile, notifications,
  DIVA, guidebook, settings
- `admin-*` (13) — dashboard, users, user form, roles, audit, feedback, mail,
  application settings, profile, notifications, DIVA, guidebook, settings
- `offline-fallback-420.png`, `offline-cached-page-420.png`,
  `offline-cached-real-420.png`, `offline-fallback-real-420.png` — the offline
  page served by the service worker while the network is down
- `sync-strip-queued-460.png`, `sync-strip-drained-460.png` — the sync strip with
  drafts waiting and after they have drained

`diva-welcome.png` sits one level up and is the welcome-state figure linked from
`docs/Digital_LEAP_User_Guide.md`.

## Used in the report

Figures 5 to 17 of `REPORT/Digital_LEAP_Assignment3_Report.docx` use these files:

| Figure | File |
| --- | --- |
| 5 | `pwa/student-dashboard-1440.png` |
| 6 | `pwa/student-student-apply-1440.png` |
| 7 | `pwa/student-student-logbook-new-1440.png` |
| 8 | `pwa/coordinator-coordinator-placements-1440.png` |
| 9 | `pwa/supervisor-supervisor-queue-1440.png` |
| 10 | `pwa/mentor-mentor-evaluation-1440.png` |
| 11 | `pwa/coordinator-coordinator-grades-1440.png` |
| 12 | `pwa/admin-admin-audit-1440.png` |
| 13 | `pwa/student-diva-1440.png` |
| 14 | `pwa/offline-fallback-real-420.png` |
| 15 | `pwa/sync-strip-queued-460.png` |
| 16 | `pwa/student-dashboard-360.png` |
| 17 | `pwa/student-settings-1440.png` |

## Known gaps

Nothing in the six-role set is now uncaptured: `settings` and `guidebook` were
added for every role in the 1 December recapture. `phase20/` holds the four
colour-theme variants of the settings page, and `phase19/` holds the guidebook
list, reader and phone variants as `list-*` and `reader-*`.

Capture from the running application only. Do not screenshot the code editor,
the XAMPP control panel or a database client, and do not include any password
in a screenshot.

## Phase 9 captures (25 November 2026)

Six extra files in `phase9/` cover the Phase 9 polish pass: the landing hero
at 1440 and at 390 (both showing the `srcset` delivery), the phone sign-in with
the illustrative strip, the DIVA launcher on **My placement**, the prefilled
DIVA composer, and the guided tour at its **Feedback has a home** step. Naming
is `phase9-<what>-<width>.png`; the files drop the prefix inside the folder
itself. `phase9/signin-390.png` predates the owner's request to restore the
supplied photograph and the 28 November restyle, so use
`phase14/signin-390.png` for anything current. The phase 10 sign-in rows below
are the 25 November state and are kept as history.

## Phase 10 captures (25 November 2026)

Eight files in `phase10/` record the owner-requested corrections:

| File | Shows |
| --- | --- |
| `signin-1440.png` | The sign-in backdrop as the owner's own graduation photograph, enlarged 2× and sharpened |
| `signin-390.png` | The same photograph as the 150 px strip above the card, captioned **Limkokwing graduation** |
| `diva-scroll-1440.png` | A six-turn DIVA conversation inside the bounded chat card, composer pinned below it |
| `diva-scroll-390.png` | The phone layout: chat first, history below, stream open at the newest answer |
| `chat-390.png` | A placement thread on a 390 × 844 phone with 28 / 48 px system insets: dark status strip, header and thread head clear of the icons, page scrolled with the composer pinned over the card's lower edge |
| `chat-scrolled-390.png` | The same thread after a drag that began on a message — the page moved, which it could not do before |
| `diva-390.png` | DIVA at 390 px as one page scroller, composer at the safe-area edge, no inner box |
| `chat-1440.png` | The desktop thread unchanged: bounded card, transcript's own scrollbar, **Back to inbox** and the DIVA launcher still present |

The two DIVA captures were taken on a temporary six-turn conversation that was
deleted from the database afterwards, so the shipped demo data stays clean.


## Phase 11 captures (26 November 2026)

Nine files in `phase11/` record the boot splash and the landing page rebuilt
around the owner's own globe and campus photographs:

| File | Shows |
| --- | --- |
| `splash-1440.png` | The boot splash mid-turn on a cold tab: the globe coin showing its flag face, two orbit rings, the ivory wordmark, the two-line subtitle and the gold meter part-filled |
| `splash-390.png` | The same splash on a 390 × 844 phone at DPR 3, with the subtitle stacked on two lines and the meter fill visible |
| `splash-390-reduced.png` | The calm variant: same composition with every animation stopped and the meter resting at 64 % |
| `landing-1440.png` | The restructured landing: centred copy, then the flag-waving crowd filling the column with the globe seal, caption and proof bar below |
| `landing-390.png` | The phone landing at 390 px: the 960 px candidate in the stage, the caption chip bottom-left on two lines and no horizontal scroll |
| `stage-390.png` | The stage alone on a phone, showing the drift crop, the seal at the upper left and the caption cleared of the Online dot at the lower left |
| `workspace-1440.png` | `section.home-workspace`: the three numbered notes beside the coordinator dashboard mock |
| `workspace-390.png` | The same section stacked to one column on a phone |
| `roles-1440.png` | The six role cards after their scroll-reveal stagger |

The splash captures were taken on a fresh tab with cleared session storage; a
second navigation shows no splash. All captures come from the running
application at `http://localhost/Digital_LEAP_Assignment3_Group_G/digital-leap/`.


## Phase 12 captures (28 November 2026)

Nine files in `phase12/` record the rebuilt account surface. The owner's two
account-modal references set the structure — tabs, a large round portrait and a
crop dialog — while the palette stayed the application's own.

| File | Shows |
| --- | --- |
| `profile-desktop.png` | The full page at 1440 px: status line, identity card with the initials circle and photo controls, the **Account** / **Security** tab row, the details form, the account summary and the CV card |
| `profile-security.png` | The **Security** tab: padlocked password card, the four rules as a two-column checklist, **Account protection** with the email on one line, and the numbered **Stay secure** notes |
| `profile-edit-current-1440.png` | **Edit** opens the existing graduation photo in the crop editor at 1440 px, with the circular guide, zoom controls and no file picker |
| `profile-tablet.png` | The same page at 768 px: one account column, the two side cards still side by side, the identity card stacked and the photo controls in a row |
| `profile-phone390.png` | The 390 px phone layout: the tab row as two equal buttons, the photo form centred, and one column of cards with no sideways scroll |
| `profile-phone320.png` | The 320 px floor: 284 px column, the programme badge wrapping by word, and the same controls intact |
| `profile-editor.png` | The crop dialog after choosing the graduation photograph: the picture on a 640 px canvas with the circular guide, dimmed surround, zoom row at 1.6× and an empty error slot |
| `profile-editor-320.png` | The chosen-photo crop dialog at 320 px, 284 px wide at x 18–302 with a 232 px canvas, fully inside the viewport |
| `profile-edit-current-320.png` | The same **Edit** action on the current photo at 320 px, 284 px wide at x 18–302, with the page still reporting zero horizontal overflow |

The captures were taken in headless Chrome at 1440 × 1000, 768 × 1024,
390 × 844 and 320 × 720. The photo shown in the editor is
`public/assets/img/campus-graduation-960.jpg`. The original editor captures
loaded it into the file input and cancelled or applied it in the dialog; the
`profile-edit-current-*` captures opened that same test photo through **Edit**
after it was served temporarily as the student's avatar. It was never saved,
and the temporary avatar was removed, so the seeded accounts still carry their
original photos.


## Phase 13 captures (28 November 2026)

Fifteen files in `phase13/` record the Limkokwing restyle: the coin-to-flag
splash, the rebuilt landing and sign-in pages, and the six role dashboards.

| File | Shows |
| --- | --- |
| `splash-1440.png` | The splash after the earth-and-flag coin has settled: the flag face filling the orb, the ivory wordmark, subtitle and part-filled meter |
| `landing-1440.png` | The landing hero at 1440 px: black ground, the crowd photograph with the globe seal, the campus inset captioned **Campus, Freetown**, and the proof bar |
| `landing-workflow-1440.png` | The workflow band: the table photograph above the five numbered steps |
| `landing-footer-1440.png` | The structured footer: brand column, three link columns, the university lockup and the fine print |
| `landing-390.png` | The landing at 390 px: one-column hero, no sideways scroll |
| `signin-1440.png` | The sign-in split view: brand copy on the left, the crowd strip above the card, and the six demo buttons |
| `signin-390.png` | The phone sign-in: stacked brand, the photo strip, the form and the demo list |
| `dashboard-student-1440.png` | The student dashboard: lime accent hero with the rotating flag-globe seal, the **logbook** badge, and six KPI cards |
| `dashboard-supervisor-1440.png` | The supervisor dashboard in the sand accent, with the **to review** badge |
| `dashboard-mentor-1440.png` | The mentor dashboard in the teal accent, with the **visits** badge |
| `dashboard-coordinator-1440.png` | The coordinator dashboard in the blue accent, with the **to review** badge |
| `dashboard-management-1440.png` | The management dashboard in the gold accent, with the **placements** badge |
| `dashboard-admin-1440.png` | The administrator dashboard in the slate accent, with the **events today** badge |
| `dashboard-student-390.png` | The student dashboard on a 390 px phone: hero stacked, seal hidden, KPI cards single-column |
| `dashboard-coordinator-390.png` | The coordinator dashboard at 390 px |

Captured in headless Chrome at 1440 × 1000 and 390 × 844 with cleared cookies
between roles. Each session signed in through the demo buttons on the seeded
database. The full run is TC-288 to TC-295 in `docs/test-log.md`.

## Phase 14 captures (28 November 2026)

Four files in `phase14/` record the demo student account replacement. The
seeded student row is now **Alie Kross** (`alie.kross@leap.edu.sl`), so the
phase 13 sign-in captures, which still show the previous demo name, are history.

| File | Shows |
| --- | --- |
| `signin-1440.png` | The sign-in page at 1440 with the Student demo button carrying `alie.kross@leap.edu.sl` |
| `signin-390.png` | The same page on a 390 × 844 phone at DPR 2, one demo card per row |
| `dashboard-1440.png` | The student dashboard after the one-click sign-in: **Welcome back, Alie**, 92 % logbook, placement at Bright Future Mining |
| `profile-1440.png` | **Account and security** showing Alie Kross, `alie.kross@leap.edu.sl`, registration 905005601 and the programme badge |

Captured in headless Chrome from the running application on the seeded database;
the install prompt was dismissed before each frame. The full case is TC-295.

## Phase 15 captures (29 November 2026)

Six files in `phase15/` record the whole-system interaction pass: sortable
tables on desktop and phones, the compact mobile sort control, and the
on-view chart bars. Every frame is the dark Limkokwing palette, captured in
headless Chrome against the seeded demo database with cookies cleared between
roles.

| File | Shows |
| --- | --- |
| `table-sort-users-1440.png` | `admin/users` with the **Account** column sorted ascending: the gold arrow on the active heading and the amber flash on the sorted cells |
| `table-sort-grades-1440.png` | The coordinator grade sheet after sorting **Total**; the active heading carries the arrow and the column flashes |
| `table-sort-control-390.png` | The phone grade sheet: **Sort by** select and **Ascending** toggle above the stacked cards, with Organisation sorted alphabetically |
| `table-stacked-390.png` | The grade sheet as stacked cards, the sort heading row hidden, one card per placement |
| `kpi-bars-1440.png` | Management **Quality indicators** after the bars have grown on view: twelve weekly columns and the grade, placement and visit meters filled to their values |
| `kpi-bars-390.png` | The same page on a 390 × 844 phone: stacked organisation cards and filled status meters, no sideways scroll |

The full run is TC-296 to TC-303 in `docs/test-log.md`.

## Phase 16 captures (29 November 2026)

Nine files in `phase16/` record the splash and scroll pass: the rebuilt
flag-globe splash at desktop, tablet and phone widths, the drag interaction,
and the two chat surfaces after the wheel has been handed from the list to
the page. Captured in headless Chrome against the seeded demo database.

| File | Shows |
| --- | --- |
| `splash-1440.png` | The rebuilt globe at 1440: dense national-flag patchwork with light seams and the frameless **LIMKOKWING UNIVERSITY / SIERRA LEONE** lockup, held on screen |
| `splash-768.png` | The same stage at 768 × 1024 with no horizontal scrollbar after the nav fix |
| `splash-390.png` | The stage on a 390 × 844 phone, globe still centred and legible |
| `globe-drag-before.png` | The globe at rest with the lockup on the front centre |
| `globe-drag-after.png` | The same globe after a real pointer drag: the lockup and flags have turned to the right edge of the sphere |
| `messages-chain-1440.png` | The messages thread at 1440 after the wheel reached the list end and the page continued to its bottom, footnote in view |
| `diva-chain-1440.png` | DIVA at 1440 after the chat log scrolled to 828 px and the page carried on to 151 px, the sections below now reachable |
| `messages-page-390.png` | The messages page on a 390 phone scrolled to its end |
| `diva-page-390.png` | The DIVA page on a 390 phone scrolled to its end |

The full run is TC-304 to TC-308 in `docs/test-log.md`.

## Phase 17 captures (29 November 2026)

Four files in `phase17/` record the globe startup pass. The globe itself is
unchanged; the captures show the held stage at each layout width with the sharp
frame on screen. Captured in headless Chrome against the seeded demo database.

| File | Shows |
| --- | --- |
| `globe-held-1440.png` | The full stage at 1440 during the hold: flag patchwork, frameless lockup, six chips, **DRAG TO EXPLORE**, wordmark and **PREPARING YOUR WORKSPACE** |
| `globe-held-768.png` | The same stage at 768 × 1024, globe centred, no horizontal scrollbar |
| `globe-held-390.png` | The phone stage at 390 × 844 with the lockup still legible |
| `globe-held-360.png` | The narrowest stage at 360 × 740, chips clipped at the edges as designed |

The full run is TC-309 to TC-313 in `docs/test-log.md`.

## Phase 18 captures (29 November 2026)

Ten files in `phase18/` record the chip-drift and landing-context pass. The
chip captures are two samples 1.4 s apart; the chips keep their places but have
shifted by a few pixels, which is the drift. The landing captures show the new
copy at each width, with the install prompt visible because each run used a
fresh browser profile. The DIVA capture is the signed-in page.

| File | Shows |
| --- | --- |
| `chips-1440-a.png` | The held splash at 1440, first drift sample: all eight chips around the globe |
| `chips-1440-b.png` | The same stage 1.4 s later, every chip a few pixels from its first position |
| `chips-390-a.png` | The phone splash at 390 × 844, the four visible chips mid-drift |
| `landing-1440-hero.png` | The landing hero at 1440 with the rewritten lead and the **Installs to the phone · runs offline** strip |
| `landing-1440-diva.png` | The DIVA section at 1440: new kicker, the quiet byline under the body, and the chat mock |
| `landing-1440-evidence.png` | The evidence grid at 1440, including **Mobile first, installable** |
| `landing-768-hero.png` | The hero at 768 × 1024 |
| `landing-390-hero.png` | The hero at 390 × 844 with the full lead wrapping cleanly |
| `landing-390-diva.png` | The DIVA section at 390 × 844 |
| `diva-credit-page-1440.png` | The signed-in DIVA page at 1440 with the matching **A separate module** credit card in the sidebar |

The full run is TC-314 to TC-319 in `docs/test-log.md`.

## Phase 19 captures (29 November 2026)

Fifteen files in `phase19/` record the chip-clearance, message-thread,
phone-guidebook and landing-DIVA pass. Chips are two samples 1.4 s apart on the
same held splash; the install banner and the floating DIVA button appear in most
signed-in captures because each run used a fresh browser profile.

| File | Shows |
| --- | --- |
| `chips-1440-a.png` | The held splash at 1440 after the clearance pass: all eight chips outside the sphere's ring, first drift sample |
| `chips-1440-b.png` | The same stage 1.4 s later, every chip a few pixels from its first position |
| `chips-768-a.png` | The stage at 768 × 1024, eight chips, no overlap |
| `chips-390-a.png` | The phone stage at 390 × 844 with the four visible chips clear of the globe |
| `thread-1440.png` | The messages conversation at 1440 filling the window: grouped turn, larger bubbles, composer with the audit note under it |
| `thread-768.png` | The same conversation at 768 × 1024 |
| `thread-390.png` | The phone conversation at 390 × 844 with the sticky composer |
| `list-1440.png` | The guidebook page at 1440: each row's **Open in PDF** |
| `list-768.png` | The same list at 768, rows now carrying **Read page** |
| `list-390.png` | The phone list at 390 with **Read page** on every row |
| `reader-1440.png` | The in-app reader at 1440 showing page 7 of 25 with the pager |
| `reader-390.png` | The phone reader at 390: page 7 as printed, with **Page 6** and **Page 8** |
| `diva-source-390.png` | DIVA's text page at 390, whose PDF link is replaced by **Open page 7 as printed** |
| `landing-diva-1440.png` | The DIVA section at 1440 with the LEAP-role copy and no byline |
| `landing-diva-390.png` | The same section at 390 × 844 |

The full run is TC-320 to TC-324 in `docs/test-log.md`.

## Phase 20 captures (1 December 2026)

Seven files in `phase20/` record the rebuilt **My settings** page and the four
colour themes it offered at the time. Each frame is the same seeded student
(`mohamedalie247@gmail.com`) signed in; the desktop onyx frame is the saved
default, and the three other theme frames are live previews taken without
saving. Captured in headless Chrome against the running application with the
install banner dismissed. Plum Dusk was retired on 1 December in favour of
Graphite, Bone and Daylight — the phase 22 captures below supersede this set.

| File | Shows |
| --- | --- |
| `settings-onyx-1440.png` | The full page at 1440: the account header, the **Appearance** gallery with Onyx & Gold selected, the notification switches and reading controls, and the save bar |
| `settings-onyx-768.png` | The same page at 768 × 1024: the theme gallery in two columns, the two preference cards stacked |
| `settings-onyx-390.png` | The 390 × 844 phone: one column, the theme gallery in two compact rows, no sideways scroll |
| `settings-onyx-360.png` | The 360 × 740 floor: the same two-column gallery at 144 px per card, scroll width equal to viewport |
| `settings-sapphire-1440.png` | Sapphire Night mid-preview: navy ground, ice-blue switches and the **Previewing · Sapphire Night** chip |
| `settings-ember-1440.png` | Forest Ember mid-preview: pine ground with the ember action colour |
| `settings-plum-1440.png` | Plum Dusk mid-preview (palette since retired): aubergine ground with the orchid action colour |

The theme choice is stored as `ui.theme` in `user_preference` and painted as
`<html data-theme>`, so it follows the account rather than the browser.

## Phase 21 captures (1 December 2026)

Six files in `phase21/` record the landing founder band and the rebuilt sign-in
and register pages with their new header, footer and **Back to home** link.
Guest pages, no account required; captured in headless Chrome against the
running application after the boot splash had left.

| File | Shows |
| --- | --- |
| `signin-1440.png` | Sign-in at 1440: the landing-style header with the LEAP wordmark, **Back to home** and **Create account**, the quiet brand column, and the dark card with a serif **Welcome back**, lime accent rule and demo roles |
| `signin-390.png` | The 390 × 844 phone: one-row header, crowd strip, card below, no sideways scroll |
| `register-1440.png` | Register at 1440: the same chrome with a ghost **Sign in**, serif **Create your account** and the dark form fields and selects |
| `register-390.png` | The phone register page at 390 × 844 |
| `founder-1440.png` | The **Tan Sri Limkokwing** band at 1440: centred serif name, the founder's line with its closing quote mark, the attribution and three numbered facts |
| `founder-390.png` | The same band at 390 × 844, facts stacked in one column |

## Phase 22 captures (1 December 2026)

Thirty files in `phase22/` record the rebuilt student tracking screen with
its offline live map, the six-palette appearance gallery, the turning seals
and the founder-band slideshow
— the three original
dark grounds plus the new monochrome Graphite and the two bright grounds, Bone
and Daylight. Each theme frame was taken after saving that palette through the
real settings form, so it is the stored state, not a preview. The seeded student
(`mohamedalie247@gmail.com`) was signed in throughout and the account was
restored to Onyx & Gold afterwards.

| File | Shows |
| --- | --- |
| `tracking-idle-1440.png` | The tracking screen before a check-in: the status card, the legible state readout and the map card at rest |
| `tracking-live-1440.png` | A live check-in: the pulsing **On site** state, elapsed time and the map centred on the captured position |
| `tracking-onsite-1440.png` | On site with the distance, accuracy and timestamp readouts filled in |
| `tracking-onsite-768.png` | The same on-site state at 768 × 1024: the map card above the readouts, no sideways scroll |
| `tracking-onsite-390.png` | The 390 × 844 phone: one column, the map sized to the card, no horizontal overflow |
| `tracking-closed-1440.png` | The day closed: the completed state in the gold **out** colour and the next action named |
| `tracking-map-live.png` | The map tile alone at full size, showing the marked position and its radius ring |
| `settings-graphite-1440.png` | Graphite saved: a genuinely black, white and silver page — no colour anywhere, status carried by words |
| `dash-graphite-1440.png` | The student dashboard on Graphite |
| `placement-graphite-1440.png` | The placement and tracking screen on Graphite |
| `settings-bone-1440.png` | Bone saved: warm ivory ground, brass and olive actions, dark type |
| `dash-bone-1440.png` | The student dashboard on Bone |
| `placement-bone-1440.png` | The placement and tracking screen on Bone, map card readable on the light ground |
| `diva-bone-1440.png` | DIVA on Bone, proving the chat surface follows a light palette |
| `settings-bone-768.png` | The gallery on Bone at 768: six cards in a two-column grid |
| `settings-bone-390.png` | The 390 × 844 phone on Bone: two compact card columns, dark readable copy, scroll width equal to the viewport |
| `settings-daylight-1440.png` | Daylight saved: bright white ground with blue and teal actions |
| `dash-daylight-1440.png` | The student dashboard on Daylight |
| `placement-daylight-1440.png` | The placement and tracking screen on Daylight |
| `settings-six-1440.png` | The gallery with all six palettes visible at 1440 in a 3 × 2 grid, from Onyx & Gold to Daylight; this is the frame used for Figure 17 in the report |
| `landing-globe-1440.png` | The landing hero with the supplied sphere turning: the 300 px canvas over the still picture |
| `dashboard-globe-1440.png` | The student dashboard hero seal carrying the same turning sphere beside the headline |
| `dashboard-globe-390.png` | The same dashboard at 390 × 844: the hero side is hidden and the page keeps the viewport width |
| `review-settings-1440.png` | Settings during the review sweep at 1440: six cards across 1403 px inside a 1418 px viewport |
| `review-placement-1440.png` | The placement and tracking screen during the review sweep |
| `review-diva-1440.png` | DIVA during the review sweep, chat surface intact |
| `landing-founder-1440.png` | The founder band at 1440 with the first supplied portrait behind the quote, the scrim and the three numbered facts |
| `landing-founder-390.png` | The same band at 390 × 844: one-column facts, the portrait still behind the copy, no sideways scroll |
| `dashboard-ember-1440.png` | The student dashboard on Forest Ember at 1440, the palette the owner chose |
| `dashboard-ember-390.png` | The same Ember dashboard at 390, showing the phone now carries the desktop colours exactly |

Every palette holds body pairs at ≥4.5:1 and large text at ≥4:1, measured by
compositing each computed foreground over its resolved backdrop; the six cards
lay out 3-up at 1440, 2-up at 768 and 390, and no width introduced horizontal
scroll.

## Phase 23 captures (3 December 2026)

Six files in `phase23/` record the phone installation guide at `?r=install`.
The page has to read both on the dark landing shell, where a guest or a phone
lands, and inside the themed workspace, so the set carries the guest frames plus
a light-palette pair.

| File | What it shows |
| --- | --- |
| `install-guide-1440.png` | The whole guide as a guest: the intro with the secure-address flag, step 1 with the QR of this deployment's own address beside the copyable URL, the four device tabs with **Computer** selected and the one-tap **Install now** control |
| `install-guide-android-1440.png` | The same page after the **Android** tab is picked — `aria-selected` moved, only `install-panel-android` visible, the Chrome menu path and its note in place |
| `install-guide-768.png` | Tablet width: the address column stacks under the QR plate, the tabs wrap, and the scroll width stays at the viewport |
| `install-guide-390.png` | Phone width: the QR plate at 300 px, the address wrapping wherever it must, one column throughout and no sideways scroll |
| `install-guide-bone-1440.png` | The guide signed in as the student on the light **Bone** palette — the frame that exposed the invisible closing heading, where a global heading rule beat the band's inherited ink |
| `install-guide-bone-390.png` | The same Bone page at 390 × 844, showing the light ground holds on a phone |

All 60 audited text pairs on the page clear 4.5:1 for body and 3:1 for large
type in each of the six palettes, at both 1440 and 390, with no horizontal
overflow beyond the off-screen skip link and no console error.

