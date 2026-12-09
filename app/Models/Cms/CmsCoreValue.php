<?php

namespace App\Models\Cms;

class CmsCoreValue extends CmsModel
{
    protected $table = 'cms_core_values';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'icon',
        'image',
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
}
