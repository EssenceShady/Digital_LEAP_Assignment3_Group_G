<?php
declare(strict_types=1);

namespace Leap\Controllers;

use Leap\Core\View;
use Leap\Services\Diva;

/**
 * The internship guidebook as a document: the published PDF, and the same
 * text page for page for readers who prefer or need plain text.
 */
final class GuidebookController
{
    public const PDF_FILE = '/templates/Internship_Guidebook_LEAP_Clean_Layout.pdf';

    public function index(): void
    {
        $available = self::pdfAvailable();

        View::render('guidebook/index', [
            'title' => 'Internship guidebook',
            'contents' => Diva::contents(),
            'pdfAvailable' => $available,
            'pdfKb' => $available ? (int) round(filesize(STORAGE_PATH . self::PDF_FILE) / 1024) : 0,
            'sheetPages' => self::sheetPages(),
        ]);
    }

    /**
     * One page of the guidebook as a picture. Phone PDF viewers ignore the
     * "#page=" hint, so a tap there opens this reader instead of the PDF.
     */
    public function page(): void
    {
        $pages = self::sheetPages();
        $number = (int) \qget('page', 0);
        $position = array_search($number, $pages, true);

        if ($position === false) {
            \flash('error', $pages === []
                ? 'The guidebook pages have not been prepared on this server.'
                : 'That page is not in the guidebook. It has ' . count($pages) . ' pages.');
            \redirect('guidebook');
        }

        View::render('guidebook/page', [
            'title' => 'Guidebook page ' . $number,
            'page' => $number,
            'pageCount' => count($pages),
            'prev' => $pages[$position - 1] ?? null,
            'next' => $pages[$position + 1] ?? null,
            'pdfAvailable' => self::pdfAvailable(),
        ]);
    }

    private static function pdfAvailable(): bool
    {
        return is_file(STORAGE_PATH . self::PDF_FILE);
    }

    /**
     * Page numbers that have a rendered image, in order.
     *
     * @return list<int>
     */
    private static function sheetPages(): array
    {
        $files = glob(BASE_PATH . '/public/assets/guidebook/pages/page-*.webp') ?: [];
        $pages = [];
        foreach ($files as $file) {
            if (preg_match('/page-(\d+)\.webp$/', $file, $match)) {
                $pages[] = (int) $match[1];
            }
        }
        sort($pages);
        return $pages;
    }
}
