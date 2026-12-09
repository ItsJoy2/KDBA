<?php

namespace App\Models\Cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsNotice extends CmsModel
{
    protected $table = 'cms_notices';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'attachment_path',
        'attachment_name',
        'published_at',
        'expires_at',
        'is_pinned',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'expires_at' => 'date',
            'is_pinned' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished($query)
    {
        return $query
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', today())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', today());
            });
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }
}
