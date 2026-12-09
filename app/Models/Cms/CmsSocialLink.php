<?php

namespace App\Models\Cms;

class CmsSocialLink extends CmsModel
{
    protected $table = 'cms_social_links';

    protected $fillable = [
        'platform',
        'label',
        'url',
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
