<?php

namespace App\Models\Cms;

class CmsStatistic extends CmsModel
{
    protected $table = 'cms_statistics';

    protected $fillable = [
        'label',
        'value',
        'suffix',
        'icon',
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
