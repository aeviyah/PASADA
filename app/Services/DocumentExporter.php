<?php

namespace App\Services;

use App\Models\ExportLog;
use App\Models\SystemSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use InvalidArgumentException;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;

/** The only place that writes PDF, Word or Excel (spec section 14). */
class DocumentExporter
{
    public const FORMATS = ['pdf', 'docx', 'xlsx'];

    public static function download(string $format, array $doc)
    {
        if (! in_array($format, self::FORMATS, true)) {
            throw new InvalidArgumentException('Unknown export format.');
        }

        $doc += ['subtitle' => '', 'meta' => [], 'headings' => [], 'rows' => [], 'totals' => [], 'paper' => 'a4', 'signatures' => [], 'qr' => null];
        $doc['company'] = SystemSetting::get('company_name');
        $doc['footer'] = SystemSetting::get('print_footer');
        $doc['generated'] = now()->format('M d, Y g:i A');
        $name = Str::slug($doc['filename'] ?? $doc['title']).'.'.$format;

        ExportLog::create(['user_id' => auth()->id(), 'title' => mb_substr($doc['title'], 0, 160), 'format' => $format]);

        return match ($format) {
            'pdf' => static::pdf($doc, $name),
            'docx' => static::word($doc, $name),
            'xlsx' => static::excel($doc, $name),
        };
    }

    private static function pdf(array $doc, string $name)
    {
        $pdf = Pdf::loadView('exports.document', ['doc' => $doc]);
        // 80 mm receipt roll = 226.77 pt wide.
        $doc['paper'] === 'receipt'
            ? $pdf->setPaper([0, 0, 226.77, 520 + 18 * count($doc['rows'])])
            : $pdf->setPaper('a4', count($doc['headings']) > 6 ? 'landscape' : 'portrait');

        $content = $pdf->output();

        return response()->streamDownload(fn () => print($content), $name, ['Content-Type' => 'application/pdf']);
    }

