<?php

namespace App\Models\Cms;

use App\Models\Cms\CmsEvent;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsEventCategory extends CmsModel
{
    protected $table = 'cms_event_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(
            CmsEvent::class,
            'category_id'
        );
    }
}
