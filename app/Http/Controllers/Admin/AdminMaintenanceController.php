<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceInspection;
use App\Services\MaintenancePdfService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminMaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        // Ensure initial authentic JF/MB-10 sample record exists if table is empty
        if (MaintenanceInspection::count() === 0) {
            MaintenanceInspection::create(
                MaintenanceInspection::defaultSeedPayload(Auth::id())
            );
        }

        $inspections = MaintenanceInspection::latest()->get();
        $selectedId = $request->query('id');
        $activeInspection = $selectedId
            ? ($inspections->firstWhere('id', (int) $selectedId) ?? $inspections->first())
            : $inspections->first();

        return view('admin.maintenance.index', compact(
            'inspections',
            'activeInspection'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'equipment_name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:120'],
            'model' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'inspected_date' => ['nullable', 'string', 'max:30'],
            'inspector_name' => ['nullable', 'string', 'max:150'],
            'inspector_title' => ['nullable', 'string', 'max:150'],
            'verifier_name' => ['nullable', 'string', 'max:150'],
            'verifier_title' => ['nullable', 'string', 'max:150'],
            'verified_date' => ['nullable', 'string', 'max:30'],
            'initial_units' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        $cols = MaintenanceInspection::DEFAULT_CHECK_COLUMNS;
        $ok = array_fill_keys($cols, '/');
        $unitCount = (int) ($validated['initial_units'] ?? 3);

        $rows = [];
        for ($i = 1; $i <= $unitCount; $i++) {
            $rows[] = [
                'asset_id' => '023-PO130600067-' . str_pad((string) (100000 + $i), 6, '0', STR_PAD_LEFT),
                'serial_no' => 'UM' . (150500 + $i),
                'checks' => $ok,
                'notes' => '',
            ];
        }

        $inspection = MaintenanceInspection::create([
            'document_code' => 'JF/MB-10',
            'equipment_name' => strtoupper(trim($validated['equipment_name'])),
            'brand' => strtoupper(trim((string) ($validated['brand'] ?? ''))),
            'model' => strtoupper(trim((string) ($validated['model'] ?? ''))),
            'location' => strtoupper(trim((string) ($validated['location'] ?? ''))),
            'check_columns' => $cols,
            'items' => $rows,
            'inspector_name' => strtoupper(trim((string) (($validated['inspector_name'] ?? null) ?: 'NOOR MAZLAN BIN MOHAMED'))),
            'inspector_title' => strtoupper(trim((string) (($validated['inspector_title'] ?? null) ?: 'PENOLONG PEGAWAI SAINS'))),
            'inspected_date' => trim((string) (($validated['inspected_date'] ?? null) ?: date('j/n/Y'))),
            'verifier_name' => strtoupper(trim((string) ($validated['verifier_name'] ?? ''))),
            'verifier_title' => strtoupper(trim((string) (($validated['verifier_title'] ?? null) ?: 'PENYELARAS MAKMAL FIZIK FSM'))),
            'verified_date' => trim((string) ($validated['verified_date'] ?? '')),
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.maintenance.index', ['id' => $inspection->id])
            ->with('success', "Rekod semakan peralatan baharu ({$inspection->equipment_name}) berjaya dicipta.");
    }

    public function update(Request $request, MaintenanceInspection $inspection): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'document_code' => ['nullable', 'string', 'max:30'],
            'equipment_name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:120'],
            'model' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'inspector_name' => ['nullable', 'string', 'max:150'],
            'inspector_title' => ['nullable', 'string', 'max:150'],
            'inspected_date' => ['nullable', 'string', 'max:30'],
            'verifier_name' => ['nullable', 'string', 'max:150'],
            'verifier_title' => ['nullable', 'string', 'max:150'],
            'verified_date' => ['nullable', 'string', 'max:30'],
            'items_json' => ['nullable', 'string'],
            'items' => ['nullable', 'array'],
        ]);

        $cols = $inspection->check_columns ?: MaintenanceInspection::DEFAULT_CHECK_COLUMNS;
        $rawItems = $request->has('items')
            ? $request->input('items')
            : json_decode((string) $request->input('items_json', '[]'), true);

        $sanitizedItems = [];
        if (is_array($rawItems)) {
            foreach ($rawItems as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $checks = [];
                $rawChecks = is_array($row['checks'] ?? null) ? $row['checks'] : [];
                foreach ($cols as $col) {
                    $val = (string) ($rawChecks[$col] ?? '');
                    $checks[$col] = in_array($val, ['/', 'x', ''], true) ? $val : '';
                }
                $sanitizedItems[] = [
                    'asset_id' => trim((string) ($row['asset_id'] ?? '')),
                    'serial_no' => trim((string) ($row['serial_no'] ?? '')),
                    'checks' => $checks,
                    'notes' => trim((string) ($row['notes'] ?? '')),
                ];
            }
        }

        $inspection->update([
            'document_code' => trim((string) (($validated['document_code'] ?? null) ?: 'JF/MB-10')),
            'equipment_name' => trim($validated['equipment_name']),
            'brand' => trim((string) ($validated['brand'] ?? '')),
            'model' => trim((string) ($validated['model'] ?? '')),
            'location' => trim((string) ($validated['location'] ?? '')),
            'items' => $sanitizedItems,
            'inspector_name' => trim((string) (($validated['inspector_name'] ?? null) ?: 'NOOR MAZLAN BIN MOHAMED')),
            'inspector_title' => trim((string) (($validated['inspector_title'] ?? null) ?: 'PENOLONG PEGAWAI SAINS')),
            'inspected_date' => trim((string) ($validated['inspected_date'] ?? '')),
            'verifier_name' => trim((string) ($validated['verifier_name'] ?? '')),
            'verifier_title' => trim((string) ($validated['verifier_title'] ?? '')),
            'verified_date' => trim((string) ($validated['verified_date'] ?? '')),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Borang semakan peralatan makmal (JF/MB-10) telah berjaya disimpan.',
                'inspection' => $inspection->fresh(),
            ]);
        }

        return redirect()
            ->route('admin.maintenance.index', ['id' => $inspection->id])
            ->with('success', "Rekod semakan {$inspection->equipment_name} ({$inspection->document_code}) telah berjaya dikemas kini.");
    }

    public function destroy(MaintenanceInspection $inspection): RedirectResponse
    {
        $name = $inspection->equipment_name;
        $inspection->delete();

        return redirect()
            ->route('admin.maintenance.index')
            ->with('info', "Rekod selenggaraan {$name} telah dipadamkan.");
    }

    public function pdf(Request $request, MaintenanceInspection $inspection, MaintenancePdfService $pdfService): Response
    {
        $binary = $pdfService->generate($inspection);
        $slug = preg_replace('/[^A-Za-z0-9\-]+/', '-', strtoupper($inspection->equipment_name));
        $filename = "JF-MB-10-{$slug}-{$inspection->id}.pdf";
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'X-Frame-Options' => 'SAMEORIGIN',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}
