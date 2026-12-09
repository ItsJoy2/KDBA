<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsHeroSlideRequest;
use App\Models\Cms\CmsHeroSlide;
use App\Services\CmsCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class CmsHeroSlideController extends Controller
{
    private const STORAGE_PATH = 'cms/hero-slides';

    public function __construct(
        protected CmsCacheService $cache
    ) {}

    public function index(Request $request): View
    {
        $slides = CmsHeroSlide::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('subtitle', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(
                    'is_active',
                    $request->status === 'active'
                );
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.cms.home.hero-slides.index', compact('slides'));
    }

    public function create(): View
    {
        return view('admin.cms.home.hero-slides.create');
    }

    public function store(CmsHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $image = $data['background_image'] ?? null;
        unset($data['background_image']);

        $imagePath = null;

        try {
            DB::transaction(function () use (
                &$imagePath,
                $image,
                $data
            ) {
                if ($image) {
                    $imagePath = $image->store(
                        self::STORAGE_PATH,
                        'public'
                    );
                }

                CmsHeroSlide::create([
                    ...$data,
                    'background_image' => $imagePath,
                ]);
            });

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.home.hero-slides.index')
                ->with('success', 'Hero slide created successfully.');
        } catch (Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to create hero slide.');
        }
    }

    public function edit(CmsHeroSlide $heroSlide): View
    {
        return view(
            'admin.cms.home.hero-slides.edit',
            compact('heroSlide')
        );
    }

    public function update(
        CmsHeroSlideRequest $request,
        CmsHeroSlide $heroSlide
    ): RedirectResponse {
        $data = $request->validated();

        $image = $data['background_image'] ?? null;
        unset($data['background_image']);

        $oldImage = $heroSlide->background_image;
        $newImagePath = null;

        try {
            if ($image) {
                $newImagePath = $image->store(
                    self::STORAGE_PATH,
                    'public'
                );

                $data['background_image'] = $newImagePath;
            }

            DB::transaction(function () use ($heroSlide, $data) {
                $heroSlide->update($data);
            });

            // Delete the previous image only after successful database update.
            if ($newImagePath && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.home.hero-slides.index')
                ->with('success', 'Hero slide updated successfully.');
        } catch (Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to update hero slide.');
        }
    }

    public function destroy(CmsHeroSlide $heroSlide): RedirectResponse
    {
        $imagePath = $heroSlide->background_image;

        try {
            DB::transaction(function () use ($heroSlide) {
                $heroSlide->delete();
            });

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.home.hero-slides.index')
                ->with('success', 'Hero slide deleted successfully.');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Unable to delete hero slide.');
        }
    }
}
