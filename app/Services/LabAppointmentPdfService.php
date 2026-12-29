<?php

namespace App\Services;

use App\Models\LabAppointment;

class LabAppointmentPdfService
{
    /**
     * Generate a spec-compliant PDF 1.4 binary string for a student's lab appointment form.
     */
    public function generate(LabAppointment $appointment): string
    {
        $appointment->loadMissing(['user', 'equipment']);

        $refNo = 'TJ-' . str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT);
        $studentName = $appointment->user->name ?? 'Pelajar UPSI';
        $matricNo = $appointment->user->username ?? '-';
        $email = $appointment->user->email ?? '-';
        $department = $appointment->user->department ?? 'Fakulti Sains dan Matematik (FSM)';
        $dateStr = $appointment->appointment_date ? $appointment->appointment_date->format('d/m/Y') : '-';
        $timeSlot = "{$appointment->start_time} - {$appointment->end_time}";
        $submittedAt = $appointment->created_at ? $appointment->created_at->format('d/m/Y, H:i') : date('d/m/Y, H:i');
        $statusUpper = strtoupper($appointment->status ?? 'MENUNGGU KELULUSAN');

        $stream = [];

        // Helper closures for PDF drawing commands (A4: 595.28 x 841.89 pt, origin bottom-left)
        $setFill = static fn (float $r, float $g, float $b) => sprintf('%.3f %.3f %.3f rg', $r, $g, $b);
        $setStroke = static fn (float $r, float $g, float $b) => sprintf('%.3f %.3f %.3f RG', $r, $g, $b);
        $rectFill = static fn (float $x, float $y, float $w, float $h) => sprintf('%.2f %.2f %.2f %.2f re f', $x, $y, $w, $h);
        $rectStroke = static fn (float $x, float $y, float $w, float $h) => sprintf('%.2f %.2f %.2f %.2f re S', $x, $y, $w, $h);
        $line = static fn (float $x1, float $y1, float $x2, float $y2) => sprintf('%.2f %.2f m %.2f %.2f l S', $x1, $y1, $x2, $y2);

        $text = function (string $str, float $x, float $y, string $font = 'F1', float $size = 10, float $r = 0.08, float $g = 0.12, float $b = 0.20): string {
            $safe = $this->escapePdfText($str);
            return sprintf(
                "BT /%s %.2f Tf %.3f %.3f %.3f rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET",
                $font,
                $size,
                $r,
                $g,
                $b,
                $x,
                $y,
                $safe
            );
        };

        // 1. Status Banner Box (Starts cleanly near top with balanced A4 margin)
        [$bgR, $bgG, $bgB, $txR, $txG, $txB] = match ($appointment->status) {
            'Diluluskan' => [0.925, 0.992, 0.961, 0.016, 0.471, 0.341],
            'Ditolak' => [1.000, 0.945, 0.949, 0.745, 0.071, 0.235],
            default => [1.000, 0.984, 0.922, 0.706, 0.325, 0.035],
        };
        $stream[] = $setFill($bgR, $bgG, $bgB);
        $stream[] = $rectFill(45, 766, 505.28, 30);
        $stream[] = $setStroke(0.84, 0.87, 0.91);
        $stream[] = '0.75 w';
        $stream[] = $rectStroke(45, 766, 505.28, 30);
        $stream[] = $text("STATUS PERMOHONAN SEMASA:  {$statusUpper}", 58, 777, 'F2', 10.5, $txR, $txG, $txB);

        // Helper for section heading
        $addSectionHeader = function (string $title, float $y) use (&$stream, $setFill, $rectFill, $text) {
            $stream[] = $setFill(0.945, 0.961, 0.976); // #F1F5F9
            $stream[] = $rectFill(45, $y, 505.28, 22);
            $stream[] = $text($title, 55, $y + 7, 'F2', 9.5, 0.106, 0.165, 0.290);
        };

        // 2. Section 1: Maklumat Pemohon
        $y = 724.0;
        $addSectionHeader('1. MAKLUMAT PEMOHON (PELAJAR)', $y);
        $y -= 20;

        $applicantRows = [
            ['Nama Penuh', $studentName],
            ['Nombor Matrik / ID', $matricNo],
            ['Emel Rasmi UPSI', $email],
            ['Fakulti / Program', $department],
        ];
        foreach ($applicantRows as [$label, $val]) {
            $stream[] = $text($label, 55, $y, 'F2', 9.5, 0.32, 0.38, 0.48);
            $stream[] = $text(':', 185, $y, 'F1', 9.5, 0.32, 0.38, 0.48);
            $stream[] = $text($val, 198, $y, 'F1', 10, 0.07, 0.10, 0.16);
            $stream[] = $setStroke(0.91, 0.93, 0.95);
            $stream[] = '0.5 w';
            $stream[] = $line(45, $y - 6, 550.28, $y - 6);
            $y -= 22;
        }

        // 4. Section 2: Butiran Permohonan & Slot Makmal
        $y -= 10;
        $addSectionHeader('2. BUTIRAN PERMOHONAN & SLOT MAKMAL FIZIK', $y);
        $y -= 20;

        $coordinatorLabel = (!$appointment->coordinator_name || $appointment->coordinator_name === 'Cik Mazlan')
            ? 'Encik Noor Mazlan'
            : $appointment->coordinator_name;

        $detailsRows = [
            ['Jenis Permohonan', $appointment->lab_name],
            ['Tarikh Penggunaan', $dateStr],
            ['Slot Masa', $timeSlot],
            ['Pegawai Penerima', "{$coordinatorLabel} (Penolong Pegawai Sains C5)"],
        ];

