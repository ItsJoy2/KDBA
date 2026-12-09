<?php

namespace App\Models\Cms;

class CmsFooterSetting extends CmsModel
{
    protected $table = 'cms_footer_settings';

    protected $fillable = [
        'association_name',
        'description',
        'logo',
        'address',
        'phone',
        'email',
        'copyright_text',
        'map_embed_url',
        'show_social_links',
        'show_quick_links',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_social_links' => 'boolean',
            'show_quick_links' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
