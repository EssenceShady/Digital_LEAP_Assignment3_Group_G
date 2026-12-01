<?php
/** @var array $student */
/** @var array|null $placement */
/** @var array $timeline */
/** @var array $docs */
/** @var array|null $report */
/** @var array|null $attendance */
?>
<div class="page-head">
    <div>
        <h1>My placement</h1>
        <p>The placement record, its audit trail and every document issued to you. Form A2 (industrial training agreement), Form A3 (placement agreement) and Form B (industrial training notification) are signed on paper; this page records the placement they establish.</p>
    </div>
    <div class="page-actions">
        <?php if ($placement !== null): ?>
            <a class="btn" href="<?= e(url('student/letter', ['id' => (int) $placement['placement_id']])) ?>">Download placement letter</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="<?= e(url('student/logbook')) ?>">Open logbook</a>
    </div>
</div>

<?php $tracker = internship_progress((int) $student['student_id']); require APP_PATH . '/Views/shared/tracker.php'; ?>

<?php if ($placement === null): ?>
    <div class="card">
        <div class="empty">
            <strong>No placement allocated yet</strong>
            Once your ranked preferences are reviewed, the coordinator allocates an organisation, mentor and supervisor here.
            <div class="form-actions"><a class="btn" href="<?= e(url('student/apply')) ?>">Open my application</a></div>
        </div>
    </div>
