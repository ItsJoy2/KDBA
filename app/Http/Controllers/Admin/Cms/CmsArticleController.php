<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsArticleReviewRequest;
use App\Http\Requests\Cms\CmsArticleStoreRequest;
use App\Http\Requests\Cms\CmsArticleUpdateRequest;
use App\Models\Cms\CmsArticle;
use App\Services\Cms\CmsArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CmsArticleController extends Controller
{
    public function __construct(
        protected CmsArticleService $articleService
    ) {
    }

    /**
     * List accessible articles.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->hasPermission('cms.articles.create')
                || $user->hasPermission('cms.articles.view_all')
                || $user->hasPermission('cms.articles.publish')
                || $user->hasPermission('cms.articles.edit_own')
            ),
            403
        );

        $query = $this->articleService->queryFor($user);

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->string('status')->toString()
            );
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $articles = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.cms.articles.index', compact('articles'));
    }

    /**
     * Show article creation form.
     */
    public function create(): View
    {
        abort_unless(
            auth()->user()?->hasPermission('cms.articles.create'),
            403
        );

        return view('admin.cms.articles.create');
    }

    /**
     * Store a new article.
     */
    public function store(
        CmsArticleStoreRequest $request
    ): RedirectResponse {
        $user = $request->user();

        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request
                ->file('featured_image')
                ->store('cms/articles', 'public');
        }

        $article = $this->articleService->create(
            $user,
            $data
        );

        return redirect()
            ->route('admin.cms.articles.index')
            ->with('success', 'Article saved successfully.');
    }

    /**
     * Show article edit form.
     */
    public function edit(CmsArticle $article): View
    {
        $this->authorizeArticle($article);

        $article->load(['author', 'reviewer']);

        return view('admin.cms.articles.edit', compact('article'));
    }

    /**
     * Update an existing article.
     */
    public function update(
        CmsArticleUpdateRequest $request,
        CmsArticle $article
    ): RedirectResponse {
        $user = $request->user();

        $this->authorizeArticle($article);

        $data = $request->validated();

        $oldImage = $article->featured_image;
        $newImagePath = null;

        if ($request->hasFile('featured_image')) {
            $newImagePath = $request
                ->file('featured_image')
                ->store('cms/articles', 'public');

            if (!$newImagePath) {
                return back()
                    ->withInput()
                    ->with('error', 'Unable to upload featured image.');
            }

            $data['featured_image'] = $newImagePath;
        } else {
            unset($data['featured_image']);
        }

        try {
            /*
             * Service signature used here:
             * update(User $user, CmsArticle $article, array $data)
             */
            $this->articleService->update(
                $user,
                $article,
                $data
            );
        } catch (\Throwable $exception) {
            // Remove newly uploaded file if update fails.
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        // Delete old featured image only after successful update.
        if ($newImagePath && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.cms.articles.index')
            ->with('success', 'Article updated successfully.');
    }

    /**
     * Publish a pending article.
     */
    public function publish(
        Request $request,
        CmsArticle $article
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('cms.articles.publish'),
            403
        );

        $this->articleService->publish(
            $request->user(),
            $article
        );

        return back()->with(
            'success',
            'Article published successfully.'
        );
    }

    /**
     * Reject a pending article.
     */
    public function reject(
        CmsArticleReviewRequest $request,
        CmsArticle $article
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('cms.articles.reject'),
            403
        );

        $data = $request->validated();

        $this->articleService->reject(
            $request->user(),
            $article,
            $data['rejection_note']
        );

        return back()->with(
            'success',
            'Article rejected successfully.'
        );
    }

    /**
     * Delete an article.
     */
    public function destroy(
        Request $request,
        CmsArticle $article
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user?->hasPermission('cms.articles.delete'),
            403
        );

        $image = $article->featured_image;

        $this->articleService->delete(
            $user,
            $article
        );

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.cms.articles.index')
            ->with('success', 'Article deleted successfully.');
    }

    /**
     * Authorize article access.
     *
     * Owners can edit their own articles with edit_own permission.
     * Users with view_all or publish permission can manage all articles.
     */
    protected function authorizeArticle(CmsArticle $article): void
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $isOwner = (int) $article->author_id === (int) $user->id;

        $canManageAll = $user->hasPermission('cms.articles.view_all')
            || $user->hasPermission('cms.articles.publish');

        $canEditOwn = $user->hasPermission('cms.articles.edit_own');

        abort_unless(
            $canManageAll || ($isOwner && $canEditOwn),
            403,
            'You are not authorized to access this article.'
        );
    }

    /**
     * Upload inline image for the rich text editor.
     */
    public function uploadImage(Request $request): JsonResponse
    {
        $user = $request->user();

        $canUpload = $user && (
            $user->hasPermission('cms.articles.create')
            || $user->hasPermission('cms.articles.edit_own')
            || $user->hasPermission('cms.articles.view_all')
            || $user->hasPermission('cms.articles.publish')
        );

        abort_unless(
            $canUpload,
            403,
            'You are not allowed to upload article images.'
        );

        $validated = $request->validate([
            'upload' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $path = $validated['upload']->store(
            'cms/articles/content',
            'public'
        );

        if (!$path) {
            return response()->json([
                'error' => [
                    'message' => 'Unable to upload the image. Please try again.',
                ],
            ], 500);
        }

        return response()->json([
            'url' => Storage::disk('public')->url($path),
        ]);
    }
}
