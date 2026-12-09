<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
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
    public function index(): View
    {
        return view('admin.cms.gallery.index', [
            'items' => CmsGalleryItem::query()
                ->with('category')
                ->withCount('photos')
                ->latest()
                ->paginate(20),

            'categories' => CmsGalleryCategory::query()
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.cms.gallery.create', [
            'categories' => $this->activeCategories(),
        ]);
    }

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
                    $data,
                    $item,
                    $newFiles
                );
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newFiles);

            throw $exception;
        }

        return redirect()
            ->route('admin.cms.gallery.index')
            ->with('success', 'Gallery item created successfully.');
    }

    public function edit(CmsGalleryItem $item): View
    {
        $item->load('photos');

        return view('admin.cms.gallery.edit', [
            'item' => $item,
            'categories' => $this->activeCategories(),
        ]);
    }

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
                    $data,
                    $item,
                    $newFiles
                );

                DB::afterCommit(function () use (&$oldFiles): void {
                    Storage::disk('public')->delete(
                        array_filter($oldFiles)
                    );
                });
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newFiles);

            throw $exception;
        }

        return redirect()
            ->route('admin.cms.gallery.index')
            ->with('success', 'Gallery item updated successfully.');
    }

    public function destroy(CmsGalleryItem $item): RedirectResponse
    {
        $paths = $item->photos()
            ->pluck('image_path')
            ->filter()
            ->values()
            ->all();

        if ($item->cover_image) {
            $paths[] = $item->cover_image;
        }

        DB::transaction(function () use ($item, $paths): void {
            $lockedItem = CmsGalleryItem::query()
                ->lockForUpdate()
                ->findOrFail($item->id);

            $lockedItem->delete();

            DB::afterCommit(function () use ($paths): void {
                Storage::disk('public')->delete($paths);
            });
        });

        return redirect()
            ->route('admin.cms.gallery.index')
            ->with('success', 'Gallery item deleted successfully.');
    }

    private function storePhotos(
        Request $request,
        array $data,
        CmsGalleryItem $item,
        array &$newFiles
    ): void {
        foreach ($request->file('photos', []) as $index => $photo) {
            if (!isset($photo['image'])) {
                continue;
            }

            $path = $photo['image']->store(
                'cms/gallery/photos',
                'public'
            );

            $newFiles[] = $path;

            $photoData = $data['photos'][$index] ?? [];

            $item->photos()->create([
                'image_path' => $path,
                'alt_text' => $photoData['alt_text'] ?? null,
                'caption' => $photoData['caption'] ?? null,
                'sort_order' => $photoData['sort_order'] ?? $index,
                'is_active' => true,
            ]);
        }
    }

    private function activeCategories()
    {
        return CmsGalleryCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }
}
