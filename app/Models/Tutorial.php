<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tutorial extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'title',
        'subtitle',
        'description',
        'content_main_function',
        'content_specifications',
        'content_usage',
        'image',
        'read_duration',
        'difficulty_level',
    ];

    protected function casts(): array
    {
        return [
            'content_main_function' => 'array',
            'content_specifications' => 'array',
            'content_usage' => 'array',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }
}
