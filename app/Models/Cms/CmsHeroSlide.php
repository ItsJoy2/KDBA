<?php

namespace App\Models\Cms;

use Illuminate\Support\Facades\Storage;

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

    /**
     * Public URL of the uploaded media.
     */
    public function getMediaUrlAttribute(): ?string
    {
        return $this->background_image
            ? asset('storage/' . $this->background_image)
            : null;
    }

    public function getMediaTypeAttribute(): ?string
    {
        if (!$this->background_image) {
            return null;
        }

        $ext = strtolower(pathinfo($this->background_image, PATHINFO_EXTENSION));

        if (in_array($ext, ['webm', 'weba', 'mp4', 'm4v', 'ogg', 'ogv', 'mov', 'qt'], true)) {
            return 'video';
        }

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg'], true)) {
            return 'image';
        }

        // Unknown extension: fall back to the real MIME type
        try {
            $mime = Storage::disk('public')->mimeType($this->background_image);
        } catch (\Throwable $e) {
            return null;
        }

        return match (true) {
            str_starts_with((string) $mime, 'video/') => 'video',
            str_starts_with((string) $mime, 'image/') => 'image',
            default => null,
        };
    }

    public function getVideoMimeAttribute(): string
    {
        $ext = strtolower(pathinfo((string) $this->background_image, PATHINFO_EXTENSION));

        return match ($ext) {
            'webm', 'weba' => 'video/webm',
            'ogg', 'ogv' => 'video/ogg',
            'mov', 'qt' => 'video/quicktime',
            default => 'video/mp4',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}