    private static function word(array $doc, string $name)
    {
        Settings::setOutputEscapingEnabled(true);
        $word = new PhpWord();
        $word->setDefaultFontName('Calibri');
        $word->setDefaultFontSize(10);
        $wide = count($doc['headings']) > 6;
        $section = $word->addSection(($wide ? ['orientation' => 'landscape'] : []) + ['marginLeft' => 800, 'marginRight' => 800, 'marginTop' => 700, 'marginBottom' => 900]);
        $full = $wide ? 14400 : 10400;

        // colour stripe (sea, leaf, sun, coral)
        $stripe = $section->addTable(['cellMargin' => 0]);
        $stripe->addRow(90);
        foreach (['8CC4EE', 'A9B7E8', 'C5CFDB', '4F8FC2'] as $colour) {
            $stripe->addCell((int) ($full / 4), ['bgColor' => $colour]);
        }

        // brand block
        $brand = $section->addTable(['cellMargin' => 80]);
        $brand->addRow();
        $logo = $brand->addCell(2600, ['bgColor' => '1F4E79', 'valign' => 'center']);
        $logo->addText('PASADA', ['bold' => true, 'size' => 20, 'color' => 'FFFFFF', 'spacing' => 80], ['alignment' => 'center', 'spaceAfter' => 0]);
        $logo->addText('RIDE · TRACK · BOOK', ['size' => 7, 'color' => 'BFE3F0'], ['alignment' => 'center', 'spaceAfter' => 0]);
        $brand->addCell($full - 2600, ['bgColor' => 'EAF2F9', 'valign' => 'center'])->addText($doc['company'], ['bold' => true, 'size' => 13, 'color' => '1F4E79'], ['spaceAfter' => 0]);

        $section->addTextBreak(1);
        $title = $section->addTable(['cellMargin' => 90]);
        $title->addRow();
        $title->addCell(160, ['bgColor' => '8CC4EE']);
        $cell = $title->addCell($full - 160, ['bgColor' => 'EAF2F9']);
        $cell->addText($doc['title'], ['bold' => true, 'size' => 15, 'color' => '1F4E79'], ['spaceAfter' => 0]);
        foreach (array_filter([$doc['subtitle'], 'Generated '.$doc['generated']]) as $line) {
            $cell->addText($line, ['size' => 9, 'color' => '5A7088'], ['spaceAfter' => 0]);
        }
        $section->addTextBreak(1);

        if ($doc['meta']) {
            $meta = $section->addTable(['borderSize' => 4, 'borderColor' => 'D5E4EE', 'cellMargin' => 70]);
            foreach ($doc['meta'] as $label => $value) {
                $meta->addRow();
                $meta->addCell(3000, ['bgColor' => 'EAF2F9'])->addText((string) $label, ['bold' => true, 'color' => '1F4E79'], ['spaceAfter' => 0]);
                $meta->addCell($full - 3000, ['bgColor' => 'F6FAFD'])->addText((string) $value, [], ['spaceAfter' => 0]);
            }
            $section->addTextBreak(1);
        }

        if ($doc['headings']) {
            $count = count($doc['headings']);
            $w = (int) ($full / $count);
            $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'D5E4EE', 'cellMargin' => 70]);
            $table->addRow(null, ['tblHeader' => true]);
            foreach ($doc['headings'] as $heading) {
                $table->addCell($w, ['bgColor' => '1F4E79'])->addText((string) $heading, ['bold' => true, 'color' => 'FFFFFF'], ['spaceAfter' => 0]);
            }
            foreach (array_values($doc['rows']) as $i => $row) {
                $table->addRow();
                foreach ($row as $value) {
                    $table->addCell($w, ['bgColor' => $i % 2 ? 'F2F8FC' : 'FFFFFF'])->addText((string) $value, [], ['spaceAfter' => 0]);
                }
            }
        }

        if ($doc['totals']) {
            $section->addTextBreak(1);
            $totals = $section->addTable(['borderSize' => 4, 'borderColor' => 'C5CFDB', 'cellMargin' => 80]);
            foreach ($doc['totals'] as $label => $value) {
                $totals->addRow();
                $totals->addCell(4200, ['bgColor' => 'EEF2F7'])->addText((string) $label, ['bold' => true, 'color' => '2B3C52'], ['spaceAfter' => 0]);
                $totals->addCell(3000, ['bgColor' => 'C5CFDB'])->addText((string) $value, ['bold' => true, 'color' => '0F1B2B'], ['alignment' => 'right', 'spaceAfter' => 0]);
            }
        }

        foreach ($doc['signatures'] as $signature) {
            $section->addTextBreak(2);
            $section->addText("______________________  {$signature}", ['color' => '1F4E79']);
        }

        $footer = $section->addFooter();
        $footer->addText($doc['footer'], ['size' => 8, 'color' => '5A7088'], ['alignment' => 'center']);
        $footer->addPreserveText('Page {PAGE} of {NUMPAGES}', ['size' => 8, 'color' => '5A7088'], ['alignment' => 'center']);

        $path = tempnam(sys_get_temp_dir(), 'doc');
        IOFactory::createWriter($word, 'Word2007')->save($path);

        return response()->download($path, $name)->deleteFileAfterSend();
    }

    private static function excel(array $doc, string $name)
    {
        $path = tempnam(sys_get_temp_dir(), 'xls');

        // column widths from the content (capped), so nothing is squeezed
        $matrix = array_merge([$doc['headings']], $doc['rows']);
        $options = new \OpenSpout\Writer\XLSX\Options();
        $columns = max(2, count($doc['headings']));
        for ($c = 0; $c < $columns; $c++) {
            $longest = 12;
            foreach ($matrix as $r) {
                $longest = max($longest, min(48, mb_strlen((string) ($r[$c] ?? '')) + 3));
            }
            $options->setColumnWidth((float) $longest, $c + 1);
        }

        $writer = new Writer($options);
        $writer->openToFile($path);

        $brand = (new Style())->setFontBold()->setFontSize(18)->setFontColor('FFFFFF')->setBackgroundColor('1F4E79');
        $title = (new Style())->setFontBold()->setFontSize(14)->setFontColor('1F4E79')->setBackgroundColor('EAF2F9');
        $note = (new Style())->setFontSize(9)->setFontColor('5A7088');
        $key = (new Style())->setFontBold()->setFontColor('1F4E79')->setBackgroundColor('EAF2F9');
        $head = (new Style())->setFontBold()->setFontColor('FFFFFF')->setBackgroundColor('1F4E79')->setShouldWrapText();
        $zebra = [(new Style())->setShouldWrapText(), (new Style())->setBackgroundColor('F2F8FC')->setShouldWrapText()];
        $tot = (new Style())->setFontBold()->setFontColor('0F1B2B')->setBackgroundColor('C5CFDB');
        $stripe = ['8CC4EE', 'A9B7E8', 'C5CFDB', '4F8FC2'];

        $add = fn (array $values, ?Style $style = null) => $writer->addRow(Row::fromValues(array_map([static::class, 'safeCell'], array_values($values)), $style));

        $writer->addRow(new Row(array_map(fn ($colour) => \OpenSpout\Common\Entity\Cell::fromValue(' ', (new Style())->setBackgroundColor($colour)), $stripe)));
        $add(['PASADA  ·  '.$doc['company']], $brand);
        $add([$doc['title']], $title);
        if ($doc['subtitle']) {
            $add([$doc['subtitle']], $note);
        }
        $add(['Generated', $doc['generated']], $note);
        foreach ($doc['meta'] as $label => $value) {
            $writer->addRow(new Row([\OpenSpout\Common\Entity\Cell::fromValue((string) $label, $key), \OpenSpout\Common\Entity\Cell::fromValue(static::safeCell($value))]));
        }
        $add(['']);
        if ($doc['headings']) {
            $add($doc['headings'], $head);
        }
        foreach (array_values($doc['rows']) as $i => $row) {
            $add($row, $zebra[$i % 2]);
        }
        if ($doc['totals']) {
            $add(['']);
            foreach ($doc['totals'] as $label => $value) {
                $add([$label, $value], $tot);
            }
        }
        $add(['']);
        $add([$doc['footer']], $note);
        $writer->close();

        return response()->download($path, $name)->deleteFileAfterSend();
    }

    /** Stops spreadsheet formula injection from user-entered text. */
    public static function safeCell(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && str_contains("=+-@\t\r", $value[0])) {
            return "'".$value;
        }

        return $value;
    }
}
