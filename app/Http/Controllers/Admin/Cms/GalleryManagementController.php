<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsGalleryCategoryRequest;
use App\Http\Requests\Cms\CmsGalleryItemRequest;
use App\Models\Cms\CmsGalleryCategory;
use App\Models\Cms\CmsGalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class GalleryManagementController extends Controller
{


    public function index(Request $request): View
    {
        $items = CmsGalleryItem::query()
            ->with('category')
            ->withCount('photos')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->string('search')->toString());

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->has('status') && $request->input('status') !== '', function ($query) use ($request) {
                $query->where('is_active', $request->input('status') === '1');
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = CmsGalleryCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.cms.gallery.index', compact(
            'items',
            'categories'
        ));
    }

    /**
     * Show gallery item creation form.
     */
    public function create(): View
    {
        return view('admin.cms.gallery.create', [
            'categories' => $this->activeCategories(),
        ]);
    }

    /**
     * Store a new gallery item.
     */
    public function store(
        CmsGalleryItemRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $newFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $data,
                &$newFiles
            ): void {
                $coverImage = null;

                if ($request->hasFile('cover_image')) {
                    $coverImage = $request->file('cover_image')
                        ->store('cms/gallery/covers', 'public');

                    $newFiles[] = $coverImage;
                }

                $item = CmsGalleryItem::create([
                    'category_id' => $data['category_id'] ?? null,
                    'title' => $data['title'],
                    'slug' => $data['slug'],
                    'description' => $data['description'] ?? null,
                    'event_date' => $data['event_date'] ?? null,
                    'cover_image' => $coverImage,
                    'sort_order' => $data['sort_order'] ?? 0,
                    'is_featured' => $data['is_featured'] ?? false,
                    'is_active' => $data['is_active'] ?? true,
                    'created_by' => $request->user()->id,
                ]);

                $this->storePhotos(
                    $request,
                    $item,
                    $newFiles
                );
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newFiles);

            throw $exception;
        }

        return redirect()
            ->route('admin.cms.gallery.items.index')
            ->with('success', 'Gallery item created successfully.');
    }

    /**
     * Show gallery item edit form.
     */
    public function edit(CmsGalleryItem $item): View
    {
        $item->load('photos');

        return view('admin.cms.gallery.edit', [
            'item' => $item,
            'categories' => $this->activeCategories(),
        ]);
    }

    /**
     * Update gallery item.
     */
    public function update(
        CmsGalleryItemRequest $request,
        CmsGalleryItem $item
    ): RedirectResponse {
        $data = $request->validated();

        $newFiles = [];
        $oldFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $data,
                $item,
                &$newFiles,
                &$oldFiles
            ): void {
                $item = CmsGalleryItem::query()
                    ->lockForUpdate()
                    ->findOrFail($item->id);

                $coverImage = $item->cover_image;

                if ($request->hasFile('cover_image')) {
                    $newCover = $request->file('cover_image')
                        ->store('cms/gallery/covers', 'public');

                    $newFiles[] = $newCover;

                    if ($coverImage) {
                        $oldFiles[] = $coverImage;
                    }

                    $coverImage = $newCover;
                }

                $item->update([
                    'category_id' => $data['category_id'] ?? null,
                    'title' => $data['title'],
                    'slug' => $data['slug'],
                    'description' => $data['description'] ?? null,
                    'event_date' => $data['event_date'] ?? null,
                    'cover_image' => $coverImage,
                    'sort_order' => $data['sort_order'] ?? 0,
                    'is_featured' => $data['is_featured'] ?? false,
                    'is_active' => $data['is_active'] ?? true,
                ]);

                $this->storePhotos(
                    $request,
                    $item,
                    $newFiles
                );
            });

            // Delete old files only after successful database commit.
            Storage::disk('public')->delete(
                array_filter($oldFiles)
            );
        } catch (Throwable $exception) {
            // Preserve old files and remove newly uploaded files.
            Storage::disk('public')->delete($newFiles);

            throw $exception;
        }

        return redirect()
            ->route('admin.cms.gallery.items.index')
            ->with('success', 'Gallery item updated successfully.');
    }

    /**
     * Delete gallery item and associated images.
     */
    public function destroy(
        CmsGalleryItem $item
    ): RedirectResponse {
        $paths = $item->photos()
            ->pluck('image_path')
            ->filter()
            ->values()
            ->all();

        if ($item->cover_image) {
            $paths[] = $item->cover_image;
        }

        DB::transaction(function () use ($item): void {
            $lockedItem = CmsGalleryItem::query()
                ->lockForUpdate()
                ->findOrFail($item->id);

            $lockedItem->delete();
        });

        Storage::disk('public')->delete(
            array_filter($paths)
        );

        return redirect()
            ->route('admin.cms.gallery.items.index')
            ->with('success', 'Gallery item deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Gallery Category Management
    |--------------------------------------------------------------------------
    */

    /**
     * Display gallery categories.
     */
    public function categoryIndex(): View
    {
        return view('admin.cms.gallery.categories.index', [
            'categories' => CmsGalleryCategory::query()
                ->withCount('items')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(20),
        ]);
    }

    /**
     * Show category creation form.
     */
    public function categoryCreate(): View
    {
        return view('admin.cms.gallery.categories.create');
    }

    /**
     * Store a new category.
     */
    public function categoryStore(
        CmsGalleryCategoryRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        CmsGalleryCategory::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return redirect()
            ->route('admin.cms.gallery.categories.index')
            ->with('success', 'Gallery category created successfully.');
    }

    /**
     * Show category edit form.
     */
    public function categoryEdit(
        CmsGalleryCategory $category
    ): View {
        return view('admin.cms.gallery.categories.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update category.
     */
    public function categoryUpdate(
        CmsGalleryCategoryRequest $request,
        CmsGalleryCategory $category
    ): RedirectResponse {
        $data = $request->validated();

        $category->update([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return redirect()
            ->route('admin.cms.gallery.categories.index')
            ->with('success', 'Gallery category updated successfully.');
    }

    /**
     * Delete category if it has no gallery items.
     */
    public function categoryDestroy(
        CmsGalleryCategory $category
    ): RedirectResponse {
        if ($category->items()->exists()) {
            return redirect()
                ->route('admin.cms.gallery.categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because gallery items are associated with it.'
                );
        }

        $category->delete();

        return redirect()
            ->route('admin.cms.gallery.categories.index')
            ->with('success', 'Gallery category deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Upload and save multiple gallery photos.
     *
     * Expected input: photos[]
     */
    private function storePhotos(
        Request $request,
        CmsGalleryItem $item,
        array &$newFiles
    ): void {
        $photos = $request->file('photos', []);

        foreach ($photos as $index => $photo) {
            if (!$photo || !$photo->isValid()) {
                continue;
            }

            $path = $photo->store(
                'cms/gallery/photos',
                'public'
            );

            $newFiles[] = $path;

            $item->photos()->create([
                'image_path' => $path,
                'alt_text' => null,
                'caption' => null,
                'sort_order' => $index,
                'is_active' => true,
            ]);
        }
    }

    /**
     * Get active categories for gallery item forms.
     */
    private function activeCategories()
    {
        return CmsGalleryCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
