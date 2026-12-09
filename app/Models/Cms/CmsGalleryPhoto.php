<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsGalleryPhoto extends CmsModel
{
    protected $table = 'cms_gallery_photos';

    protected $fillable = [
        'gallery_item_id',
        'image_path',
        'alt_text',
        'caption',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery_item_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function galleryItem(): BelongsTo
    {
        return $this->belongsTo(
            CmsGalleryItem::class,
            'gallery_item_id'
        );
    }
}
