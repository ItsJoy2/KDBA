<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsAboutContent;
use App\Models\Cms\CmsArticle;
use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsGalleryCategory;
use App\Models\Cms\CmsGalleryItem;
use App\Models\Cms\CmsHeroSlide;
use App\Models\Cms\CmsLeadershipMessage;
use App\Models\Cms\CmsNotice;
use App\Models\Cms\CommitteeTerm;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | Hero Slides
        |--------------------------------------------------------------------------
        | Load active slides in their configured display order.
        */

        $heroSlides = CmsHeroSlide::active()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(3)
            ->get();
        /*
        |--------------------------------------------------------------------------
        | About Contents
        |--------------------------------------------------------------------------
        */

        $aboutContents = CmsAboutContent::query()
            ->where('is_active', true)
            ->get()
            ->keyBy('section_key');

        /*
        |--------------------------------------------------------------------------
        | Latest Notices
        |--------------------------------------------------------------------------
        */

        $notices = CmsNotice::query()
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Upcoming Events
        |--------------------------------------------------------------------------
        */

        $events = CmsEvent::query()
            ->with('category')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('starts_at')
            ->limit(3)
            ->get();

            
            $articles = CmsArticle::query()
                ->with('author:id,full_name')
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get([
                    'id',
                    'author_id',
                    'title',
                    'slug',
                    'excerpt',
                    'featured_image',
                    'published_at',
                    'view_count',
                ]);

        /*
        |--------------------------------------------------------------------------
        | Current Committee
        |--------------------------------------------------------------------------
        */

        $currentCommittee = CommitteeTerm::query()
            ->where('is_current', true)
            ->where('is_active', true)
            ->with([
                'members' => function ($query) {
                    $query->with(['user', 'designation'])
                        ->orderBy('sort_order');
                },
            ])
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Leadership Messages
        |--------------------------------------------------------------------------
        | Get the latest effective active message for each designation.
        */

        $today = now()->toDateString();

        $leadershipMessages = CmsLeadershipMessage::query()
            ->where('is_active', true)
            ->whereIn('position', [
                'president',
                'general_secretary',
            ])
            ->where(function ($query) use ($today) {
                $query->whereNull('effective_from')
                    ->orWhereDate('effective_from', '<=', $today);
            })
            ->where(function ($query) use ($today) {
                $query->whereNull('effective_until')
                    ->orWhereDate('effective_until', '>=', $today);
            })
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get()
            ->unique('position')
            ->keyBy('position');

        /*
        |--------------------------------------------------------------------------
        | Gallery Categories
        |--------------------------------------------------------------------------
        | Sort categories by their latest active photo upload.
        */

        $galleryCategories = CmsGalleryCategory::query()
            ->where('is_active', true)
            ->whereHas('items', function ($query) {
                $query->where('is_active', true);
            })
            ->with([
                'items' => function ($query) {
                    $query->where('is_active', true)
                        ->with([
                            'photos' => function ($photoQuery) {
                                $photoQuery->where('is_active', true)
                                    ->orderByDesc('created_at');
                            },
                        ]);
                },
            ])
            ->get([
                'id',
                'name',
                'slug',
                'sort_order',
            ])
            ->map(function ($category) {
                $latestUpload = $category->items
                    ->flatMap(function ($item) {
                        return $item->photos->pluck('created_at');
                    })
                    ->filter()
                    ->max();

                $category->latest_photo_upload_at = $latestUpload;

                return $category;
            })
            ->sortByDesc('latest_photo_upload_at')
            ->values()
            ->take(4);

        /*
        |--------------------------------------------------------------------------
        | Latest Gallery Albums
        |--------------------------------------------------------------------------
        */

        $galleryItems = CmsGalleryItem::query()
            ->with([
                'category:id,name,slug',
                'photos' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('created_at')
                        ->orderBy('id');
                },
            ])
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(9)
            ->get();

        $galleryPhotos = $galleryItems
            ->map(function ($item) {
                $images = [];

                // Cover image
                if (!empty($item->cover_image)) {
                    $images[] = Storage::disk('public')->url(
                        $item->cover_image
                    );
                }

                // Album photos
                foreach ($item->photos as $photo) {
                    if (!empty($photo->image_path)) {
                        $images[] = Storage::disk('public')->url(
                            $photo->image_path
                        );
                    }
                }

                return [
                    'images' => array_values(array_unique($images)),
                    'cat' => $item->category?->slug ?? '',
                    'label' => $item->category?->name ?? '',
                    'title' => $item->title,
                    'date' => $item->event_date
                        ? $item->event_date->format('d M Y')
                        : null,
                ];
            })
            ->filter(fn ($item) => !empty($item['images']))
            ->values();

        return view('cms.pages.home', compact(
            'heroSlides',
            'aboutContents',
            'notices',
            'events',
            'articles',
            'currentCommittee',
            'leadershipMessages',
            'galleryCategories',
            'galleryPhotos'
        ));
    }
}
