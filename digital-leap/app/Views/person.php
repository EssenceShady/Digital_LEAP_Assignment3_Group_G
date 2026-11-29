<?php
/** @var array $person */
/** @var array|null $student */
/** @var array|null $shared */
/** @var int $conversationId */
/** @var bool $isSelf */
$name = trim((string) $person['first_name'] . ' ' . (string) $person['last_name']);
$roleLabel = (string) $person['role_name'];
?>
<div class="page-head">
    <div>
        <a class="link-quiet small" href="<?= e(url($isSelf ? 'profile' : 'messages')) ?>">&larr; <?= $isSelf ? 'My account' : 'Messages' ?></a>
        <p class="eyebrow">Directory profile</p>
        <h1><?= e($name) ?></h1>
        <p>Read-only details for colleagues on the same placement, conversation or log book. Contact details stay private.</p>
    </div>
    <div class="page-actions">
        <?php if ($conversationId > 0): ?>
            <a class="btn" href="<?= e(url('messages/thread', ['id' => $conversationId])) ?>">Open chat</a>
        <?php elseif (!$isSelf): ?>
            <a class="btn btn-outline" href="<?= e(url('messages')) ?>">Go to messages</a>
        <?php endif; ?>
        <?php if ($isSelf): ?>
            <a class="btn btn-outline" href="<?= e(url('profile')) ?>">Edit account</a>
        <?php endif; ?>
    </div>
</div>

<section class="card person-hero">
    <div class="person-photo">
        <?= avatar_html($person, 'person-avatar') ?>
    </div>
    <div class="person-copy">
        <p class="eyebrow"><?= e($roleLabel) ?></p>
        <h2><?= e($name) ?></h2>
        <div class="profile-chips">
            <span class="badge badge-muted"><?= e($roleLabel) ?></span>
            <?php if ($person['org_name'] !== null): ?>
                <span class="badge badge-ok"><?= e($person['org_name']) ?></span>
            <?php endif; ?>
            <?php if ($student !== null): ?>
                <span class="badge badge-info"><?= e($student['programme']) ?></span>
                <span class="badge badge-muted"><?= e(year_label($student['level']) . ' · ' . $student['semester']) ?></span>
            <?php endif; ?>
        </div>
        <p class="person-note">
            <?php if ($isSelf): ?>
                This is how colleagues see you. Contact details stay private.
            <?php elseif ($shared !== null): ?>
                Works with you on the <?= e($shared['org_name']) ?> placement running <?= e(fmt_date($shared['start_date'], 'M Y')) ?> to <?= e(fmt_date($shared['end_date'], 'M Y')) ?>.
            <?php else: ?>
                You can see this profile because you share a conversation or log book entry. If you need to reach them, use Messages.
            <?php endif; ?>
        </p>
    </div>
</section>

<div class="person-grid">
    <section class="card">
        <div class="card-head"><div><h2>At a glance</h2><p>What colleagues see about this member.</p></div></div>
        <div class="stat-list account-stat-list">
            <div class="row"><span>Role</span><strong><?= e($roleLabel) ?></strong></div>
            <?php if ($person['org_name'] !== null): ?>
                <div class="row"><span>Organisation</span><strong><?= e($person['org_name']) ?><?= $person['sector'] !== null ? '<span class="small muted"> · ' . e((string) $person['sector']) . '</span>' : '' ?></strong></div>
            <?php endif; ?>
            <?php if ($student !== null): ?>
                <div class="row"><span>Programme</span><strong><?= e($student['programme']) ?></strong></div>
                <div class="row"><span>Study year</span><strong><?= e(year_label($student['level']) . ' · ' . $student['semester']) ?></strong></div>
            <?php endif; ?>
            <div class="row"><span>Member since</span><strong><?= e(fmt_date($person['created_at'], 'F Y')) ?></strong></div>
        </div>
    </section>

    <aside class="card">
        <?php if ($shared !== null): ?>
            <div class="card-head"><div><h2><?= $isSelf ? 'Your placement' : 'Shared placement' ?></h2><p><?= $isSelf ? 'The placement recorded on your account.' : 'The record that connects you.' ?></p></div></div>
            <div class="stat-list account-stat-list">
                <div class="row"><span>Organisation</span><strong><?= e($shared['org_name']) ?></strong></div>
                <div class="row"><span>Period</span><strong><?= e(fmt_date($shared['start_date'])) ?> – <?= e(fmt_date($shared['end_date'])) ?></strong></div>
                <div class="row"><span>Type</span><strong><?= e(internship_type_label($shared['internship_type'])) ?></strong></div>
                <div class="row"><span>Status</span><strong><?= status_badge($shared['status']) ?></strong></div>
            </div>
        <?php else: ?>
            <div class="card-head"><div><h2>Privacy</h2><p>Why this page exists.</p></div></div>
            <p class="small muted">Digital LEAP shows only the details a colleague needs to place a name. Email and phone numbers are never shown here — use Messages, which stays inside the placement record.</p>
        <?php endif; ?>
    </aside>
</div>