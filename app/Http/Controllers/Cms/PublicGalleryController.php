<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsGalleryCategory;
use App\Models\Cms\CmsGalleryItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicGalleryController extends Controller
{
    public function index(): View
    {
        // Latest uploaded photos determine category priority.
        $categories = CmsGalleryCategory::query()
            ->where('is_active', true)
            ->whereHas('items', function ($query) {
                $query->where('is_active', true);
            })
            ->withMax([
                'items as latest_photo_upload_at' => function ($query) {
                    $query->where('is_active', true)
                        ->whereHas('photos', function ($photoQuery) {
                            $photoQuery->where('is_active', true);
                        });
                },
            ], 'updated_at')
            ->get([
                'id',
                'name',
                'slug',
                'sort_order',
            ]);

        // Calculate the latest actual photo upload per category.
        $latestUploads = CmsGalleryItem::query()
            ->join(
                'cms_gallery_photos',
                'cms_gallery_items.id',
                '=',
                'cms_gallery_photos.gallery_item_id'
            )
            ->where('cms_gallery_items.is_active', true)
            ->where('cms_gallery_photos.is_active', true)
            ->selectRaw(
                'cms_gallery_items.category_id, MAX(cms_gallery_photos.created_at) as latest_upload'
            )
            ->groupBy('cms_gallery_items.category_id')
            ->pluck('latest_upload', 'category_id');

        $categories = $categories
            ->sortByDesc(function ($category) use ($latestUploads) {
                return $latestUploads[$category->id] ?? null;
            })
            ->values();

        // Optional category filter.
        $selectedCategory = request()->query('category');

        $galleryQuery = CmsGalleryItem::query()
            ->with([
                'category:id,name,slug',
                'photos' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('created_at')
                        ->orderBy('id');
                },
            ])
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            });

        if ($selectedCategory) {
            $galleryQuery->whereHas('category', function ($query) use ($selectedCategory) {
                $query->where('slug', $selectedCategory)
                    ->where('is_active', true);
            });
        }

        // Paginate albums instead of loading everything.
        $items = $galleryQuery
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        // Transform current page albums for the frontend.
        $photos = $items->through(function ($item) {

            $images = [];

            if ($item->cover_image) {
                $images[] = Storage::disk('public')
                    ->url($item->cover_image);
            }

            foreach ($item->photos as $photo) {
                if ($photo->image_path) {
                    $images[] = Storage::disk('public')
                        ->url($photo->image_path);
                }
            }

            return [
                'images' => array_values(array_unique($images)),
                'cat' => $item->category->slug,
                'label' => $item->category->name,
                'title' => $item->title,
                'date' => $item->event_date?->format('d M Y'),
            ];

        });

        // Count all active photos, including cover images.
        $totalPhotos = CmsGalleryItem::query()
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->withCount([
                'photos' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->get()
            ->sum(function ($item) {
                return $item->photos_count + ($item->cover_image ? 1 : 0);
            });

        return view('cms.pages.gallery', compact(
            'photos',
            'categories',
            'totalPhotos',
            'selectedCategory'
        ));
    }
}
