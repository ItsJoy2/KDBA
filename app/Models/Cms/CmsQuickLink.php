<?php

namespace App\Models\Cms;

class CmsQuickLink extends CmsModel
{
    protected $table = 'cms_quick_links';

    protected $fillable = [
        'label',
        'route_name',
        'url',
        'open_in_new_tab',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'open_in_new_tab' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
