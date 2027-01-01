<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\LabAppointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LabAppointmentController extends Controller
{
    public const DEFAULT_COORDINATOR = [
        'name' => 'Encik Noor Mazlan',
        'full_name' => 'Encik Noor Mazlan Bin Mohamed',
        'role' => 'Penolong Pegawai Sains C5',
        'avatar' => '/images/avatars/pegawai_noormazlan.png',
        'initials' => 'NM',
    ];

    public const LAB_OPTION_USAGE = 'Penggunaan Makmal dan Bengkel';
    public const LAB_OPTION_LOAN = 'Peminjaman Alatan Makmal';

    public const LABS = [
        self::LAB_OPTION_USAGE,
        self::LAB_OPTION_LOAN,
    ];

    public const TIME_SLOTS = [
        '08:00', '08:30', '09:00', '09:30', '10:00', '10:30',
        '11:00', '11:30', '12:00', '12:30', '13:00', '13:30',
        '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00',
    ];

    public function index(): View
    {
        $user = Auth::user();
        $coordinator = self::DEFAULT_COORDINATOR;
        $labs = self::LABS;
        $timeSlots = self::TIME_SLOTS;

        $availableEquipments = Equipment::with('category')
            ->where('status', 'Available')
            ->where('is_available', true)
            ->orderBy('name_en')
            ->get()
            ->filter(fn (Equipment $eq) => $eq->available_quantity > 0)
            ->values();

        return view('appointments.index', compact(
            'user',
            'coordinator',
            'labs',
            'timeSlots',
            'availableEquipments'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $isEquipmentLoan = $request->input('lab_name') === self::LAB_OPTION_LOAN;

        $validated = $request->validate([
            'lab_name' => ['required', 'string', Rule::in(self::LABS)],
            'equipment_id' => [
                Rule::requiredIf($isEquipmentLoan),
                'nullable',
                'integer',
                'exists:equipments,id',
            ],
            'equipment_quantity' => [
                Rule::requiredIf($isEquipmentLoan),
                'nullable',
                'integer',
                'min:1',
                'max:50',
            ],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'lab_name.required' => __('Sila pilih jenis permohonan makmal fizik.'),
            'lab_name.in' => __('Pilihan makmal fizik tidak sah.'),
            'equipment_id.required' => __('Sila pilih alatan makmal yang ingin dipinjam.'),
            'equipment_id.exists' => __('Alatan makmal yang dipilih tidak dijumpai.'),
            'equipment_quantity.required' => __('Sila nyatakan kuantiti alatan yang ingin dipinjam.'),
            'equipment_quantity.min' => __('Kuantiti alatan minimum ialah 1 unit.'),
            'appointment_date.required' => __('Sila pilih tarikh penggunaan makmal.'),
            'appointment_date.after_or_equal' => __('Tarikh temu janji mestilah hari ini atau tarikh akan datang.'),
            'start_time.required' => __('Sila pilih masa mula.'),
            'end_time.required' => __('Sila pilih masa tamat.'),
            'end_time.after' => __('Masa tamat mestilah selepas masa mula.'),
            'purpose.required' => __('Sila nyatakan tujuan atau aktiviti penggunaan makmal.'),
            'purpose.min' => __('Sila huraikan tujuan penggunaan sekurang-kurangnya 5 aksara.'),
        ]);

        $equipmentId = null;
        $equipmentQuantity = null;
        $equipmentLabel = '';

        if ($isEquipmentLoan && !empty($validated['equipment_id'])) {
            $equipment = Equipment::findOrFail($validated['equipment_id']);
            $requestedQty = (int) ($validated['equipment_quantity'] ?? 1);

            if ($requestedQty > $equipment->available_quantity) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'equipment_quantity' => "Kuantiti dipohon melebihi stok tersedia bagi {$equipment->name_en} ({$equipment->available_quantity} unit tersedia).",
                    ]);
            }

            $equipmentId = $equipment->id;
            $equipmentQuantity = $requestedQty;
            $equipmentLabel = " — {$equipment->name_en} ({$requestedQty} unit)";
        }

        $appointment = LabAppointment::create([
            'user_id' => Auth::id(),
            'coordinator_name' => self::DEFAULT_COORDINATOR['name'],
            'lab_name' => $validated['lab_name'],
            'equipment_id' => $equipmentId,
            'equipment_quantity' => $equipmentQuantity,
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'purpose' => trim($validated['purpose']),
            'status' => 'Menunggu Kelulusan',
        ]);

        return redirect()
            ->route('appointments.index')
            ->with(
                'success',
                "Borang temu janji ({$appointment->lab_name}{$equipmentLabel}) kepada {$appointment->coordinator_name} telah berjaya dihantar dan sedang menunggu kelulusan."
            );
    }

    public function destroy(LabAppointment $appointment): RedirectResponse
    {
        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        if ($appointment->status !== 'Menunggu Kelulusan') {
            return back()->with('error', 'Hanya permohonan berstatus Menunggu Kelulusan sahaja boleh dibatalkan.');
        }

        $labName = $appointment->lab_name;
        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('info', "Permohonan temu janji bagi {$labName} telah dibatalkan.");
    }
}
