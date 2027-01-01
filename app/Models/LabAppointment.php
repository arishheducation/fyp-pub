<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'coordinator_name',
        'lab_name',
        'equipment_id',
        'equipment_quantity',
        'appointment_date',
        'start_time',
        'end_time',
        'purpose',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'equipment_quantity' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    public function getTimeSlotAttribute(): string
    {
        return "{$this->start_time} – {$this->end_time}";
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'Diluluskan' => [
                'label' => __('Diluluskan'),
                'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                'dot' => 'bg-emerald-500',
            ],
            'Ditolak' => [
                'label' => __('Ditolak'),
                'class' => 'bg-rose-50 text-rose-700 border border-rose-200',
                'dot' => 'bg-rose-500',
            ],
            default => [
                'label' => __('Menunggu Kelulusan'),
                'class' => 'bg-amber-50 text-amber-700 border border-amber-200',
                'dot' => 'bg-amber-500',
            ],
        };
    }
}
