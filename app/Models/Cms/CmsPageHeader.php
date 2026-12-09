<?php

namespace App\Models\Cms;

class CmsPageHeader extends CmsModel
{
    protected $table = 'cms_page_headers';

    protected $fillable = [
        'page_key',
        'breadcrumb',
        'title',
        'subtitle',
        'background_image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