        if ($appointment->equipment) {
            $eqLine = "{$appointment->equipment->name_en} ({$appointment->equipment->code})";
            if ($appointment->equipment_quantity) {
                $eqLine .= " - {$appointment->equipment_quantity} unit";
            }
            array_splice($detailsRows, 1, 0, [['Alatan Makmal Dipohon', $eqLine]]);
        }

        foreach ($detailsRows as [$label, $val]) {
            $stream[] = $text($label, 55, $y, 'F2', 9.5, 0.32, 0.38, 0.48);
            $stream[] = $text(':', 185, $y, 'F1', 9.5, 0.32, 0.38, 0.48);
            $stream[] = $text($val, 198, $y, 'F1', 10, 0.07, 0.10, 0.16);
            $stream[] = $setStroke(0.91, 0.93, 0.95);
            $stream[] = '0.5 w';
            $stream[] = $line(45, $y - 6, 550.28, $y - 6);
            $y -= 22;
        }

        // 5. Section 3: Tujuan / Aktiviti Penggunaan
        $y -= 10;
        $addSectionHeader('3. TUJUAN / AKTIVITI PENGGUNAAN MAKMAL', $y);
        $y -= 18;

        $purposeLines = $this->wrapText($appointment->purpose ?: '-', 82);
        $boxHeight = max(56, count($purposeLines) * 15 + 18);
        $boxBottom = $y - $boxHeight + 12;

        $stream[] = $setFill(0.988, 0.992, 0.996);
        $stream[] = $rectFill(45, $boxBottom, 505.28, $boxHeight);
        $stream[] = $setStroke(0.84, 0.87, 0.91);
        $stream[] = '0.75 w';
        $stream[] = $rectStroke(45, $boxBottom, 505.28, $boxHeight);

        $lineY = $y - 4;
        foreach (array_slice($purposeLines, 0, 8) as $pLine) {
            $stream[] = $text($pLine, 56, $lineY, 'F1', 10, 0.12, 0.16, 0.23);
            $lineY -= 15;
        }

        // 6. Section 4: Pengesahan & Kelulusan Pegawai Makmal
        $y = $boxBottom - 36;
        $addSectionHeader('4. PENGESAHAN & KELULUSAN PEGAWAI MAKMAL', $y);
        $y -= 22;

        $stream[] = $text('Keputusan Permohonan', 55, $y, 'F2', 9.5, 0.32, 0.38, 0.48);
        $stream[] = $text(':', 185, $y, 'F1', 9.5, 0.32, 0.38, 0.48);
        $stream[] = $text($statusUpper, 198, $y, 'F2', 10, $txR, $txG, $txB);
        $y -= 20;

        if (!empty($appointment->remarks)) {
            $stream[] = $text('Catatan Pegawai', 55, $y, 'F2', 9.5, 0.32, 0.38, 0.48);
            $stream[] = $text(':', 185, $y, 'F1', 9.5, 0.32, 0.38, 0.48);
            $remarkLines = $this->wrapText($appointment->remarks, 62);
            foreach (array_slice($remarkLines, 0, 3) as $rLine) {
                $stream[] = $text($rLine, 198, $y, 'F1', 9.5, 0.12, 0.16, 0.23);
                $y -= 14;
            }
            $y -= 6;
        }

        // Signature / Stamp Line
        $sigY = max(105, $y - 44);
        $stream[] = $setStroke(0.55, 0.60, 0.68);
        $stream[] = '0.75 w';
        $stream[] = $line(55, $sigY, 240, $sigY);
        $stream[] = $line(340, $sigY, 540, $sigY);

        $stream[] = $text('Tandatangan Pemohon', 55, $sigY - 14, 'F2', 9, 0.25, 0.30, 0.38);
        $stream[] = $text("{$studentName} ({$matricNo})", 55, $sigY - 27, 'F1', 8.5, 0.40, 0.45, 0.54);

        $stream[] = $text('Disemak & Disahkan Oleh', 340, $sigY - 14, 'F2', 9, 0.25, 0.30, 0.38);
        $stream[] = $text('Encik Noor Mazlan Bin Mohamed', 340, $sigY - 27, 'F1', 8.5, 0.106, 0.165, 0.290);
        $stream[] = $text('Penolong Pegawai Sains C5, Makmal Fizik FSM', 340, $sigY - 39, 'F1', 8, 0.40, 0.45, 0.54);

        // Footer
        $stream[] = $setStroke(0.86, 0.89, 0.93);
        $stream[] = '0.5 w';
        $stream[] = $line(45, 48, 550.28, 48);
        $stream[] = $text(
            'Dokumen rasmi dijana oleh Sistem PUB (Pinjam Untuk Belajar) - Makmal Fizik, Fakulti Sains dan Matematik, UPSI.',
            45,
            34,
            'F1',
            8,
            0.45,
            0.50,
            0.58
        );

        $contentData = implode("\n", $stream) . "\n";

        return $this->assemblePdf($contentData);
    }

    private function assemblePdf(string $contentStream): string
    {
        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595.28 841.89] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>",
            4 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>",
            6 => "<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . "endstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";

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

    /**
     * @return array<int, string>
     */
    private function wrapText(string $text, int $maxChars): array
    {
        $normalized = preg_replace('/\s+/', ' ', trim($text)) ?? '';
        if ($normalized === '') {
            return ['-'];
        }

        return explode("\n", wordwrap($normalized, $maxChars, "\n", true));
    }
}
