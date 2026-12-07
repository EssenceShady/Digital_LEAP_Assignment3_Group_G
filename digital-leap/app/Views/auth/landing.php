<?php
/** @var string $title */
use Leap\Core\Database;

$tableCount = (int) Database::val('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()');
$roleCount = (int) Database::val('SELECT COUNT(*) FROM roles');
$permissionCount = (int) Database::val('SELECT COUNT(*) FROM permissions');
$hostCount = (int) Database::val('SELECT COUNT(*) FROM organisation WHERE status = ?', ['active']);
?>
<header class="home-nav">
    <a class="home-brand" href="<?= e(url('')) ?>">
        <img class="brand-badge" src="<?= e(asset('img/leap-logo.png')) ?>" alt="LEAP — Limkokwing Entrepreneurship Acceleration Platform, Sierra Leone">
        <span>Digital LEAP<small>Internship management</small></span>
    </a>
    <nav class="home-links" aria-label="On this page">
        <a href="#workspace">Workspace</a>
        <a href="#workflow">Workflow</a>
        <a href="#founder">Founder</a>
        <a href="#diva">DIVA</a>
        <a href="#roles">Roles</a>
        <a href="#evidence">Board</a>
    </nav>
    <div class="home-actions">
        <a class="btn btn-ghost-light" href="<?= e(url('login')) ?>">Sign in</a>
        <a class="btn btn-lime" href="<?= e(url('register')) ?>">Create account</a>
    </div>
</header>

<section class="home-hero">
    <div class="home-hero-copy">
        <p class="home-kicker"><span class="home-kicker-dot" aria-hidden="true"></span>Limkokwing University · Sierra Leone</p>
        <h1>Every internship, <em>from first application</em> to published result.</h1>
        <p class="home-lead">One workspace for the whole internship: students apply and rank hosts and log every working day from a phone, supervisors review those entries and assess on site, and the office publishes a mark built from evidence. It installs to the home screen and keeps working without a connection, and DIVA, the assistant inside, reads your own record and names the next step.</p>
        <div class="home-cta">
            <a class="btn btn-lime" href="<?= e(url('login')) ?>">Explore the demo</a>
            <a class="btn btn-ghost-light" href="<?= e(url('register')) ?>">Register as a student</a>
        </div>
        <dl class="home-proof">
            <div><dt>Roles</dt><dd><?= $roleCount ?></dd></div>
            <div><dt>Settings</dt><dd><?= $permissionCount ?> permissions</dd></div>
            <div><dt>Tables</dt><dd><?= $tableCount ?></dd></div>
            <div><dt>Hosts</dt><dd><?= $hostCount ?> active</dd></div>
        </dl>
    </div>

    <div class="home-hero-visual">
        <figure class="home-hero-lead">
            <picture>
                <source type="image/webp" srcset="<?= e(asset('img/hero-crowd-sm.webp')) ?> 414w, <?= e(asset('img/hero-crowd.webp')) ?> 828w, <?= e(asset('img/hero-crowd-2x.webp')) ?> 1656w" sizes="(max-width: 720px) 94vw, (max-width: 1180px) 68vw, 38vw">
                <img src="<?= e(asset('img/hero-crowd.jpg')) ?>" srcset="<?= e(asset('img/hero-crowd-sm.jpg')) ?> 414w, <?= e(asset('img/hero-crowd.jpg')) ?> 828w, <?= e(asset('img/hero-crowd-2x.jpg')) ?> 1656w" sizes="(max-width: 720px) 94vw, (max-width: 1180px) 68vw, 38vw" width="828" height="540"
                     alt="A packed crowd of Limkokwing students in dark clothing celebrating together on campus."
                     decoding="async" fetchpriority="high">
            </picture>
            <figcaption>Limkokwing students · campus event</figcaption>
        </figure>
        <figure class="home-hero-side">
            <picture>
                <source type="image/webp" srcset="<?= e(asset('img/campus-wall-sm.webp')) ?> 269w, <?= e(asset('img/campus-wall.webp')) ?> 537w, <?= e(asset('img/campus-wall-2x.webp')) ?> 1074w" sizes="(max-width: 720px) 44vw, (max-width: 1180px) 27vw, 16vw">
                <img src="<?= e(asset('img/campus-wall.png')) ?>" srcset="<?= e(asset('img/campus-wall-2x.jpg')) ?> 1074w" sizes="(max-width: 720px) 44vw, (max-width: 1180px) 27vw, 16vw" width="537" height="561"
                     alt="The Limkokwing University of Creative Technology building in Sierra Leone."
                     decoding="async">
            </picture>
            <figcaption>Campus, Freetown</figcaption>
        </figure>
        <span class="home-hero-seal" aria-hidden="true">
            <picture>
                <source type="image/webp" srcset="<?= e(asset('img/globe-flag-sphere.webp')) ?>">
                <img src="<?= e(asset('img/globe-flag-sphere.png')) ?>" width="340" height="340" alt="" decoding="async">
            </picture>
            <canvas class="home-hero-seal-live" data-hero-globe width="300" height="300"></canvas>
        </span>
        <span class="home-hero-stamp">Est. 2001 · Freetown</span>
    </div>
