<?php

namespace App\Models\Cms;

use App\Models\Cms\CmsGalleryPhoto;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsGalleryItem extends CmsModel
{
    protected $table = 'cms_gallery_items';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'event_date',
        'cover_image',
        'sort_order',
        'is_featured',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            CmsGalleryCategory::class,
            'category_id'
        );
    }

    public function photos(): HasMany
    {
        return $this->hasMany(
            CmsGalleryPhoto::class,
            'gallery_item_id'
        )->orderBy('sort_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
