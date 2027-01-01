<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'equipment_id',
        'quantity',
        'status',
        'return_condition',
        'penalty_points',
        'loan_date',
        'return_date',
        'actual_return_date',
        'approved_by',
        'rejection_reason',
        'purpose',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'loan_date' => 'datetime',
            'return_date' => 'datetime',
            'actual_return_date' => 'datetime',
            'quantity' => 'integer',
            'penalty_points' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creditPenalties(): HasMany
    {
        return $this->hasMany(CreditPenalty::class, 'loan_id');
    }

    public function isOverdue(): bool
    {
        if (in_array($this->status, ['Returned', 'Rejected', 'pending_return', 'Pending Return'])) {
            return false;
        }
        if ($this->status === 'Overdue') {
            return true;
        }
        return $this->return_date ? $this->return_date->isPast() : false;
    }

    public function isDueSoon(): bool
    {
        if (in_array($this->status, ['Returned', 'Rejected', 'Pending', 'pending_return', 'Pending Return']) || $this->isOverdue()) {
            return false;
        }
        return $this->return_date ? $this->return_date->diffInDays(now(), false) >= -2 : false;
    }

    public function getStatusBadgeAttribute(): array
    {
        switch ($this->status) {
            case 'pending_return':
            case 'Pending Return':
                return [
                    'label' => __('Menunggu Pengesahan Pentadbir'),
                    'class' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
                    'dot' => '#6366F1',
                ];
            case 'Approved':
                return [
                    'label' => __('Dalam Pinjaman'),
                    'class' => 'bg-[#FF6B4A]/10 text-[#FF6B4A] border border-[#FF6B4A]/20',
                    'dot' => '#FF6B4A',
                ];
            case 'Returned':
                return [
                    'label' => __('Dipulangkan'),
                    'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                    'dot' => '#10B981',
                ];
            case 'Overdue':
                return [
                    'label' => __('Lewat (Overdue)'),
                    'class' => 'bg-rose-50 text-rose-700 border border-rose-200',
                    'dot' => '#EF4444',
                ];
            case 'Rejected':
                return [
                    'label' => __('Ditolak'),
                    'class' => 'bg-slate-100 text-slate-700 border border-slate-200',
                    'dot' => '#64748B',
                ];
            case 'Pending':
            default:
                return [
                    'label' => __('Menunggu Kelulusan'),
                    'class' => 'bg-amber-50 text-amber-700 border border-amber-200',
                    'dot' => '#F59E0B',
                ];
        }
    }
}
