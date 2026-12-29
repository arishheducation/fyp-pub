<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LabAppointment;
use App\Services\LabAppointmentPdfService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdminAppointmentController extends Controller
{
    public function approve(Request $request, LabAppointment $appointment): RedirectResponse|JsonResponse
    {
        $remarks = trim((string) $request->input('remarks', ''));

        $appointment->update([
            'status' => 'Diluluskan',
            'remarks' => $remarks !== '' ? $remarks : ($appointment->remarks ?: 'Permohonan temu janji diluluskan oleh ' . $request->user()->name . '.'),
        ]);

        $message = "Permohonan borang ({$appointment->lab_name}) oleh {$appointment->user->name} telah diluluskan.";

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'Diluluskan',
                'remarks' => $appointment->remarks,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function reject(Request $request, LabAppointment $appointment): RedirectResponse|JsonResponse
    {
        $remarks = trim((string) $request->input('remarks', ''));

        $appointment->update([
            'status' => 'Ditolak',
            'remarks' => $remarks !== '' ? $remarks : 'Permohonan tidak dapat diluluskan buat masa ini. Sila pilih slot alternatif.',
        ]);

        $message = "Permohonan borang ({$appointment->lab_name}) oleh {$appointment->user->name} telah ditolak.";

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'Ditolak',
                'remarks' => $appointment->remarks,
                'message' => $message,
            ]);
        }

        return back()->with('warning', $message);
    }

    public function pdf(Request $request, LabAppointment $appointment, LabAppointmentPdfService $pdfService): Response
    {
        $binary = $pdfService->generate($appointment);
        $refNo = 'TJ-' . str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT);
        $filename = "Borang-Temu-Janji-{$refNo}.pdf";
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'X-Frame-Options' => 'SAMEORIGIN',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}
