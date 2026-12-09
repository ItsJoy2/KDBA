<?php

namespace App\Models\Cms;

class CmsEmergencyContact extends CmsModel
{
    protected $table = 'cms_emergency_contacts';

    protected $fillable = [
        'title',
        'contact_number',
        'alternative_number',
        'description',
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
