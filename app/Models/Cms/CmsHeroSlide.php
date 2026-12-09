<?php

namespace App\Models\Cms;

class CmsHeroSlide extends CmsModel
{
    protected $table = 'cms_hero_slides';

    protected $fillable = [
        'title',
        'subtitle',
        'background_image',
        'background_style',
        'background_color',
        'primary_button_text',
        'primary_button_url',
        'primary_button_new_tab',
        'secondary_button_text',
        'secondary_button_url',
        'secondary_button_new_tab',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'primary_button_new_tab' => 'boolean',
            'secondary_button_new_tab' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
