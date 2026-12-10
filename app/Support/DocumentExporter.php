<?php

namespace App\Support;

use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The ONE export engine. Modules only build the $doc array:
 * title, subtitle, meta[], headings[], rows[][], totals[], footer, paper (a4|receipt), signatures[], filename, qr (data uri, optional)
 */
class DocumentExporter
{
    public static function normalize(array $doc): array
    {
        return array_merge([
            'title' => 'Report', 'subtitle' => null, 'meta' => [], 'headings' => [], 'rows' => [], 'totals' => [],
            'footer' => Setting::get('print_footer', 'PASADA - BOOK. RIDE. TRACK.'), 'paper' => 'a4', 'signatures' => [],
            'filename' => 'pasada-document', 'qr' => null,
            'company' => Setting::get('company_name', 'PASADA'),
            'generated' => now()->format('M d, Y h:i A'),
        ], $doc);
    }

    public static function download(string $format, array $doc): StreamedResponse
    {
        $doc = self::normalize($doc);
        $format = in_array($format, ['pdf', 'docx', 'xlsx'], true) ? $format : 'pdf';
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '-', $doc['filename']).'.'.$format;

        try {
            \DB::table('export_logs')->insert(['user_id' => auth()->id(), 'title' => $doc['title'], 'format' => $format, 'row_count' => count($doc['rows']), 'created_at' => now()]);
        } catch (\Throwable) {
        }

        $bytes = match ($format) {
            'pdf' => self::pdf($doc),
            'docx' => self::docx($doc),
            'xlsx' => self::xlsx($doc),
        };

        return response()->streamDownload(fn () => print($bytes), $name, ['Content-Type' => self::mime($format)]);
    }

    private static function mime(string $f): string
    {
        return ['pdf' => 'application/pdf', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'][$f];
    }

    private static function pdf(array $doc): string
    {
        $paper = $doc['paper'] === 'receipt' ? [0, 0, 226.77, 700] : 'a4'; // 80 mm wide

        return Pdf::loadView('exports.document', ['doc' => $doc])->setPaper($paper, 'portrait')->output();
    }

    private static function docx(array $doc): string
    {
        $w = new PhpWord();
        $w->setDefaultFontName('Arial');
        $s = $w->addSection(['marginLeft' => 900, 'marginRight' => 900]);
        $s->addText($doc['company'], ['bold' => true, 'size' => 16]);
        $s->addText($doc['title'], ['bold' => true, 'size' => 13]);
        if ($doc['subtitle']) {
            $s->addText($doc['subtitle'], ['size' => 10, 'color' => '747A83']);
        }
        foreach ($doc['meta'] as $k => $v) {
            $s->addText("$k: $v", ['size' => 9]);
        }
        $s->addTextBreak();
        if ($doc['headings']) {
            $t = $s->addTable(['borderSize' => 4, 'borderColor' => 'BEC3CA', 'cellMargin' => 60]);
            $t->addRow();
            foreach ($doc['headings'] as $h) {
                $t->addCell(2000, ['bgColor' => 'E7E9EC'])->addText((string) $h, ['bold' => true, 'size' => 9]);
            }
            foreach ($doc['rows'] as $row) {
                $t->addRow();
                foreach ($row as $c) {
                    $t->addCell(2000)->addText((string) $c, ['size' => 9]);
                }
            }
        }
        foreach ($doc['totals'] as $k => $v) {
            $s->addText("$k: $v", ['bold' => true]);
        }
        foreach ($doc['signatures'] as $sig) {
            $s->addTextBreak(2);
            $s->addText('______________________________');
            $s->addText($sig, ['size' => 9]);
        }
        $s->addTextBreak();
        $s->addText($doc['footer'].' | Generated '.$doc['generated'], ['size' => 8, 'color' => '747A83']);

        $tmp = tempnam(sys_get_temp_dir(), 'psd');
        IOFactory::createWriter($w, 'Word2007')->save($tmp);
        $out = file_get_contents($tmp);
        @unlink($tmp);

        return $out;
    }

    private static function xlsx(array $doc): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'psx');
        $writer = new XlsxWriter();
        $writer->openToFile($tmp);
        $writer->addRow(Row::fromValues([$doc['company']]));
        $writer->addRow(Row::fromValues([$doc['title']]));
        if ($doc['subtitle']) {
            $writer->addRow(Row::fromValues([$doc['subtitle']]));
        }
        foreach ($doc['meta'] as $k => $v) {
            $writer->addRow(Row::fromValues([(string) $k, (string) $v]));
        }
        $writer->addRow(Row::fromValues([]));
        $writer->addRow(Row::fromValues(array_map('strval', $doc['headings'])));
        foreach ($doc['rows'] as $row) {
            $writer->addRow(Row::fromValues(array_map(fn ($c) => is_numeric($c) ? $c + 0 : (string) $c, array_values($row))));
        }
        foreach ($doc['totals'] as $k => $v) {
            $writer->addRow(Row::fromValues([(string) $k, (string) $v]));
        }
        $writer->close();
        $out = file_get_contents($tmp);
        @unlink($tmp);

        return $out;
    }
}
