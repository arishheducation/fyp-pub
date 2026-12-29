<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = [
        'code',
        'name_en',
        'name_ms',
        'category_id',
        'total_quantity',
        'stock_quantity',
        'is_available',
        'status',
        'image',
        'spec',
        'usage_instructions',
        'tutorial_link',
        'location',
        'reading_time',
    ];

    protected function casts(): array
    {
        return [
            'total_quantity' => 'integer',
            'stock_quantity' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function tutorial(): HasOne
    {
        return $this->hasOne(Tutorial::class, 'equipment_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'equipment_id');
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'equipment_id')->whereIn('status', ['Approved', 'Overdue', 'pending_return', 'Pending Return']);
    }

    // Active borrowed quantity (Approved, Overdue, or pending_return loans)
    public function getActiveBorrowedQuantityAttribute(): int
    {
        return (int) $this->loans()->whereIn('status', ['Approved', 'Overdue', 'pending_return', 'Pending Return'])->sum('quantity');
    }

    // Dynamic Available Quantity: total_quantity - active_borrowed_quantity
    public function getAvailableQuantityAttribute(): int
    {
        $total = $this->total_quantity ?? $this->stock_quantity ?? 0;
        return max(0, $total - $this->active_borrowed_quantity);
    }

    // Ratio Display string: "[Available] / [Total] unit" (e.g. "3/15 unit")
    public function getQuantityRatioAttribute(): string
    {
        $total = $this->total_quantity ?? $this->stock_quantity ?? 0;
        return "{$this->available_quantity}/{$total} unit";
    }

    // Student Borrowing Eligibility: Status must be 'Available', is_available=true, and available_quantity > 0
    public function canBeBorrowed(): bool
    {
        return $this->status === 'Available' 
            && (bool)$this->is_available 
            && $this->available_quantity > 0;
    }

    // 2 rekod pinjaman aktif bagi alatan semasa disusun mengikut tarikh jangka hantar terawal
    public function getUpcomingReturnsAttribute()
    {
        return $this->loans()
            ->whereIn('status', ['Approved', 'Overdue', 'Dipinjam', 'borrowed', 'active'])
            ->orderBy('return_date', 'asc')
            ->take(2)
            ->get();
    }

    public function isAvailable(): bool
    {
        return $this->canBeBorrowed();
    }

    // Status Badge metadata for Blade views
    public function getStatusBadgeAttribute(): array
    {
        if ($this->status === 'Available' && $this->is_available) {
            return [
                'label' => 'Available',
                'class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                'dot' => '#10B981',
            ];
        }

        return [
            'label' => 'Not Available',
            'class' => 'bg-rose-50 text-rose-700 border border-rose-200',
            'dot' => '#EF4444',
        ];
    }

    /**
     * Slug alatan berasaskan fail imej atau nama alatan
     */
    public function getSlugAttribute(): string
    {
        $baseFilename = $this->image ? pathinfo($this->image, PATHINFO_FILENAME) : null;
        return $baseFilename ?: \Illuminate\Support\Str::slug($this->name_en);
    }

    /**
     * Laluan fail video tempatan alatan dalam public/videos/equipments/{slug}.mp4
     */
    public function getLocalVideoUrlAttribute(): string
    {
        foreach (['mp4', 'webm', 'ogg', 'mov'] as $ext) {
            $path = "videos/equipments/{$this->slug}.{$ext}";
            if (file_exists(public_path($path))) {
                return "/{$path}";
            }
        }
        return "/videos/equipments/{$this->slug}.mp4";
    }

    /**
     * Semak kewujudan fail video tempatan
     */
    public function hasLocalVideo(): bool
    {
        foreach (['mp4', 'webm', 'ogg', 'mov'] as $ext) {
            $path = "videos/equipments/{$this->slug}.{$ext}";
            if (file_exists(public_path($path))) {
                return true;
            }
        }
        if (getenv('VERCEL') ?: ($_ENV['VERCEL'] ?? false)) {
            return !in_array($this->slug, ['ammeter', 'voltmeter'], true);
        }
        return false;
    }

    /**
     * Ekstrak YouTube ID daripada tutorial_link jika ada
     */
    public function getYoutubeVideoIdAttribute(): ?string
    {
        if (!$this->tutorial_link) {
            return null;
        }
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->tutorial_link, $matches)) {
            return $matches[1];
        }
        return null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $id = $this->youtube_video_id;
        return $id ? "https://www.youtube-nocookie.com/embed/{$id}?autoplay=1" : null;
    }

    /**
     * Semak sama ada alatan mempunyai gambar sebenar (bukan fail hilang atau templat placeholder 800x600).
     */
    public function hasRealImage(): bool
    {
        if (empty($this->image)) {
            return false;
        }

        $fullPath = public_path(ltrim($this->image, '/'));
        if (!is_file($fullPath)) {
            if (getenv('VERCEL') ?: ($_ENV['VERCEL'] ?? false)) {
                return in_array($this->slug, [
                    'micrometer', 'vernier', 'triple-beam-balance', 'analytical-balance',
                    'digital-stopwatch', 'analog-stopwatch', 'ticker-timer', 'dynamics-track',
                    'dynamics-trolley', 'spring-balance', 'slotted-weights', 'weight-hanger',
                    'pulley', 'pendulum-bob', 'oscilloscope', 'function-generator',
                    'ammeter', 'voltmeter', 'rheostat', 'crocodile-clips',
                    'optical-bench', 'ray-box', 'glass-prism', 'lab-thermometer',
                    'digital-thermometer', 'bunsen-burner', 'plotting-compass', 'geiger-counter',
                ], true);
            }

            return false;
        }

        $fileSize = @filesize($fullPath);
        if (!$fileSize || $fileSize <= 0) {
            return false;
        }

        $info = @getimagesize($fullPath);
        if (!$info) {
            return false;
        }

        // Kesan templat placeholder automatik sistem (800x600, <85KB, bar header biru gelap di penjuru atas)
        if ($info[0] === 800 && $info[1] === 600 && $fileSize < 85000 && $info[2] === IMAGETYPE_JPEG && function_exists('imagecreatefromjpeg')) {
            $im = @imagecreatefromjpeg($fullPath);
            if ($im) {
                $rgb = imagecolorat($im, 10, 10);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                if ($r < 30 && $g < 35 && $b < 60) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Accessor boolean has_real_image
     */
    public function getHasRealImageAttribute(): bool
    {
        return $this->hasRealImage();
    }

    /**
     * Dapatkan senarai ID alatan yang mempunyai gambar fizikal sebenar.
     */
    public static function realImageIds(): array
    {
        return static::select(['id', 'image'])
            ->get()
            ->filter(fn (self $equipment) => $equipment->hasRealImage())
            ->pluck('id')
            ->values()
            ->all();
    }

    /**
     * Dapatkan senarai 4 imej tempatan alatan:
     * {slug}-1.jpg, {slug}-2.jpg, {slug}-3.jpg, {slug}-4.jpg
     * Jika fail tertentu belum wujud, gunakan imej alatan sedia ada.
     */
    public function getGalleryImagesAttribute(): array
    {
        $baseFilename = $this->image ? pathinfo($this->image, PATHINFO_FILENAME) : null;
        $slug = $baseFilename ?: \Illuminate\Support\Str::slug($this->name_en);
        $fallback = $this->image ?: '/images/equipments/micrometer.jpg';

        $images = [];
        for ($i = 1; $i <= 4; $i++) {
            $matched = null;
            foreach (['jpg', 'png', 'jpeg', 'webp'] as $ext) {
                $path = "images/equipments/{$slug}-{$i}.{$ext}";
                if (file_exists(public_path($path))) {
                    $matched = "/{$path}";
                    break;
                }
            }
            $images[] = $matched ?: $fallback;
        }

        return $images;
    }

    // Compatibility Accessors
    public function getNameAttribute(): string
    {
        return $this->name_en;
    }

    public function getMalayNameAttribute(): string
    {
        return $this->name_ms;
    }

    public function getInventoryCodeAttribute(): string
    {
        return $this->code;
    }

    public function getQuantityTotalAttribute(): int
    {
        return $this->total_quantity ?? $this->stock_quantity ?? 1;
    }
}
