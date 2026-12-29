<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditPenalty extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'loan_id',
        'points_deducted',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'points_deducted' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }
}
