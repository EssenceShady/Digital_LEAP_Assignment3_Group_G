<?php
/** @var int $activeUsers */
/** @var int $locked */
/** @var int $queued */
/** @var int $failed */
/** @var int $today */
/** @var array $recent */
?>
<section class="dash-hero" data-accent="admin">
    <div class="dash-hero-main">
        <p class="dash-hero-eyebrow"><span class="dash-hero-dot" aria-hidden="true"></span>System administration</p>
        <h1>Administration</h1>
        <p class="dash-hero-lead">Accounts, access control, system settings and the audit trail. Every privileged action is written down.</p>
        <div class="page-actions">
            <a class="btn" href="<?= e(url('admin/users/form')) ?>">Create account</a>
            <a class="btn btn-outline" href="<?= e(url('admin/audit')) ?>">Audit log</a>
        </div>
    </div>
    <div class="dash-hero-side" aria-hidden="true">
        <span class="dash-hero-orbit">
            <span class="dash-hero-seal">
                <picture>
                    <source type="image/webp" srcset="<?= e(asset('img/globe-flag-sphere.webp')) ?>">
                    <img src="<?= e(asset('img/globe-flag-sphere.png')) ?>" width="108" height="108" alt="" loading="lazy" decoding="async">
                </picture>
                <canvas class="dash-hero-seal-live" data-dash-globe width="216" height="216" aria-hidden="true"></canvas>
            </span>
        </span>
        <span class="dash-hero-badge"><strong><?= (int) $today ?></strong><small>events today</small></span>
    </div>
</section>

<div class="grid grid-4 dash-kpis" data-accent="admin">
    <a class="card kpi kpi-link" href="<?= e(url('admin/users')) ?>" data-tour="kpis">
        <span class="kpi-label">Active accounts</span>
        <span class="kpi-value"><?= $activeUsers ?></span>
        <span class="kpi-note">All six roles</span>
        <span class="kpi-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="card kpi kpi-link" href="<?= e(url('admin/users', ['status' => 'suspended'])) ?>">
        <span class="kpi-label">Locked accounts</span>
        <span class="kpi-value"><?= $locked ?></span>
        <span class="kpi-note">Cleared automatically after the lockout window</span>
        <span class="kpi-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="card kpi kpi-link" href="<?= e(url('admin/mail')) ?>">
        <span class="kpi-label">Mail queued</span>
        <span class="kpi-value"><?= $queued ?></span>
        <span class="kpi-note"><?= $failed ?> failed after three attempts</span>
        <span class="kpi-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="card kpi kpi-link" href="<?= e(url('admin/audit')) ?>">
        <span class="kpi-label">Audit events today</span>
        <span class="kpi-value"><?= $today ?></span>
        <span class="kpi-note">Every privileged action is recorded</span>
        <span class="kpi-arrow" aria-hidden="true">&rarr;</span>
    </a>
</div>

<section class="card">
    <div class="card-head">
        <div><h2>Recent activity</h2><p>The last eight recorded actions, newest first.</p></div>
        <a class="btn btn-quiet btn-sm" href="<?= e(url('admin/audit')) ?>">Open full log</a>
    </div>
    <?php if ($recent === []): ?>
        <div class="empty"><strong>No activity recorded yet</strong>Actions appear here as users work in the system.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table table--stack">
                <thead><tr><th>When</th><th>User</th><th>Action</th><th>Entity</th><th>IP</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $row): ?>
                    <tr>
                        <td data-label="When"><?= e(fmt_dt($row['created_at'])) ?></td>
                        <td data-label="User"><?= e(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))) ?: 'System' ?></td>
                        <td data-label="Action"><span class="mono small"><?= e($row['action']) ?></span></td>
                        <td data-label="Entity"><?= e($row['entity_type'] ?? '—') ?><?= $row['entity_id'] ? ' #' . (int) $row['entity_id'] : '' ?></td>
                        <td data-label="IP"><?= e($row['ip_address']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