</section>

<section class="home-trust" aria-label="System qualities">
    <span>Installs to the phone · runs offline</span>
    <span>Every action audited</span>
    <span><?= $roleCount ?> roles, <?= $permissionCount ?> permissions</span>
    <span>Prepared statements · utf8mb4</span>
</section>

<section class="home-workspace" id="workspace" data-reveal>
    <div class="home-workspace-copy">
        <p class="home-kicker">Inside the workspace</p>
        <h2>The dashboard is the record, not a report about it.</h2>
        <p>Coordinator view shown. Every count opens the placement, application or logbook behind it, and DIVA names the next action on the page you are already looking at.</p>
        <ul class="home-notes">
            <li>
                <span class="home-note-no">01</span>
                <span><strong>Allocation with the MoU in view</strong> Preferences arrive with host capacity and agreement status, so the office places against evidence.</span>
            </li>
            <li>
                <span class="home-note-no">02</span>
                <span><strong>One queue, one decision</strong> A week to review, a comment box, and approve or return without leaving the page.</span>
            </li>
            <li>
                <span class="home-note-no">03</span>
                <span><strong>The audit trail underneath</strong> Every submit, return and publication is recorded with a name and a time.</span>
            </li>
        </ul>
    </div>
    <div class="home-preview-panel" aria-hidden="true">
        <div class="preview">
            <div class="preview-bar">
                <span class="preview-dots"><i></i><i></i><i></i></span>
                <span class="preview-url">digital-leap / coordinator / dashboard</span>
            </div>
            <div class="preview-body">
                <div class="preview-side">
                    <span class="preview-logo"></span>
                    <span class="is-active">Dashboard</span>
                    <span>Applications</span>
                    <span>Placements</span>
                    <span>Grades</span>
                    <span>Audit</span>
                </div>
                <div class="preview-main">
                    <div class="preview-head">
                        <div><strong>Coordinator dashboard</strong><small>2026/2027 · 30 November 2026</small></div>
                        <span class="preview-chip">Demo</span>
                    </div>
                    <div class="preview-kpis">
                        <div><strong>2</strong><span>applications</span></div>
                        <div><strong>3</strong><span>unassigned</span></div>
                        <div><strong>2</strong><span>overdue</span></div>
                    </div>
                    <div class="preview-row">
                        <span class="preview-avatar">MK</span>
                        <span class="preview-row-copy"><strong>Week 6 logbook</strong><small>Mohamed Alie · Bright Future Mining</small></span>
                        <span class="preview-badge">Review</span>
                    </div>
                    <div class="preview-row">
                        <span class="preview-avatar preview-avatar-alt">JT</span>
                        <span class="preview-row-copy"><strong>Application to review</strong><small>Maria Kamara · health information</small></span>
                        <span class="preview-badge preview-badge-warn">Allocate</span>
                    </div>
                    <div class="preview-diva">
                        <span class="preview-diva-mark">D</span>
                        <p><strong>Two logbooks are waiting.</strong> Open the supervisor queue to review week 6 before Friday.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-section" id="workflow">
    <div class="home-section-head" data-reveal>
        <p class="home-kicker">The workflow</p>
        <h2>One record from application to transcript.</h2>
        <p>The same placement record follows the student through every stage, so nobody retypes a name, a date or a mark.</p>
    </div>

    <figure class="home-band" data-reveal>
        <picture>
            <source type="image/webp" srcset="<?= e(asset('img/internship-table-sm.webp')) ?> 340w, <?= e(asset('img/internship-table.webp')) ?> 679w, <?= e(asset('img/internship-table-2x.webp')) ?> 1358w" sizes="(max-width: 1240px) 94vw, 1200px">
            <img src="<?= e(asset('img/internship-table.jpg')) ?>" srcset="<?= e(asset('img/internship-table-sm.jpg')) ?> 340w, <?= e(asset('img/internship-table.jpg')) ?> 679w, <?= e(asset('img/internship-table-2x.jpg')) ?> 1358w" sizes="(max-width: 1240px) 94vw, 1200px" width="679" height="452"
                 alt="Limkokwing students reviewing certificates and placement documents together at a table."
                 loading="lazy" decoding="async">
        </picture>
        <figcaption><span>In practice</span>Students and supervisors review the same evidence, on one record.</figcaption>
    </figure>

    <ol class="home-steps">
        <li data-reveal>
            <span class="home-step-no">01</span>
            <strong>Apply on one page</strong>
            <p>Upload the CV, choose up to five host organisations, explain the fit and submit the ranked list.</p>
        </li>
        <li data-reveal>
            <span class="home-step-no">02</span>
            <strong>The office allocates</strong>
            <p>The coordinator sees every preference with its MoU status and capacity, then places the student. The ranking is advice.</p>
        </li>
        <li data-reveal>
            <span class="home-step-no">03</span>
            <strong>Daily logbook</strong>
            <p>The student logs each working day on a phone and checks in on site; the supervisor sees entries as they arrive and returns the week with one approve-or-return decision.</p>
        </li>
        <li data-reveal>
            <span class="home-step-no">04</span>
            <strong>Assessment on evidence</strong>
            <p>The logbook, Form D and the self-evaluation make up Practical Internship; the report adds 75 marks and the career fair 25, for a 200-mark total.</p>
        </li>
        <li data-reveal>
            <span class="home-step-no">05</span>
            <strong>Publish and follow up</strong>
            <p>The grade is computed, moderated, released, and the career fair and visit record stay attached to the placement.</p>
        </li>
    </ol>
