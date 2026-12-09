<?php

namespace App\Models\Cms;

use App\Models\Cms\CmsEventRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsEvent extends CmsModel
{
    protected $table = 'cms_events';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'featured_image',
        'venue',
        'starts_at',
        'ends_at',
        'registration_enabled',
        'registration_fee',
        'registration_limit',
        'registration_deadline',
        'is_featured',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_fee' => 'decimal:2',
            'registration_deadline' => 'datetime',
            'registration_enabled' => 'boolean',
            'registration_limit' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            CmsEventCategory::class,
            'category_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(
            CmsEventRegistration::class,
            'event_id'
        );
    }

    public function scopePublished($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now())
            ->orderBy('starts_at');
    }
    public function scopeUpcomingOrOngoing($query)
    {
        return $query->whereRaw('COALESCE(ends_at, starts_at) >= ?', [now()]);
    }

    public function scopePast($query)
    {
        return $query->whereRaw('COALESCE(ends_at, starts_at) < ?', [now()]);
    }

    public function isPast(): bool
    {
        return ($this->ends_at ?? $this->starts_at)->isPast();
    }

    /** withCount('registrations') load thakte hobe */
    public function isRegistrationOpen(): bool
    {
        if (!$this->registration_enabled || $this->isPast()) {
            return false;
        }

        if ($this->registration_deadline && $this->registration_deadline->isPast()) {
            return false;
        }

        if ($this->registration_limit !== null
            && $this->registrations_count >= $this->registration_limit) {
            return false;
        }

        return true;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }

        if (str_starts_with($this->featured_image, 'http')) {
            return $this->featured_image;
        }

        return asset('storage/' . ltrim($this->featured_image, '/'));
    }
}
