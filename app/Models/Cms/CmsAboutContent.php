<?php

namespace App\Models\Cms;

class CmsAboutContent extends CmsModel
{
    protected $table = 'cms_about_contents';

    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'content',
        'short_description',
        'image',
        'cover_image',
        'mission',
        'vision',
        'excerpt_length',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'excerpt_length' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
