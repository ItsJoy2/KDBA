<?php

namespace App\Models\Cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CmsLeadershipMessage extends CmsModel
{
    protected $table = 'cms_leadership_messages';

    protected $fillable = [
        'user_id',
        'position',
        'person_name',
        'photo',
        'designation',
        'title',
        'message',
        'effective_from',
        'effective_until',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePresident(Builder $query): Builder
    {
        return $query->where('position', 'president');
    }

    public function scopeGeneralSecretary(Builder $query): Builder
    {
        return $query->where('position', 'general_secretary');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('effective_from')
            ->orderByDesc('id');
    }
    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        if (!Storage::disk('public')->exists($this->photo)) {
            return null;
        }

        return Storage::disk('public')->url($this->photo);
    }
}
