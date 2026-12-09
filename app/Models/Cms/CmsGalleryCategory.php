<?php

namespace App\Models\Cms;

use App\Models\Cms\CmsGalleryItem;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsGalleryCategory extends CmsModel
{
    protected $table = 'cms_gallery_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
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

    public function items(): HasMany
    {
        return $this->hasMany(
            CmsGalleryItem::class,
            'category_id'
        );
    }
}