</section>

<section class="home-founder" id="founder" data-reveal>
    <div class="home-founder-media" data-founder-slides data-founder-interval="7000" aria-hidden="true">
        <img class="founder-slide founder-slide-1 is-active" src="<?= e(asset('img/founder-1.jpg')) ?>" width="500" height="250" alt="" decoding="async" fetchpriority="low">
        <img class="founder-slide founder-slide-2" src="<?= e(asset('img/founder-3.jpg')) ?>" width="701" height="438" alt="" decoding="async" loading="lazy">
        <img class="founder-slide founder-slide-3" src="<?= e(asset('img/founder-4.jpg')) ?>" width="547" height="365" alt="" decoding="async" loading="lazy">
        <img class="founder-slide founder-slide-4" src="<?= e(asset('img/founder-2.jpg')) ?>" width="900" height="631" alt="" decoding="async" loading="lazy">
    </div>
    <div class="home-founder-head">
        <p class="home-kicker">The founder behind the university</p>
        <h2>Tan Sri Limkokwing</h2>
        <p class="home-founder-role">Founder and President · Limkokwing University of Creative Technology<span>“The World’s Most Global University”</span></p>
    </div>
    <blockquote class="home-founder-quote">
        <p>“The future will always be defined by people who have the tenacity to succeed no matter what the odds may be and reach beyond the ordinary. They achieve extraordinary success, and in doing so they transform countries.”</p>
        <span class="home-founder-quote-mark" aria-hidden="true">&#8221;</span>
        <footer>Tan Sri Dato’ Sri Paduka Dr Limkokwing</footer>
    </blockquote>
    <div class="home-founder-facts">
        <article>
            <span class="home-founder-fact-no">01</span>
            <h3>Father of Innovation in Creative Education</h3>
            <p>An artist, designer, author, entrepreneur, educationist and philanthropist, officially recognised by the Malaysian government for changing how a country teaches.</p>
        </article>
        <article>
            <span class="home-founder-fact-no">02</span>
            <h3>50 years of nation building</h3>
            <p>He shared the vision of former Prime Minister Tun Mahathir bin Mohamed, who in the 1990s set out to re-invent and brand a country as a nation of quality people producing quality products.</p>
        </article>
        <article>
            <span class="home-founder-fact-no">03</span>
            <h3>One university, many countries</h3>
            <p>Its map marks Limkokwing campuses beside the countries its students come from. Sierra Leone is one of them, and this workspace keeps its internship record.</p>
        </article>
    </div>
    <p class="home-founder-link"><a class="home-text-link" href="<?= e(url('login')) ?>">Open the demo <span aria-hidden="true">›</span></a></p>
