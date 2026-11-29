<?php
/** @var list<array{page:int,preview:string}> $contents */
/** @var bool $pdfAvailable */
/** @var int $pdfKb */
/** @var list<int> $sheetPages */

$pageCount = count($contents);
$sheetAvailable = $sheetPages !== [];
?>
<div class="page-head">
    <div>
        <h1>Internship guidebook</h1>
        <p>The guidebook for the Semester 8 internship: the programme, policies, forms, log book and assessment. Read it page by page here, open the PDF itself, or keep your own copy.</p>
    </div>
    <?php if ($pdfAvailable): ?>
        <div class="page-actions">
            <a class="btn btn-outline" href="<?= e(url('guidebook/pdf')) ?>" target="_blank" rel="noopener">Open the PDF</a>
            <a class="btn" href="<?= e(url('guidebook/pdf', ['download' => 1])) ?>">Download PDF (<?= (int) $pdfKb ?> KB)</a>
        </div>
    <?php endif; ?>
</div>

<?php if (!$pdfAvailable): ?>
    <section class="card">
        <div class="empty"><strong>The PDF is not on this server</strong>Pages open as plain text until an administrator restores the guidebook file.</div>
    </section>
<?php endif; ?>

<?php
// Desktop opens the PDF at that page. Phone PDF viewers ignore "#page=", so a
// phone tap opens the same page in the app's reader instead; CSS picks which
// of the two links is shown, so no scripting or user-agent test is involved.
$pdfHref = static function (int $page): string {
    return url('guidebook/pdf') . '#page=' . $page;
};
$sheetHref = static function (int $page): string {
    return url('guidebook/page', ['page' => $page]);
};
$desktopHref = static function (int $page) use ($pdfAvailable, $sheetAvailable, $pdfHref, $sheetHref): string {
    if ($pdfAvailable) {
        return $pdfHref($page);
    }
    return $sheetAvailable ? $sheetHref($page) : url('diva/source', ['page' => $page]);
};
$desktopLabel = $pdfAvailable ? 'Open in PDF' : ($sheetAvailable ? 'Read page' : 'Open text page');
?>
<section class="card">
    <div class="card-head"><div><h2>Open any page</h2><p>The guidebook, <?= $pageCount ?> pages in all. Choose a page to go straight to it; on a phone the page opens in this app, on a computer in the PDF viewer. You can keep scrolling, or download your own copy above.</p></div></div>
    <ul class="doc-list">
        <?php foreach ($contents as $entry): ?>
            <?php $n = (int) $entry['page']; ?>
            <li class="doc-row">
                <div class="doc-main">
                    <?php if ($pdfAvailable || !$sheetAvailable): ?>
                        <a class="doc-name href-pdf" href="<?= e($desktopHref($n)) ?>" <?= $pdfAvailable ? 'target="_blank" rel="noopener"' : '' ?>>Page <?= $n ?></a>
                    <?php endif; ?>
                    <?php if ($sheetAvailable): ?>
                        <a class="doc-name href-sheet" href="<?= e($sheetHref($n)) ?>">Page <?= $n ?></a>
                    <?php endif; ?>
                    <?php if ($entry['preview'] !== ''): ?>
                        <p class="doc-meta"><span><?= e($entry['preview']) ?></span></p>
                    <?php endif; ?>
                </div>
                <?php if ($pdfAvailable || !$sheetAvailable): ?>
                    <a class="btn btn-sm btn-quiet doc-action href-pdf" href="<?= e($desktopHref($n)) ?>" <?= $pdfAvailable ? 'target="_blank" rel="noopener"' : '' ?>><?= e($desktopLabel) ?></a>
                <?php endif; ?>
                <?php if ($sheetAvailable): ?>
                    <a class="btn btn-sm btn-quiet doc-action href-sheet" href="<?= e($sheetHref($n)) ?>">Read page</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
