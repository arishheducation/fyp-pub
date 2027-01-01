<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'matric_no',
        'email',
        'password',
        'role',
        'position',
        'status',
        'credit_score',
        'department',
        'faculty',
        'profile_photo',
        'phone',
        'locale',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'credit_score' => 'integer',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'user_id');
    }

    public function labAppointments(): HasMany
    {
        return $this->hasMany(LabAppointment::class, 'user_id');
    }

    public function approvedLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'approved_by');
    }

    public function creditPenalties(): HasMany
    {
        return $this->hasMany(CreditPenalty::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    // Matric no column with fallback to username for legacy records
    public function getMatricNoAttribute(?string $value = null): string
    {
        return $value ?: (string) ($this->attributes['username'] ?? '');
    }

    /**
     * Resolve a verified static asset URL or external URL for the user's avatar.
     * Returns null when the file is missing on disk so views fall back cleanly to initials/default avatar.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        $photo = trim((string) ($this->attributes['profile_photo'] ?? ''));
        if ($photo === '') {
            return null;
        }

        if (preg_match('#^(https?://|data:image/)#i', $photo)) {
            return $photo;
        }

        $relative = ltrim($photo, '/');
        if (str_starts_with($relative, 'storage/') || !is_file(public_path($relative))) {
            return null;
        }

        return asset($relative);
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        $initials = '';
        foreach ($parts as $part) {
            if (!empty($part) && !in_array(strtolower($part), ['dr.', 'dr', 'bin', 'binti', 'en.', 'pn.'])) {
                $initials .= strtoupper($part[0]);
                if (strlen($initials) >= 2) break;
            }
        }
        return $initials ?: strtoupper(substr($this->name, 0, 2));
    }

    public function getCreditStatusAttribute(): array
    {
        $score = $this->credit_score ?? 100;
        if ($score >= 90) {
            return [
                'label' => __('Cemerlang / Berdisiplin'),
                'color' => 'emerald',
                'hex' => '#10B981',
                'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ];
        } elseif ($score >= 70) {
            return [
                'label' => __('Amaran'),
                'color' => 'amber',
                'hex' => '#F59E0B',
                'bg' => 'bg-amber-50 text-amber-700 border-amber-200',
            ];
        } else {
            return [
                'label' => __('Berisiko Tinggi'),
                'color' => 'rose',
                'hex' => '#EF4444',
                'bg' => 'bg-rose-50 text-rose-700 border-rose-200',
            ];
        }
    }
}
