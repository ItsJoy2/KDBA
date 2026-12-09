<?php

namespace App\Models\Cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsLeadershipMessage extends CmsModel
{
    protected $table = 'cms_leadership_messages';

    protected $fillable = [
        'position',
        'person_name',
        'designation',
        'photo',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePresident($query)
    {
        return $query->where('position', 'president');
    }

    public function scopeGeneralSecretary($query)
    {
        return $query->where('position', 'general_secretary');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderByDesc('effective_from')
            ->orderByDesc('id');
    }
}
