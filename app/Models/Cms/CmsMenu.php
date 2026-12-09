<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsMenu extends CmsModel
{
    protected $table = 'cms_menus';

    protected $fillable = [
        'label',
        'route_name',
        'url',
        'parent_menu_id',
        'sort_order',
        'is_visible',
        'is_active',
        'open_in_new_tab',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'is_active' => 'boolean',
            'open_in_new_tab' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_menu_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_menu_id')
            ->orderBy('sort_order');
    }

    public function scopeVisible($query)
    {
        return $query->where('is_active', true)
            ->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')
            ->orderBy('id');
    }
}
