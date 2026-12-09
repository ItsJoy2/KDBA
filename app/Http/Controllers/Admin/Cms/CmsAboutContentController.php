<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsAboutContentRequest;
use App\Models\Cms\CmsAboutContent;
use App\Services\CmsCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class CmsAboutContentController extends Controller
{
    private const STORAGE_PATH = 'cms/about';

    public function __construct(
        protected CmsCacheService $cache
    ) {}

    public function index(Request $request): View
    {
        $contents = CmsAboutContent::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('section_key', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('subtitle', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(
                    'is_active',
                    $request->status === 'active'
                );
            })
            ->orderBy('section_key')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.cms.about-contents.index', compact('contents'));
    }

    public function create(): View
    {
        return view('admin.cms.about-contents.create');
    }

    public function store(CmsAboutContentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $image = $data['image'] ?? null;
        $coverImage = $data['cover_image'] ?? null;

        unset($data['image'], $data['cover_image']);

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                &$storedPaths,
                $image,
                $coverImage,
                $data
            ) {
                if ($image) {
                    $storedPaths['image'] = $image->store(
                        self::STORAGE_PATH,
                        'public'
                    );
                }

                if ($coverImage) {
                    $storedPaths['cover_image'] = $coverImage->store(
                        self::STORAGE_PATH,
                        'public'
                    );
                }

                CmsAboutContent::create([
                    ...$data,
                    'image' => $storedPaths['image'] ?? null,
                    'cover_image' => $storedPaths['cover_image'] ?? null,
                ]);
            });

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.about-contents.index')
                ->with('success', 'About content created successfully.');
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to create about content.');
        }
    }

    public function edit(CmsAboutContent $about): View
    {
        return view('admin.cms.about-contents.edit', compact('about'));
    }

    public function update(
        CmsAboutContentRequest $request,
        CmsAboutContent $about
    ): RedirectResponse {
        $data = $request->validated();

        $image = $data['image'] ?? null;
        $coverImage = $data['cover_image'] ?? null;

        unset($data['image'], $data['cover_image']);

        $newPaths = [];
        $oldPaths = [
            'image' => $about->image,
            'cover_image' => $about->cover_image,
        ];

        try {
            if ($image) {
                $newPaths['image'] = $image->store(
                    self::STORAGE_PATH,
                    'public'
                );

                $data['image'] = $newPaths['image'];
            }

            if ($coverImage) {
                $newPaths['cover_image'] = $coverImage->store(
                    self::STORAGE_PATH,
                    'public'
                );

                $data['cover_image'] = $newPaths['cover_image'];
            }

            DB::transaction(function () use ($about, $data) {
                $about->update($data);
            });

            foreach ($newPaths as $field => $newPath) {
                if ($oldPaths[$field]) {
                    Storage::disk('public')->delete($oldPaths[$field]);
                }
            }

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.about-contents.index')
                ->with('success', 'About content updated successfully.');
        } catch (Throwable $exception) {
            foreach ($newPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to update about content.');
        }
    }

    public function destroy(CmsAboutContent $about): RedirectResponse
    {
        $imagePaths = array_filter([
            $about->image,
            $about->cover_image,
        ]);

        try {
            DB::transaction(function () use ($about) {
                $about->delete();
            });

            foreach ($imagePaths as $path) {
                Storage::disk('public')->delete($path);
            }

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.about-contents.index')
                ->with('success', 'About content deleted successfully.');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Unable to delete about content.');
        }
    }
}
