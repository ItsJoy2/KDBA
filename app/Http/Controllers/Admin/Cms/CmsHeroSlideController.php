<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsHeroSlideRequest;
use App\Models\Cms\CmsHeroSlide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class CmsHeroSlideController extends Controller
{
    private const STORAGE_DISK = 'public';

    private const STORAGE_DIRECTORY = 'cms/hero-slides';

    /**
     * Display all hero slides.
     */
    public function index(): View
    {
        $slides = CmsHeroSlide::query()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('subtitle', 'like', "%{$search}%");
                });
            })
            ->when(
                request('status') !== null && request('status') !== '',
                function ($query) {
                    $query->where('is_active', request('status'));
                }
            )
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.cms.home.hero-slides.index',
            compact('slides')
        );
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        $heroSlide = new CmsHeroSlide();

        // Show the next available sort order by default.
        $heroSlide->sort_order = $this->nextSortOrder();

        return view(
            'admin.cms.home.hero-slides.create',
            compact('heroSlide')
        );
    }

    /**
     * Store a new hero slide.
     */
    public function store(CmsHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $newMediaPath = null;

        try {
            if ($request->hasFile('background_image')) {
                $newMediaPath = $this->storeBackgroundFile(
                    $request->file('background_image')
                );

                $data['background_image'] = $newMediaPath;
            }

            $data['primary_button_new_tab'] = $request->boolean(
                'primary_button_new_tab'
            );

            $data['secondary_button_new_tab'] = $request->boolean(
                'secondary_button_new_tab'
            );

            $data['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use (&$data) {
                // Automatically assign the next order when value is 0 or empty.
                if (
                    !isset($data['sort_order'])
                    || (int) $data['sort_order'] <= 0
                ) {
                    $data['sort_order'] = $this->nextSortOrder();
                } else {
                    $data['sort_order'] = (int) $data['sort_order'];
                }

                CmsHeroSlide::create($data);
            });

            return redirect()
                ->route('admin.cms.home.hero-slides.index')
                ->with('success', 'Hero slide created successfully.');

        } catch (Throwable $exception) {
            // Remove uploaded media if database operation fails.
            if ($newMediaPath) {
                Storage::disk(self::STORAGE_DISK)->delete($newMediaPath);
            }

            Log::error('Hero slide creation failed.', [
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create hero slide. Please try again.');
        }
    }

    /**
     * Show the edit form.
     */
    public function edit(CmsHeroSlide $heroSlide): View
    {
        return view(
            'admin.cms.home.hero-slides.edit',
            compact('heroSlide')
        );
    }

    /**
     * Update an existing hero slide.
     */
    public function update(
        CmsHeroSlideRequest $request,
        CmsHeroSlide $heroSlide
    ): RedirectResponse {
        $data = $request->validated();

        $oldMediaPath = $heroSlide->background_image;
        $newMediaPath = null;

        try {
            if ($request->hasFile('background_image')) {
                $newMediaPath = $this->storeBackgroundFile(
                    $request->file('background_image')
                );

                $data['background_image'] = $newMediaPath;
            }

            $data['primary_button_new_tab'] = $request->boolean(
                'primary_button_new_tab'
            );

            $data['secondary_button_new_tab'] = $request->boolean(
                'secondary_button_new_tab'
            );

            $data['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use ($heroSlide, &$data) {
                // If order is 0 or empty, move it to the next available order.
                if (
                    !isset($data['sort_order'])
                    || (int) $data['sort_order'] <= 0
                ) {
                    $data['sort_order'] = $this->nextSortOrder(
                        $heroSlide->id
                    );
                } else {
                    $data['sort_order'] = (int) $data['sort_order'];
                }

                $heroSlide->update($data);
            });

            // Delete old media only after successful update.
            if (
                $newMediaPath !== null
                && $oldMediaPath !== null
                && $oldMediaPath !== $newMediaPath
            ) {
                Storage::disk(self::STORAGE_DISK)->delete($oldMediaPath);
            }

            return redirect()
                ->route('admin.cms.home.hero-slides.index')
                ->with('success', 'Hero slide updated successfully.');

        } catch (Throwable $exception) {
            // Keep old media untouched if update fails.
            if ($newMediaPath) {
                Storage::disk(self::STORAGE_DISK)->delete($newMediaPath);
            }

            Log::error('Hero slide update failed.', [
                'hero_slide_id' => $heroSlide->id,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update hero slide. Please try again.');
        }
    }

    /**
     * Delete a hero slide.
     */
    public function destroy(CmsHeroSlide $heroSlide): RedirectResponse
    {
        $mediaPath = $heroSlide->background_image;

        try {
            DB::transaction(function () use ($heroSlide) {
                $heroSlide->delete();
            });

            if ($mediaPath) {
                Storage::disk(self::STORAGE_DISK)->delete($mediaPath);
            }

            return redirect()
                ->route('admin.cms.home.hero-slides.index')
                ->with('success', 'Hero slide deleted successfully.');

        } catch (Throwable $exception) {
            Log::error('Hero slide deletion failed.', [
                'hero_slide_id' => $heroSlide->id,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to delete hero slide. Please try again.');
        }
    }

    /**
     * Get the next available sort order.
     *
     * Excludes the current slide when updating.
     */
    private function nextSortOrder(?int $exceptId = null): int
    {
        $query = CmsHeroSlide::query();

        if ($exceptId !== null) {
            $query->where('id', '!=', $exceptId);
        }

        return ((int) $query->max('sort_order')) + 1;
    }

    /**
     * Store original image/video without conversion.
     *
     * Transparent WEBM alpha channel remains unchanged.
     */
    private function storeBackgroundFile(UploadedFile $file): string
    {
        $path = $file->store(
            self::STORAGE_DIRECTORY,
            self::STORAGE_DISK
        );

        if (!$path) {
            throw new RuntimeException(
                'Unable to store hero slide media.'
            );
        }

        return $path;
    }
}
