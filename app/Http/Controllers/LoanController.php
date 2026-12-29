<?php

namespace App\Http\Controllers;

use App\Models\CreditPenalty;
use App\Models\Equipment;
use App\Models\LabAppointment;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $status = $request->query('status');
        $search = $request->query('q');

        $query = Loan::with(['equipment.category', 'approver', 'user'])
            ->where('user_id', $user->id);

        if ($search) {
            $query->whereHas('equipment', function ($eq) use ($search) {
                $eq->where('name_en', 'like', "%{$search}%")
                   ->orWhere('name_ms', 'like', "%{$search}%")
                   ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($status && in_array($status, ['Pending', 'Approved', 'Rejected', 'Returned', 'Overdue', 'pending_return'])) {
            $query->where('status', $status);
        }

        // Summary metric counts for this student
        $activeCount = Loan::where('user_id', $user->id)->whereIn('status', ['Approved', 'pending_return'])->count();
        $dueSoonCount = Loan::where('user_id', $user->id)
            ->where('status', 'Approved')
            ->where('return_date', '<=', Carbon::now()->addDays(2))
            ->count();
        $returnedCount = Loan::where('user_id', $user->id)->where('status', 'Returned')->count();
        $overdueCount = Loan::where('user_id', $user->id)->where('status', 'Overdue')->count();
        $pendingCount = Loan::where('user_id', $user->id)->where('status', 'Pending')->count();
        $pendingReturnCount = Loan::where('user_id', $user->id)->where('status', 'pending_return')->count();

        $loans = $query->latest('loan_date')->paginate(10)->withQueryString();

        // Credit Penalties history
        $penalties = $user->creditPenalties()->latest()->get();

        // Synced Student Lab Appointment Form Requests
        $labAppointments = LabAppointment::with('equipment')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('loans.index', compact(
            'loans',
            'activeCount',
            'dueSoonCount',
            'returnedCount',
            'overdueCount',
            'pendingCount',
            'pendingReturnCount',
            'status',
            'search',
            'user',
            'penalties',
            'labAppointments'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'equipment_id' => ['required', 'exists:equipments,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:5'],
            'loan_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();

        // Check if student's credit score is too low (< 50)
        if ($user->credit_score < 50) {
            return back()->with('error', 'Permohonan disekat: Kredit skor anda di bawah 50%. Sila berhubung dengan penyelaras makmal.');
        }

        $equipment = Equipment::findOrFail($request->equipment_id);

        if (!$equipment->canBeBorrowed()) {
            if ($equipment->status === 'Not Available' || !$equipment->is_available) {
                return back()->with('error', 'Peralatan ini berstatus "Not Available" (disekat/penyelenggaraan) dan tidak boleh dipinjam pada masa ini.');
            }
            if ($equipment->available_quantity <= 0) {
                return back()->with('error', 'Baki stok peralatan ini telah habis dipinjam oleh pelajar lain.');
            }
            return back()->with('error', 'Peralatan ini tidak sedia untuk dipinjam.');
        }

        if ($request->quantity > $equipment->available_quantity) {
            return back()->with('error', "Kuantiti dipohon ({$request->quantity} unit) melebihi baki unit sedia ada ({$equipment->available_quantity} unit).");
        }

        $loan = Loan::create([
            'user_id' => $user->id,
            'equipment_id' => $equipment->id,
            'quantity' => $request->quantity,
            'loan_date' => $request->loan_date,
            'return_date' => $request->return_date,
            'actual_return_date' => null,
            'approved_by' => null,
            'status' => 'Pending',
            'purpose' => $request->purpose,
            'notes' => $request->notes,
        ]);

        $reqId = 'REQ-' . str_pad($loan->id + 3040, 4, '0', STR_PAD_LEFT);

        return redirect()->route('loans.index')->with('success', "Permohonan pinjaman {$reqId} untuk {$equipment->name_en} telah dihantar dan sedang menunggu kelulusan pentadbir.");
    }

    public function returnEquipment(Request $request, int $id): RedirectResponse
    {
        $loan = Loan::with('equipment')->findOrFail($id);

        if ($loan->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $loan->update([
            'status' => 'pending_return',
        ]);

        return back()->with('info', "Permohonan pemulangan telah dihantar. Sila serahkan alatan {$loan->equipment->name_en} secara fizikal di kaunter makmal untuk semakan staf.");
    }

    /**
     * Memproses bayaran denda untuk memulihkan skor kredit pelajar kembali kepada 100%.
     * Formula: RM10 bagi setiap 10% kredit skor yang hilang.
     */
    public function payPenaltyFine(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        $currentScore = $user->credit_score ?? 100;

        if ($currentScore >= 100) {
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Skor kredit anda sudah berada pada tahap maksimum (100%). Tiada bayaran denda diperlukan.',
                    'new_score' => 100,
                    'points_restored' => 0,
                    'fine_amount' => 0,
                ]);
            }
            return back()->with('info', 'Skor kredit anda sudah 100%. Tiada bayaran denda diperlukan.');
        }

        // Kiraan mata hilang & caj denda: RM10 per 10% mata yang hilang
        $lostPoints = max(0, 100 - $currentScore);
        $fineAmount = intval(ceil($lostPoints / 10) * 10);

        // Kemas kini rekod skor kredit pelajar dalam pangkalan data terus kembali kepada 100%
        $user->update([
            'credit_score' => 100,
        ]);

        $paymentMethod = $request->input('payment_method', 'Online Banking (FPX)');
        $paymentChannel = $request->input('payment_channel', 'Maybank2u');

        // Tambah rekod baharu dalam senarai Log Pemotongan / Transaksi
        $penalty = CreditPenalty::create([
            'user_id' => $user->id,
            'loan_id' => null,
            'points_deducted' => -$lostPoints,
            'reason' => "Pemulihan Skor Kredit (Bayaran Denda RM {$fineAmount})",
        ]);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pembayaran Berjaya Disahkan! Skor kredit telah dipulihkan kepada 100% (Bayaran Denda RM {$fineAmount}).",
                'new_score' => 100,
                'points_restored' => $lostPoints,
                'fine_amount' => $fineAmount,
                'payment_method' => $paymentMethod,
                'payment_channel' => $paymentChannel,
                'credit_status' => $user->fresh()->credit_status,
                'new_log' => [
                    'id' => $penalty->id,
                    'reason' => $penalty->reason,
                    'points_deducted' => $penalty->points_deducted,
                    'points_display' => "+{$lostPoints} Mata Dipulihkan",
                    'date' => $penalty->created_at->format('d M Y, h:i A'),
                ],
            ]);
        }

        return back()->with('success', "Pembayaran Berjaya Disahkan! Skor kredit telah dipulihkan kepada 100% (Bayaran Denda RM {$fineAmount}).");
    }
}