</section>

<section class="home-diva" id="diva" data-reveal>
    <div class="home-diva-copy">
        <p class="home-kicker">DIVA · the assistant inside LEAP</p>
        <h2>One assistant, the whole placement record.</h2>
        <p>The student, the supervisor and the office already work from the same record; DIVA is how that record answers back. It reads the live placement, the logbook and the guidebook together, then returns the next action with the page it came from — so routine questions stop at the screen instead of the office, and everyone follows the same rules.</p>
        <ul class="home-ticks">
            <li>One source of truth, read aloud: the placement, the logbook, the report and the guidebook in a single answer.</li>
            <li>Permission-scoped by design: a student's DIVA never sees office-only data.</li>
            <li>On campus and offline: no cloud service, no API key, no placement data leaving the university.</li>
        </ul>
        <a class="btn btn-ghost-light" href="<?= e(url('login')) ?>">Talk to DIVA in the demo</a>
    </div>
    <div class="home-chat" aria-hidden="true">
        <div class="home-chat-head">
            <span class="home-chat-mark">D</span>
            <span><strong>DIVA</strong><small>guidebook + live placement</small></span>
        </div>
        <div class="chat-bubble chat-user">What do I do after week 12?</div>
        <div class="chat-bubble chat-diva">
            Your logbook is approved for weeks 1–12 at Bright Future Mining. Next is the internship report, then Form D from your supervisor.
            <span class="chat-cite">Guidebook p.14 · Form D p.20</span>
        </div>
        <div class="chat-bubble chat-user">What is still missing for my mark?</div>
        <div class="chat-bubble chat-diva">
            Three of four evidence items are in. The supervisor evaluation has not been submitted yet.
            <span class="chat-cite">Live placement record</span>
        </div>
        <div class="chat-input">Ask DIVA anything about your internship…</div>
    </div>
</section>

<section class="home-section" id="roles">
    <div class="home-section-head" data-reveal>
        <p class="home-kicker">Six points of view</p>
        <h2>Each role sees only its own work.</h2>
        <p>Every screen is filtered by role and permission, so the student, the host and the office never step on each other.</p>
    </div>
    <div class="home-role-grid">
        <article class="home-role" data-reveal>
            <span class="home-role-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="m8.5 14.5 2 2 4-4"/></svg></span>
            <h3>Student</h3>
            <p>Apply, rank hosts, log each working day from a phone with a site check-in, download the signed log book, and read results only when they are released.</p>
        </article>
        <article class="home-role" data-reveal>
            <span class="home-role-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8"/><path d="M8 12h5"/><path d="m8 16 2 2 4-4"/></svg></span>
            <h3>Host supervisor</h3>
            <p>Daily entries arrive as they are written; one queue per week to review, a single comment box, and Form D evaluation with the weighted total calculated for you.</p>
        </article>
        <article class="home-role" data-reveal>
            <span class="home-role-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/><circle cx="17" cy="9" r="2.5"/><path d="M15.5 14.5A4.5 4.5 0 0 1 21 19"/></svg></span>
            <h3>Academic mentor</h3>
            <p>Follow each assigned student, check in on site, read the returned weeks, and mark the internship report.</p>
        </article>
        <article class="home-role" data-reveal>
            <span class="home-role-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 6a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M8 12h8"/><path d="M8 16h5"/></svg></span>
            <h3>Internship office</h3>
            <p>Allocate placements, approve or hold them, chase unassigned supervisors, moderate grades with a recorded reason.</p>
        </article>
        <article class="home-role" data-reveal>
            <span class="home-role-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg></span>
            <h3>Management</h3>
            <p>Cohort indicators, organisation spread, completion and publication rates, exported without touching the database.</p>
        </article>
        <article class="home-role" data-reveal>
            <span class="home-role-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 5 6v5c0 4.4 3 8.4 7 10 4-1.6 7-5.6 7-10V6Z"/><path d="m9 12 2 2 4-4"/></svg></span>
            <h3>Administrator</h3>
            <p>Accounts, roles and permissions, settings, feedback and the append-only audit trail behind every decision.</p>
        </article>
    </div>
