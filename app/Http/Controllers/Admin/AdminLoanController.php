<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditPenalty;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminLoanController extends Controller
{
    public function index(Request $request): View
    {
        $pendingLoans = Loan::with(['user', 'equipment.category'])
            ->where('status', 'Pending')
            ->latest('loan_date')
            ->get();

        $pendingReturns = Loan::with(['user', 'equipment.category'])
            ->where('status', 'pending_return')
            ->latest('updated_at')
            ->get();

        $historyLoans = Loan::with(['user', 'equipment.category', 'approver'])
            ->whereIn('status', ['Approved', 'approved', 'Rejected', 'rejected', 'Returned', 'returned'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $pendingCount = $pendingLoans->count();
        $pendingReturnCount = $pendingReturns->count();
        $historyCount = $historyLoans->count();

        $approvedHistoryCount = $historyLoans->filter(fn (Loan $loan) => strtolower((string) $loan->status) === 'approved')->count();
        $rejectedHistoryCount = $historyLoans->filter(fn (Loan $loan) => strtolower((string) $loan->status) === 'rejected')->count();
        $returnedHistoryCount = $historyLoans->filter(fn (Loan $loan) => strtolower((string) $loan->status) === 'returned')->count();

        $requestedTab = (string) $request->query('tab', 'loans');
        $activeTab = in_array($requestedTab, ['loans', 'returns', 'history'], true) ? $requestedTab : 'loans';

        return view('admin.loans.index', compact(
            'pendingLoans',
            'pendingReturns',
            'historyLoans',
            'pendingCount',
            'pendingReturnCount',
            'historyCount',
            'approvedHistoryCount',
            'rejectedHistoryCount',
            'returnedHistoryCount',
            'activeTab'
        ));
    }

    public function approve(int $id): RedirectResponse
    {
        $loan = Loan::with('equipment')->findOrFail($id);
        
        $loan->update([
            'status' => 'Approved',
            'approved_by' => Auth::id(),
        ]);

        $reqId = 'REQ-' . str_pad($loan->id + 3040, 4, '0', STR_PAD_LEFT);

        return back()->with('success', "Permohonan pinjaman {$reqId} untuk {$loan->equipment->name_en} telah berjaya diluluskan!");
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $loan = Loan::with('equipment')->findOrFail($id);
        $reason = $request->input('rejection_reason', 'Stok diperlukan untuk kelas amali.');

        $loan->update([
            'status' => 'Rejected',
            'rejection_reason' => $reason,
            'approved_by' => Auth::id(),
        ]);

        $reqId = 'REQ-' . str_pad($loan->id + 3040, 4, '0', STR_PAD_LEFT);

        return back()->with('info', "Permohonan {$reqId} telah ditolak dengan catatan: \"{$reason}\"");
    }

    public function verifyReturn(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'condition' => ['required', 'string'],
            'penalty_points' => ['nullable', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'penalty_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $loan = Loan::with(['equipment', 'user'])->findOrFail($id);
        $condition = $request->condition;
        
        // Kira mata penalti secara tepat mengikut spesifikasi keadaan alat atau input manual
        if (str_starts_with($condition, 'Nilai penalti manual')) {
            $penaltyPoints = max(0, (int) $request->input('penalty_points', 0));
        } elseif (str_starts_with($condition, 'Dalam keadaan baik')) {
            $penaltyPoints = 0;
        } elseif (str_starts_with($condition, 'Rosak & Boleh Dibaiki')) {
            $penaltyPoints = 15;
        } elseif (str_starts_with($condition, 'Rosak & Tidak boleh dibaiki')) {
            $penaltyPoints = 25;
        } elseif (str_starts_with($condition, 'Komponen') || str_contains($condition, 'Aksesori')) {
            $penaltyPoints = 10;
        } elseif (str_starts_with($condition, 'Hilang')) {
            $penaltyPoints = 30;
        } else {
            $penaltyPoints = max(0, (int) $request->input('penalty_points', 0));
        }

        $notes = $request->notes;
        $adminUser = Auth::user();

        DB::transaction(function () use ($loan, $condition, $penaltyPoints, $notes, $adminUser, $request) {
            // a. Kemas kini status rekod pinjaman kepada 'returned' (Selesai)
            $loan->update([
                'status' => 'Returned',
                'actual_return_date' => Carbon::now(),
                'return_condition' => $condition,
                'penalty_points' => $penaltyPoints,
                'notes' => $notes ? ($loan->notes ? $loan->notes . "\n[Pemeriksaan Staf]: " . $notes : $notes) : $loan->notes,
                'approved_by' => $adminUser->id,
            ]);

            // b. Potong skor kredit pelajar secara automatik jika ada mata penalti
            $student = $loan->user;
            if ($penaltyPoints > 0) {
                $student->credit_score = max(0, $student->credit_score - $penaltyPoints);
                $student->save();

                // c. Catat rekod transaksi penalti ke dalam sejarah/log kredit pelajar
                $reason = str_starts_with($condition, 'Nilai penalti manual')
                    ? ($request->penalty_reason ?: 'Penalti Manual Staf')
                    : $condition;

                CreditPenalty::create([
                    'user_id' => $student->id,
                    'loan_id' => $loan->id,
                    'points_deducted' => $penaltyPoints,
                    'reason' => "Penalti Pemulangan: {$reason} - {$loan->equipment->name_en} (Disahkan oleh {$adminUser->name})",
                ]);
            }

            // d. Kemas kini baki stok inventori alatan:
            // HANYA tambah semula baki unit tersedia (+1) jika alatan disahkan pilihan 1 ("Dalam keadaan baik & berfungsi").
            // Jika pilihan 2-6 (rosak/hilang/manual), tolak total_quantity supaya baki unit boleh pinjam tidak bertambah.
            $isGoodCondition = str_starts_with($condition, 'Dalam keadaan baik');
            if (!$isGoodCondition) {
                $equipment = $loan->equipment;
                $equipment->decrement('total_quantity', $loan->quantity);
                if ($equipment->stock_quantity >= $loan->quantity) {
                    $equipment->decrement('stock_quantity', $loan->quantity);
                }
                $equipment->refresh();
                if ($equipment->available_quantity <= 0 || $equipment->total_quantity <= 0) {
                    $equipment->update([
                        'status' => 'Not Available',
                        'is_available' => false,
                    ]);
                }
            }
        });

        $reqId = 'REQ-' . str_pad($loan->id + 3040, 4, '0', STR_PAD_LEFT);
        $msg = "Pemulangan {$reqId} ({$loan->equipment->name_en}) berjaya disahkan. Keadaan: \"{$condition}\".";
        if ($penaltyPoints > 0) {
            $msg .= " Penalti -{$penaltyPoints} mata ditolak daripada akaun {$loan->user->name}.";
        }

        return back()->with('success', $msg);
    }

    public function sendOverdueReminder(Request $request, int $id)
    {
        $loan = Loan::with(['equipment', 'user'])->findOrFail($id);
        $daysOverdue = max(1, (int) $loan->return_date->diffInDays(now()));
        $equipmentName = $loan->equipment->name_en;
        $student = $loan->user;

        $message = "Peringatan Makmal Fizik FSM UPSI: Anda telah lewat {$daysOverdue} hari memulangkan {$equipmentName}. Sila pulangkan ke kaunter makmal dengan segera untuk mengelakkan pemotongan skor kredit.";

        // Catat rekod peringatan ke dalam sejarah/nota pinjaman
        $timestamp = Carbon::now()->format('d/m/Y h:i A');
        $reminderLog = "[Notifikasi Amaran Kelewatan - {$timestamp}]: {$message}";
        $loan->notes = $loan->notes ? $loan->notes . "\n" . $reminderLog : $reminderLog;
        $loan->save();

        $toastMsg = "Notifikasi amaran kelewatan berjaya dihantar kepada pelajar.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $toastMsg,
                'student' => $student->name,
                'days_overdue' => $daysOverdue,
                'generated_message' => $message,
            ]);
        }

        return back()->with('success', $toastMsg);
    }
}
