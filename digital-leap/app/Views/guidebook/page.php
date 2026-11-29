<?php
/** @var int $page */
/** @var int $pageCount */
/** @var int|null $prev */
/** @var int|null $next */
/** @var bool $pdfAvailable */
?>
<div class="page-head">
    <div>
        <h1>Guidebook page <?= (int) $page ?></h1>
        <p>Page <?= (int) $page ?> of <?= (int) $pageCount ?>, exactly as printed. Pinch to zoom in; the published PDF remains the authority.</p>
    </div>
    <div class="page-actions">
        <?php if ($pdfAvailable): ?>
            <a class="btn btn-outline btn-sm" href="<?= e(url('guidebook/pdf') . '#page=' . (int) $page) ?>" target="_blank" rel="noopener">Open PDF</a>
        <?php endif; ?>
        <a class="btn btn-sm btn-quiet" href="<?= e(url('guidebook')) ?>">All pages</a>
    </div>
</div>

<section class="card guidebook-reader">
    <img class="guidebook-sheet"
         src="<?= e(asset(sprintf('guidebook/pages/page-%02d.webp', (int) $page))) ?>"
         width="1240" height="1755"
         alt="Internship guidebook, page <?= (int) $page ?>"
         decoding="async">
</section>

<nav class="guidebook-pager" aria-label="Guidebook pages">
    <?php if ($prev !== null): ?>
        <a class="btn btn-sm btn-quiet guidebook-step" href="<?= e(url('guidebook/page', ['page' => (int) $prev])) ?>" rel="prev">&#8592; Page <?= (int) $prev ?></a>
    <?php else: ?>
        <span></span>
    <?php endif; ?>
    <span class="guidebook-position"><?= (int) $page ?> / <?= (int) $pageCount ?></span>
    <?php if ($next !== null): ?>
        <a class="btn btn-sm btn-quiet guidebook-step" href="<?= e(url('guidebook/page', ['page' => (int) $next])) ?>" rel="next">Page <?= (int) $next ?> &#8594;</a>
    <?php else: ?>
        <span></span>
    <?php endif; ?>
</nav>