</section>

<section class="home-evidence" id="evidence" data-reveal>
    <figure class="home-evidence-photo">
        <picture>
            <source type="image/webp" srcset="<?= e(asset('img/board-members-sm.webp')) ?> 540w, <?= e(asset('img/board-members.webp')) ?> 1080w, <?= e(asset('img/board-members-2x.webp')) ?> 1600w" sizes="(max-width: 900px) 90vw, (max-width: 1180px) 94vw, 36vw">
            <img src="<?= e(asset('img/board-members.jpg')) ?>" srcset="<?= e(asset('img/board-members-sm.jpg')) ?> 540w, <?= e(asset('img/board-members.jpg')) ?> 1080w, <?= e(asset('img/board-members-2x.jpg')) ?> 1600w" sizes="(max-width: 900px) 90vw, (max-width: 1180px) 94vw, 36vw" width="1080" height="565"
                 alt="Limkokwing board members standing in front of a wall of national flags and United Nations panels."
                 loading="lazy" decoding="async">
        </picture>
        <figcaption><span>Board of directors</span>Programmes reviewed against national and international benchmarks.</figcaption>
    </figure>
    <div class="home-evidence-body">
        <p class="home-kicker">Board of directors</p>
        <h2>One record the board can read.</h2>
        <p>The university's board reviews its programmes against national and international benchmarks. Digital LEAP gives that review the same source every role works from: placements, approved logbook weeks, mentor visits and published marks, with the named user and the time behind every change.</p>
        <dl class="home-facts">
            <div><dt>Board oversight</dt><dd>Programmes, standards and benchmarks</dd></div>
            <div><dt>Reviewed against</dt><dd>National and international benchmarks</dd></div>
            <div><dt>Standing items</dt><dd>Placement, completion and marks</dd></div>
            <div><dt>Read by</dt><dd>Management and quality assurance</dd></div>
            <div><dt>Evidence</dt><dd>Exports, never a database login</dd></div>
            <div><dt>Accountability</dt><dd>Named user, recorded time</dd></div>
        </dl>
    </div>
</section>

<section class="home-cta-band" data-reveal>
    <div class="home-cta-copy">
        <p class="home-kicker">Try the demonstration</p>
        <h2>Pick a role.<br>See the real workflow.</h2>
        <p>Six demo accounts open the same sample cohort — students, placements, logbooks, visits and marks — from a different point of view.</p>
        <div class="home-role-chips">
            <span>Student</span><span>Supervisor</span><span>Mentor</span><span>Coordinator</span><span>Management</span><span>Administrator</span>
        </div>
        <div class="home-cta">
            <a class="btn btn-dark" href="<?= e(url('login')) ?>">Open the demo sign-in</a>
            <a class="btn btn-outline-dark" href="<?= e(url('register')) ?>">Create a student account</a>
        </div>
        <p class="home-fineprint">Seeded sample data, reset-ready. Credentials are listed on the sign-in screen and no external service is required. <a href="<?= e(url('install')) ?>">Install it on your phone &rarr;</a></p>
    </div>
    <figure class="home-cta-poster">
        <picture>
            <source type="image/webp" srcset="<?= e(asset('img/demo-poster-sm.webp')) ?> 248w, <?= e(asset('img/demo-poster.webp')) ?> 495w, <?= e(asset('img/demo-poster-2x.webp')) ?> 990w" sizes="(max-width: 720px) 64vw, (max-width: 1180px) 30vw, 23vw">
            <img src="<?= e(asset('img/demo-poster.jpg')) ?>" srcset="<?= e(asset('img/demo-poster-sm.jpg')) ?> 248w, <?= e(asset('img/demo-poster.jpg')) ?> 495w, <?= e(asset('img/demo-poster-2x.jpg')) ?> 990w" sizes="(max-width: 720px) 64vw, (max-width: 1180px) 30vw, 23vw" width="495" height="620"
                 alt="Limkokwing end-of-semester Demo Week poster in black and lime."
                 loading="lazy" decoding="async">
        </picture>
        <figcaption>End of Semester Demo Week</figcaption>
    </figure>
</section>