<?php else: ?>
    <div class="grid grid-3">
        <section class="card">
            <div class="card-head"><div><h2>Host organisation</h2><p><?= status_badge($placement['status']) ?></p></div></div>
            <div class="stat-list">
                <div class="row"><span>Name</span><strong><?= e($placement['org_name']) ?></strong></div>
                <div class="row"><span>District</span><strong><?= e($placement['district']) ?></strong></div>
                <div class="row"><span>Address</span><strong><?= e($placement['address']) ?></strong></div>
                <div class="row"><span>Contact</span><strong><?= e($placement['contact_person']) ?></strong></div>
            </div>
        </section>
        <section class="card">
            <div class="card-head"><div><h2>Period</h2><p><?= e($placement['academic_year']) ?></p></div></div>
            <div class="stat-list">
                <div class="row"><span>Start</span><strong><?= e(fmt_date($placement['start_date'])) ?></strong></div>
                <div class="row"><span>End</span><strong><?= e(fmt_date($placement['end_date'])) ?></strong></div>
                <div class="row"><span>Duration</span><strong><?= (int) $placement['total_weeks'] ?> weeks</strong></div>
                <div class="row"><span>Type</span><strong><?= e(internship_type_label($placement['internship_type'] ?? 'external')) ?></strong></div>
                <div class="row"><span>Approved</span><strong><?= e(fmt_dt($placement['approved_at'])) ?></strong></div>
            </div>
        </section>
        <section class="card">
            <div class="card-head"><div><h2>Supervision</h2><p>Who to contact.</p></div></div>
            <div class="stat-list">
                <div class="row"><span>Academic mentor</span><strong><?= e(trim($placement['mentor_first'] . ' ' . $placement['mentor_last'])) ?></strong></div>
                <div class="row"><span>Mentor email</span><strong><?= e($placement['mentor_email']) ?></strong></div>
                <div class="row"><span>Host supervisor</span><strong><?= e(trim(($placement['sup_first'] ?? '') . ' ' . ($placement['sup_last'] ?? ''))) ?: 'Not assigned' ?></strong></div>
                <div class="row"><span>Supervisor email</span><strong><?= e($placement['sup_email'] ?? '—') ?></strong></div>
            </div>
        </section>
    </div>

    <section class="card track" id="attendance"
        <?php if (($attendance['org'] ?? null) !== null): ?>
        data-track-map
        data-site-lat="<?= e((string) $attendance['org']['lat']) ?>"
        data-site-lng="<?= e((string) $attendance['org']['lng']) ?>"
        data-ring-m="500"
        data-events="<?php
            $mapEvents = [];
            foreach (($attendance['recent'] ?? []) as $event) {
                if ($event['lat'] !== null && $event['lng'] !== null) {
                    $mapEvents[] = [
                        'lat' => (float) $event['lat'],
                        'lng' => (float) $event['lng'],
                        'type' => $event['type'],
                        'time' => $event['time'],
                    ];
                }
            }
            echo e(json_encode($mapEvents, JSON_UNESCAPED_UNICODE));
        ?>"
        <?php endif; ?>>
        <?php
        $today = $attendance['today'] ?? null;
        $day = $attendance['day'] ?? ['open' => false, 'in_at' => null, 'open_at' => null, 'out_at' => null, 'last_in_at' => null, 'worked_s' => 0, 'sessions' => 0, 'last_at' => null];
        $org = $attendance['org'] ?? null;
        $canCheck = (bool) ($attendance['active'] ?? false);
        $openIn = $today !== null && $today['type'] === 'check_in';
        $sessions = (int) $day['sessions'];

        $workedS = (int) $day['worked_s'];
        $workedH = intdiv($workedS, 3600);
        $workedM = intdiv($workedS % 3600, 60);
        $workedLabel = $sessions === 0
            ? '—'
            : ($workedH > 0 ? $workedH . ' h ' . str_pad((string) $workedM, 2, '0', STR_PAD_LEFT) . ' m' : $workedM . ' min');

        // The current session's own times, not the day's first one: an open
        // check-in made this afternoon must not report the morning's arrival.
        $sessionIn = $openIn ? ($day['open_at'] ?? $day['in_at']) : ($day['last_in_at'] ?? $day['in_at']);
        $sessionOut = $openIn ? null : $day['out_at'];

        $stateClass = !$canCheck ? 'is-closed' : ($openIn ? 'is-on' : ($sessions > 0 ? 'is-out' : 'is-idle'));
        $stateLabel = !$canCheck
            ? 'Placement not active'
            : ($openIn
                ? 'On site since ' . $sessionIn
                : ($sessions > 0 ? 'Checked out at ' . $sessionOut : 'Not checked in yet'));

        $lastDistance = $today['distance_m'] ?? null;
        foreach (($attendance['recent'] ?? []) as $event) {
            if ($lastDistance === null && $event['distance_m'] !== null) {
                $lastDistance = (int) $event['distance_m'];
            }
        }
        $distanceText = $lastDistance === null
            ? 'No location recorded yet. Press check in at the site to place your first point.'
            : 'Last check was ' . fmt_distance($lastDistance) . ' from the site pin — '
                . ($lastDistance <= 500 ? 'inside the 500 m ring.' : 'outside the 500 m ring.');
        ?>
        <div class="track-head">
            <div>
                <h2>Site attendance</h2>
                <p>Check in when you arrive and out when you leave. Your location is read once, at that moment, and saved with the time.</p>
            </div>
            <span class="track-state <?= $stateClass ?>"><i aria-hidden="true"></i><?= e($stateLabel) ?></span>
        </div>

        <div class="track-grid">
            <div class="track-panel">
                <div class="track-clock">
                    <span class="track-clock-value" data-track-clock data-seconds="<?= $workedS ?>" data-open="<?= $openIn ? '1' : '0' ?>"><?= e($workedLabel) ?></span>
                    <span class="track-clock-label">on site today<?= $sessions > 0 ? ' · ' . $sessions . ' check-in' . ($sessions === 1 ? '' : 's') : '' ?></span>
                </div>

                <ol class="track-steps">
                    <li class="<?= $sessions > 0 ? 'is-done' : ($canCheck ? 'is-next' : '') ?>">
                        <i aria-hidden="true"></i>
                        <span>Check in</span>
                        <em><?= $sessionIn !== null ? e($sessionIn) : 'waiting' ?></em>
                    </li>
                    <li class="<?= $openIn ? 'is-current' : ($sessions > 0 ? 'is-done' : '') ?>">
                        <i aria-hidden="true"></i>
                        <span>On site</span>
                        <em><?= $openIn ? 'now' : ($sessions > 0 ? 'done' : '—') ?></em>
                    </li>
                    <li class="<?= $sessionOut !== null ? 'is-done' : '' ?>">
                        <i aria-hidden="true"></i>
                        <span>Check out</span>
                        <em><?= $sessionOut !== null ? e($sessionOut) : '—' ?></em>
                    </li>
                </ol>

                <p class="track-readout" data-track-readout role="status" aria-live="polite"><?= e($distanceText) ?></p>
                <p class="small muted" data-attendance-status role="status" aria-live="polite">Your browser asks for location permission the first time you check in.</p>

                <?php if ($canCheck): ?>
                    <div class="track-actions">
                        <form method="post" action="<?= e(url('student/attendance/check')) ?>" data-attendance-form data-type="check_in">
                            <?= csrf_field() ?>
                            <input type="hidden" name="type" value="check_in">
                            <input type="hidden" name="lat" value="">
                            <input type="hidden" name="lng" value="">
                            <input type="hidden" name="accuracy" value="">
                            <button class="btn<?= $openIn ? ' btn-quiet' : '' ?>" type="submit"<?= $openIn ? ' disabled' : '' ?>>Check in</button>
                        </form>
                        <form method="post" action="<?= e(url('student/attendance/check')) ?>" data-attendance-form data-type="check_out">
                            <?= csrf_field() ?>
                            <input type="hidden" name="type" value="check_out">
                            <input type="hidden" name="lat" value="">
                            <input type="hidden" name="lng" value="">
                            <input type="hidden" name="accuracy" value="">
                            <button class="btn<?= $openIn ? '' : ' btn-quiet' ?>" type="submit"<?= $openIn ? '' : ' disabled' ?>>Check out</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($org !== null): ?>
                <?php
                // Static fallback: the same local projection the script uses, so
                // the ring and saved points render before (or without) JavaScript.
                $mapPpm = 0.28;
                $mapCx = 360.0;
                $mapCy = 230.0;
                $mPerLng = 111320 * cos(deg2rad($org['lat']));
                $project = static function (float $lat, float $lng) use ($org, $mPerLng, $mapPpm, $mapCx, $mapCy): array {
                    return [
                        $mapCx + ($lng - $org['lng']) * $mPerLng * $mapPpm,
                        $mapCy - ($lat - $org['lat']) * 111320 * $mapPpm,
                    ];
                };
                ?>
                <figure class="track-map">
                    <div class="track-map-frame">
                        <svg class="track-svg" data-track-svg viewBox="0 0 720 460" role="img" aria-label="Site map drawn from saved coordinates: the site pin, a 500 metre ring and your recorded check-in points.">
                            <g data-track-paint>
                                <circle class="track-ring" cx="<?= e((string) $mapCx) ?>" cy="<?= e((string) $mapCy) ?>" r="<?= e((string) (500 * $mapPpm)) ?>"></circle>
                                <text class="track-ring-label" x="<?= e((string) $mapCx) ?>" y="<?= e((string) ($mapCy - 500 * $mapPpm - 10)) ?>" text-anchor="middle">500 m site ring</text>
                                <?php foreach ($mapEvents as $point): ?>
                                    <?php
                                    [$px, $py] = $project($point['lat'], $point['lng']);
                                    if ($px < 24 || $px > 696 || $py < 24 || $py > 436) {
                                        continue;
                                    }
                                    ?>
                                    <circle class="track-dot <?= $point['type'] === 'check_in' ? 'is-in' : 'is-out' ?>" cx="<?= e((string) round($px, 1)) ?>" cy="<?= e((string) round($py, 1)) ?>" r="6"><title><?= $point['type'] === 'check_in' ? 'Check in' : 'Check out' ?> at <?= e($point['time']) ?></title></circle>
                                <?php endforeach; ?>
                                <g class="track-pin" transform="translate(<?= e((string) $mapCx) ?> <?= e((string) $mapCy) ?>)">
                                    <circle class="track-pin-halo" r="18"></circle>
                                    <circle class="track-pin-body" r="8"></circle>
                                    <circle class="track-pin-core" r="3"></circle>
                                    <text y="-24" text-anchor="middle">Site pin</text>
                                </g>
                                <g class="track-compass" transform="translate(686 40)">
                                    <path d="M0 -14 L6 8 L0 3 L-6 8 Z"></path>
                                    <text y="24" text-anchor="middle">N</text>
                                </g>
                                <g class="track-scale" transform="translate(28 <?= 460 - 30 ?>)">
                                    <line x1="0" y1="0" x2="<?= e((string) (250 * $mapPpm)) ?>" y2="0"></line>
                                    <text x="0" y="18">250 m</text>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="track-map-bar">
                        <span class="track-legend">
                            <i class="track-key is-site" aria-hidden="true"></i>Site
                            <i class="track-key is-in" aria-hidden="true"></i>In
                            <i class="track-key is-out" aria-hidden="true"></i>Out
                            <i class="track-key is-you" aria-hidden="true"></i>You
                        </span>
                        <button class="btn btn-sm btn-quiet" type="button" data-track-locate>Show my location</button>
                    </div>
                    <figcaption>Drawn on this device from saved coordinates. No map service, no tiles, works offline.</figcaption>
                </figure>
            <?php else: ?>
                <div class="track-map track-map-empty">
                    <div>
                        <strong>No site pin yet</strong>
                        <p>The coordinator sets the organisation's pin under Organisations. Until then, check-ins are saved with their distance left blank.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (($attendance['recent'] ?? []) !== []): ?>
            <ul class="timeline track-log">
                <?php foreach ($attendance['recent'] as $event): ?>
                    <?php
                    $eventTs = strtotime($event['at']);
                    $dayLabel = $eventTs !== false && date('Y-m-d', $eventTs) === date('Y-m-d')
                        ? 'Today'
                        : fmt_date($event['at']);
                    ?>
                    <li>
                        <div>
                            <strong><?= $event['type'] === 'check_in' ? 'Check in' : 'Check out' ?></strong>
                            <span class="small muted"><?= e($dayLabel) ?> at <?= e($event['time']) ?></span>
                        </div>
                        <div class="when">
                            <?php if ($event['distance_m'] !== null): ?><?= e(fmt_distance($event['distance_m'])) ?> from pin<?php else: ?>No distance<?php endif; ?>
                            · <?= $event['source'] === 'device' ? 'device location' : 'attested' ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <div class="grid grid-2">
        <section class="card">
            <div class="card-head"><div><h2>Status timeline</h2><p>Rebuilt from the append-only audit log.</p></div></div>
            <?php if ($timeline === []): ?>
                <div class="empty"><strong>No events recorded</strong>Placement events appear here as the coordinator acts.</div>
            <?php else: ?>
                <ul class="timeline">
                    <?php foreach ($timeline as $event): ?>
                        <li>
                            <div><strong><?= e(humanise_action((string) $event['action'])) ?></strong></div>
                            <div class="when"><?= e(fmt_dt($event['created_at'])) ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card-head"><div><h2>Documents</h2><p>Placement letter and uploaded files.</p></div></div>
            <?php if ($docs === []): ?>
                <div class="empty"><strong>No documents yet</strong>The placement letter is generated from this record and is always available above.</div>
            <?php else: ?>
                <ul class="doc-list">
                    <?php foreach ($docs as $doc): ?>
                        <li class="doc-row">
                            <div class="doc-main">
                                <a class="doc-name" href="<?= e(url('download', ['id' => (int) $doc['doc_id']])) ?>"><?= e($doc['original_name']) ?></a>
                                <p class="doc-meta">
                                    <span><?= e(ucwords(str_replace('_', ' ', (string) $doc['doc_type']))) ?></span>
                                    <span>Uploaded <?= e(fmt_date($doc['uploaded_at'])) ?></span>
                                    <span><?= review_label($doc['reviewed_at'] ?? null, $doc['reviewer_first'] ?? null, $doc['reviewer_last'] ?? null) ?></span>
                                </p>
                            </div>
                            <a class="btn btn-sm btn-quiet doc-action" href="<?= e(url('download', ['id' => (int) $doc['doc_id']])) ?>">Download</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
<?php endif; ?>
