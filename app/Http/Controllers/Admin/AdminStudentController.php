<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditPenalty;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');

        $query = User::where('role', 'student')
            ->with(['loans.equipment', 'creditPenalties'])
            ->withCount(['loans as total_loans_count', 'loans as active_loans_count' => function ($q) {
                $q->whereIn('status', ['Approved', 'Overdue']);
            }]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('credit_score', 'asc')->paginate(12)->withQueryString();

        return view('admin.students.index', compact('students', 'search'));
    }

    public function deductCredit(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'points' => ['required', 'integer', 'min:1', 'max:50'],
            'reason' => ['required', 'string', 'max:255'],
            'loan_id' => ['nullable', 'exists:loans,id'],
        ]);

        $student = User::where('role', 'student')->findOrFail($id);
        $points = (int) $request->points;
        $reason = $request->reason;

        $student->credit_score = max(0, $student->credit_score - $points);
        $student->save();

        CreditPenalty::create([
            'user_id' => $student->id,
            'loan_id' => $request->loan_id,
            'points_deducted' => $points,
            'reason' => $reason,
        ]);

        return back()->with('warning', "Penalti {$points} mata telah ditolak daripada {$student->name}. Kredit baharu: {$student->credit_score}%");
    }

    public function resetCredit(int $id): RedirectResponse
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $student->update(['credit_score' => 100]);

        return back()->with('success', "Kredit skor bagi {$student->name} telah dipulihkan kepada 100%.");
    }
}
