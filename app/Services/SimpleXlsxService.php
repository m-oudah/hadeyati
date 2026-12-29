<?php

namespace App\Services;

use ZipArchive;

/**
 * Zero-dependency pure-PHP .xlsx (OpenXML) writer & reader with full Arabic UTF-8 + RTL support.
 */
class SimpleXlsxService
{
    /**
     * Build a genuine .xlsx file in a temporary path and return its binary contents.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    public function buildXlsxBinary(array $headers, array $rows, string $sheetTitle = 'Data', bool $rtl = true): ?string
    {
        if (!class_exists(ZipArchive::class)) {
            return null;
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'hadeyati_xlsx_');
        if (!$tmpFile) {
            return null;
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE | ZipArchive::CREATE) !== true) {
            @unlink($tmpFile);
            return null;
        }

        $allRows = array_merge([$headers], $rows);
        $sheetXml = $this->buildSheetXml($allRows, $rtl);
        $safeTitle = $this->xmlEscape(mb_substr(preg_replace('/[\\\\\/?\*\[\]:]/', '', $sheetTitle) ?: 'Sheet1', 0, 31));

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $safeTitle . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Cairo"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Cairo"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0F6A5F"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>');

        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $binary = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary !== false ? $binary : null;
    }

    /**
     * Build UTF-8 BOM CSV fallback string.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    public function buildCsvString(array $headers, array $rows): string
    {
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, "\xEF\xBB\xBF");
        fputcsv($fp, array_map(fn ($v) => $this->sanitizeFormulaCell((string) ($v ?? '')), $headers));
        foreach ($rows as $row) {
            fputcsv($fp, array_map(fn ($v) => $this->sanitizeFormulaCell((string) ($v ?? '')), $row));
        }
        rewind($fp);
        $csv = stream_get_contents($fp) ?: '';
        fclose($fp);

        return $csv;
    }

    /**
     * Read rows from an uploaded .xlsx or .csv/.txt file.
     *
     * @return array<int, array<int, string>>
     */
    public function parseUploadedFile(string $filePath, string $extension): array
    {
        $ext = strtolower($extension);
        if ($ext === 'xlsx') {
            return $this->parseXlsx($filePath);
        }

        return $this->parseCsv($filePath);
    }

    /**
     * @return array<int, array<int, string>>
     */
    protected function parseXlsx(string $filePath): array
    {
        if (!class_exists(ZipArchive::class)) {
            return [];
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false && !$this->containsUnsafeXmlDeclarations($sharedXml)) {
            $sst = @simplexml_load_string($sharedXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_COMPACT);
            if ($sst) {
                foreach ($sst->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) $run->t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false || $this->containsUnsafeXmlDeclarations($sheetXml)) {
            return [];
        }

        $sheet = @simplexml_load_string($sheetXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_COMPACT);
        if (!$sheet || !isset($sheet->sheetData)) {
            return [];
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $rowNode) {
            $rowValues = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colLetters = preg_replace('/[^A-Z]/i', '', $ref);
                $colIndex = $colLetters !== '' ? $this->columnLettersToIndex($colLetters) : count($rowValues);

                $type = (string) ($cell['t'] ?? '');
                $val = '';
                if ($type === 's') {
                    $idx = (int) ($cell->v ?? 0);
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }

                while (count($rowValues) < $colIndex) {
                    $rowValues[] = '';
                }
                $rowValues[$colIndex] = trim($val);
            }
            if (!empty(array_filter($rowValues, fn ($v) => trim((string) $v) !== ''))) {
                $rows[] = $rowValues;
            }
        }

        return $rows;
    }

    /**
     * @return array<int, array<int, string>>
     */
    protected function parseCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return [];
        }

        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            $cleaned = array_map(fn ($v) => trim((string) $v), $data);
            if (!empty(array_filter($cleaned, fn ($v) => $v !== ''))) {
                $rows[] = $cleaned;
            }
        }
        fclose($handle);

        return $rows;
    }

    /**
     * @param  array<int, array<int, string|int|float|null>>  $allRows
     */
    protected function buildSheetXml(array $allRows, bool $rtl): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"' . ($rtl ? ' rightToLeft="1"' : '') . '/></sheetViews>'
            . '<sheetData>';

        foreach ($allRows as $rIndex => $row) {
            $rowNum = $rIndex + 1;
            $styleAttr = $rIndex === 0 ? ' s="1"' : '';
            $xml .= '<row r="' . $rowNum . '">';
            foreach (array_values($row) as $cIndex => $val) {
                $colRef = $this->indexToColumnLetters($cIndex) . $rowNum;
                $strVal = $this->sanitizeFormulaCell((string) ($val ?? ''));
                $xml .= '<c r="' . $colRef . '" t="inlineStr"' . $styleAttr . '><is><t>'
                    . $this->xmlEscape($strVal)
                    . '</t></is></c>';
            }
            $xml .= '</row>';
        }

        $xml .= '</sheetData></worksheet>';

        return $xml;
    }

    protected function indexToColumnLetters(int $index): string
    {
        $letters = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letters = chr(65 + $rem) . $letters;
            $n = intdiv($n - 1, 26);
        }

        return $letters;
    }

    protected function columnLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    protected function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Neutralize spreadsheet formula injection payloads (=, +, -, @, tab, CR).
     */
    protected function sanitizeFormulaCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }
        return $value;
    }

    /**
     * Reject XML containing DOCTYPE or ENTITY declarations to prevent XXE / entity expansion.
     */
    protected function containsUnsafeXmlDeclarations(string $xml): bool
    {
        return preg_match('/<!\s*(DOCTYPE|ENTITY)\b/i', $xml) === 1;
    }
}
