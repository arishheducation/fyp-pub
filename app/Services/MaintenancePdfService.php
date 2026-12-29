<?php

namespace App\Services;

use App\Models\MaintenanceInspection;

class MaintenancePdfService
{
    /**
     * Generate a genuine A4 Landscape PDF 1.4 binary string reproducing the official JF/MB-10 form.
     */
    public function generate(MaintenanceInspection $inspection): string
    {
        // A4 Landscape: 841.89 x 595.28 pt
        $pageW = 841.89;
        $pageH = 595.28;
        $marginX = 32.0;
        $contentW = $pageW - ($marginX * 2); // 777.89 pt

        $cols = $inspection->check_columns ?: MaintenanceInspection::DEFAULT_CHECK_COLUMNS;
        $rows = is_array($inspection->items) ? $inspection->items : [];

        $stream = [];
        $setFill = static fn (float $r, float $g, float $b) => sprintf('%.3f %.3f %.3f rg', $r, $g, $b);
        $setStroke = static fn (float $r, float $g, float $b) => sprintf('%.3f %.3f %.3f RG', $r, $g, $b);
        $rectFill = static fn (float $x, float $y, float $w, float $h) => sprintf('%.2f %.2f %.2f %.2f re f', $x, $y, $w, $h);
        $rectStroke = static fn (float $x, float $y, float $w, float $h) => sprintf('%.2f %.2f %.2f %.2f re S', $x, $y, $w, $h);
        $line = static fn (float $x1, float $y1, float $x2, float $y2) => sprintf('%.2f %.2f m %.2f %.2f l S', $x1, $y1, $x2, $y2);

        $text = function (string $str, float $x, float $y, string $font = 'F1', float $size = 8.5, float $r = 0.05, float $g = 0.05, float $b = 0.05): string {
            $safe = $this->escapePdfText($str);
            return sprintf('BT /%s %.2f Tf %.3f %.3f %.3f rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET', $font, $size, $r, $g, $b, $x, $y, $safe);
        };

        $textRotated90 = function (string $str, float $x, float $y, string $font = 'F2', float $size = 6.5): string {
            $safe = $this->escapePdfText($str);
            return sprintf('BT /%s %.2f Tf 0.05 0.05 0.05 rg 0 1 -1 0 %.2f %.2f Tm (%s) Tj ET', $font, $size, $x, $y, $safe);
        };

        $stream[] = $setStroke(0.08, 0.08, 0.08);
        $stream[] = '0.8 w';

        // 1. Top Document Code Box (JF/MB-10) top-right
        $codeBoxW = 78.0;
        $codeBoxH = 20.0;
        $stream[] = $rectStroke($pageW - $marginX - $codeBoxW, $pageH - 42, $codeBoxW, $codeBoxH);
        $stream[] = $text($inspection->document_code ?: 'JF/MB-10', $pageW - $marginX - $codeBoxW + 16, $pageH - 35, 'F2', 9.5);

        // 2. Official Header Block
        $stream[] = $text('UNIVERSITI PENDIDIKAN SULTAN IDRIS (UPSI)', $marginX, $pageH - 34, 'F2', 10, 0.106, 0.165, 0.290);
        $stream[] = $text('JABATAN FIZIK - FAKULTI SAINS DAN MATEMATIK', $marginX, $pageH - 48, 'F2', 11, 0.05, 0.05, 0.05);
        $stream[] = $text('SEMAKAN PERALATAN MAKMAL', $marginX + 275, $pageH - 68, 'F2', 13, 0.05, 0.05, 0.05);

        // 3. 2-Column Metadata Grid Box
        $metaTop = $pageH - 78;
        $metaRowH = 18.0;
        $metaH = $metaRowH * 2;
        $metaBottom = $metaTop - $metaH;
        $halfW = $contentW / 2;

        $stream[] = $rectStroke($marginX, $metaBottom, $contentW, $metaH);
        $stream[] = $line($marginX, $metaBottom + $metaRowH, $marginX + $contentW, $metaBottom + $metaRowH);
        $stream[] = $line($marginX + $halfW, $metaBottom, $marginX + $halfW, $metaTop);
        $stream[] = $line($marginX + 108, $metaBottom, $marginX + 108, $metaTop);
        $stream[] = $line($marginX + $halfW + 78, $metaBottom, $marginX + $halfW + 78, $metaTop);

        $stream[] = $text('Nama Peralatan', $marginX + 6, $metaTop - 12.5, 'F2', 8.5);
        $stream[] = $text($inspection->equipment_name ?: '-', $marginX + 114, $metaTop - 12.5, 'F2', 8.5);
        $stream[] = $text('Model', $marginX + $halfW + 6, $metaTop - 12.5, 'F2', 8.5);
        $stream[] = $text($inspection->model ?: '-', $marginX + $halfW + 84, $metaTop - 12.5, 'F2', 8.5);

        $stream[] = $text('Jenama', $marginX + 6, $metaBottom + 5.5, 'F2', 8.5);
        $stream[] = $text($inspection->brand ?: '-', $marginX + 114, $metaBottom + 5.5, 'F2', 8.5);
        $stream[] = $text('Lokasi', $marginX + $halfW + 6, $metaBottom + 5.5, 'F2', 8.5);
        $stream[] = $text($inspection->location ?: '-', $marginX + $halfW + 84, $metaBottom + 5.5, 'F2', 8.5);

        // 4. Main Inspection Table (BIL | ASET ID | NO SIRI | SEMAKAN (7 cols) | CATATAN)
        $tableTop = $metaBottom - 10;
        $wBil = 28.0;
        $wAsset = 188.0;
        $wSerial = 84.0;
        $numChecks = max(1, count($cols));
        $wCheckEach = 38.0;
        $wChecksTotal = $wCheckEach * $numChecks;
        $wNotes = $contentW - ($wBil + $wAsset + $wSerial + $wChecksTotal);

        $headTopH = 16.0;
        $headSubH = 74.0;
        $headTotalH = $headTopH + $headSubH;
        $headBottom = $tableTop - $headTotalH;

        // Shaded header fill
        $stream[] = $setFill(0.93, 0.94, 0.96);
        $stream[] = $rectFill($marginX, $headBottom, $contentW, $headTotalH);
        $stream[] = $setStroke(0.08, 0.08, 0.08);
        $stream[] = $rectStroke($marginX, $headBottom, $contentW, $headTotalH);

        $xAsset = $marginX + $wBil;
        $xSerial = $xAsset + $wAsset;
        $xChecks = $xSerial + $wSerial;
        $xNotes = $xChecks + $wChecksTotal;

        // Vertical dividers in header
        $stream[] = $line($xAsset, $headBottom, $xAsset, $tableTop);
        $stream[] = $line($xSerial, $headBottom, $xSerial, $tableTop);
        $stream[] = $line($xChecks, $headBottom, $xChecks, $tableTop);
        $stream[] = $line($xNotes, $headBottom, $xNotes, $tableTop);

        // Horizontal divider under SEMAKAN group header
        $stream[] = $line($xChecks, $tableTop - $headTopH, $xNotes, $tableTop - $headTopH);

        // Header labels
        $stream[] = $text('BIL', $marginX + 6, $headBottom + 34, 'F2', 8);
        $stream[] = $text('ASET ID / NAMA AKSESORI', $xAsset + 28, $headBottom + 40, 'F2', 8);
        $stream[] = $text('(Sekiranya melibatkan set)', $xAsset + 36, $headBottom + 28, 'F1', 7);
        $stream[] = $text('NO SIRI', $xSerial + 22, $headBottom + 34, 'F2', 8);
        $stream[] = $text('SEMAKAN', $xChecks + ($wChecksTotal / 2) - 24, $tableTop - 11.5, 'F2', 8.5);
        $stream[] = $text('CATATAN', $xNotes + ($wNotes / 2) - 22, $headBottom + 34, 'F2', 8);

        // Sub-column lines & vertical labels inside SEMAKAN
        foreach ($cols as $idx => $colLabel) {
            $cx = $xChecks + ($idx * $wCheckEach);
            if ($idx > 0) {
                $stream[] = $line($cx, $headBottom, $cx, $tableTop - $headTopH);
            }
            $stream[] = $textRotated90($colLabel, $cx + ($wCheckEach / 2) + 2, $headBottom + 4, 'F2', 6.2);
        }

        // Body rows (fit up to 16 rows neatly above signature block)
        $maxRows = min(16, max(count($rows), 1));
        $availableBodyH = $headBottom - 122.0; // leave 122pt at bottom for signature block + footer
        $rowH = min(20.0, max(14.5, $availableBodyH / $maxRows));
        $curY = $headBottom;

        for ($i = 0; $i < count($rows) && $i < 16; $i++) {
            $row = $rows[$i];
            $rowBottom = $curY - $rowH;

            $stream[] = $rectStroke($marginX, $rowBottom, $contentW, $rowH);
            $stream[] = $line($xAsset, $rowBottom, $xAsset, $curY);
            $stream[] = $line($xSerial, $rowBottom, $xSerial, $curY);
            $stream[] = $line($xChecks, $rowBottom, $xChecks, $curY);
            $stream[] = $line($xNotes, $rowBottom, $xNotes, $curY);

            $textY = $rowBottom + ($rowH / 2) - 3.0;
            $stream[] = $text((string) ($i + 1), $marginX + 10, $textY, 'F1', 8);
            $stream[] = $text((string) ($row['asset_id'] ?? ''), $xAsset + 5, $textY, 'F1', 7.8);
            $stream[] = $text((string) ($row['serial_no'] ?? ''), $xSerial + 5, $textY, 'F1', 7.8);

            $checks = is_array($row['checks'] ?? null) ? $row['checks'] : [];
            foreach ($cols as $idx => $colLabel) {
                $cx = $xChecks + ($idx * $wCheckEach);
                if ($idx > 0) {
                    $stream[] = $line($cx, $rowBottom, $cx, $curY);
                }
                $mark = (string) ($checks[$colLabel] ?? '');
                if ($mark === '/') {
                    $stream[] = $text('/', $cx + ($wCheckEach / 2) - 2, $textY, 'F2', 9, 0.02, 0.45, 0.25);
                } elseif (strtolower($mark) === 'x') {
                    $stream[] = $text('x', $cx + ($wCheckEach / 2) - 2.5, $textY, 'F2', 9, 0.78, 0.08, 0.16);
                }
            }

            $noteStr = mb_strimwidth((string) ($row['notes'] ?? ''), 0, 38, '...');
            $stream[] = $text($noteStr, $xNotes + 5, $textY, 'F1', 7.5);

            $curY = $rowBottom;
        }

        // 5. 2-Column Signature Block (PEMERIKSA & PENGESAHAN)
        $sigTop = min($curY - 12, 112.0);
        $sigHeaderH = 18.0;
        $sigBodyH = 66.0;
        $sigBottom = $sigTop - $sigHeaderH - $sigBodyH;

        // Dark headers
        $stream[] = $setFill(0.106, 0.165, 0.290);
        $stream[] = $rectFill($marginX, $sigTop - $sigHeaderH, $contentW, $sigHeaderH);
        $stream[] = $setStroke(0.08, 0.08, 0.08);
        $stream[] = $rectStroke($marginX, $sigBottom, $contentW, $sigHeaderH + $sigBodyH);
        $stream[] = $line($marginX + $halfW, $sigBottom, $marginX + $halfW, $sigTop);

        $stream[] = $text('PEMERIKSA', $marginX + 150, $sigTop - 12.5, 'F2', 9, 1.0, 1.0, 1.0);
        $stream[] = $text('PENGESAHAN', $marginX + $halfW + 150, $sigTop - 12.5, 'F2', 9, 1.0, 1.0, 1.0);

        // Left: PEMERIKSA details
        $stream[] = $text('Tarikh : ' . ($inspection->inspected_date ?: '-'), $marginX + 8, $sigTop - 32, 'F1', 8);
        $stream[] = $text($inspection->inspector_name ?: 'NOOR MAZLAN BIN MOHAMED', $marginX + 8, $sigTop - 46, 'F2', 8.5);
        $stream[] = $text($inspection->inspector_title ?: 'PENOLONG PEGAWAI SAINS', $marginX + 8, $sigTop - 58, 'F1', 7.8);
        $stream[] = $text('Tandatangan & Cop :', $marginX + 230, $sigTop - 32, 'F1', 7.8);
        $stream[] = $line($marginX + 230, $sigBottom + 14, $marginX + $halfW - 14, $sigBottom + 14);

        // Right: PENGESAHAN details
        $stream[] = $text('Tarikh : ' . ($inspection->verified_date ?: '-'), $marginX + $halfW + 8, $sigTop - 32, 'F1', 8);
        $stream[] = $text($inspection->verifier_name ?: '..................................................', $marginX + $halfW + 8, $sigTop - 46, 'F2', 8.5);
        $stream[] = $text($inspection->verifier_title ?: 'PENYELARAS MAKMAL FIZIK FSM', $marginX + $halfW + 8, $sigTop - 58, 'F1', 7.8);
        $stream[] = $text('Tandatangan & Cop :', $marginX + $halfW + 230, $sigTop - 32, 'F1', 7.8);
        $stream[] = $line($marginX + $halfW + 230, $sigBottom + 14, $marginX + $contentW - 14, $sigBottom + 14);

        // Footer
        $stream[] = $text('Sistem PUB (Pinjam Untuk Belajar) - Borang Rasmi Semakan Peralatan Makmal (' . ($inspection->document_code ?: 'JF/MB-10') . ')', $marginX, 14, 'F1', 7.2, 0.4, 0.45, 0.52);

        return $this->assembleLandscapePdf(implode("\n", $stream) . "\n");
    }

    private function assembleLandscapePdf(string $contentStream): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 841.89 595.28] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            6 => "<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . 'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    private function escapePdfText(string $value): string
    {
        $normalized = str_replace(
            ['–', '—', '‘', '’', '“', '”', '·', '•'],
            ['-', '-', "'", "'", '"', '"', '-', '-'],
            $value
        );
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $normalized);
        $clean = $converted !== false ? $converted : preg_replace('/[^\x20-\x7E]/', '', $normalized);
        $clean = str_replace(["\r", "\n", "\t"], ' ', $clean);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }
}
