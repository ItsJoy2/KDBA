<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsArticleReviewRequest;
use App\Http\Requests\Cms\CmsArticleStoreRequest;
use App\Http\Requests\Cms\CmsArticleUpdateRequest;
use App\Models\Cms\CmsArticle;
use App\Services\Cms\CmsArticleService;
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
            $user->hasPermission('cms.articles.create')
            || $user->hasPermission('cms.articles.view_all')
            || $user->hasPermission('cms.articles.publish')
            || $user->hasPermission('cms.articles.edit_own'),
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

        return view('admin.cms.articles.index', [
            'articles' => $articles,
        ]);
    }

    /**
     * Create article form.
     */
    public function create(): View
    {
        abort_unless(
            request()->user()->hasPermission('cms.articles.create'),
            403
        );

        return view('admin.cms.articles.create');
    }

    /**
     * Store article.
     */
    public function store(
        CmsArticleStoreRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request
                ->file('featured_image')
                ->store('cms/articles', 'public');
        }

        $article = $this->articleService->create(
            $request->user(),
            $data
        );

        return redirect()
            ->route('admin.cms.articles.index', $article)
            ->with('success', 'Article saved successfully.');
    }

    /**
     * Edit accessible article.
     */
    public function edit(
        Request $request,
        CmsArticle $article
    ): View {
        $this->authorizeArticle($request, $article);

        return view('admin.cms.articles.edit', [
            'article' => $article->load([
                'author',
                'reviewer',
            ]),
        ]);
    }

    /**
     * Update article.
     */
    public function update(
        CmsArticleUpdateRequest $request,
        CmsArticle $article
    ): RedirectResponse {
        $this->authorizeArticle($request, $article);

        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $oldImage = $article->featured_image;

            $data['featured_image'] = $request
                ->file('featured_image')
                ->store('cms/articles', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            unset($data['featured_image']);
        }

        $this->articleService->update(
            $request->user(),
            $article,
            $data
        );

        return back()->with(
            'success',
            'Article updated successfully.'
        );
    }

    /**
     * Publish article.
     */
    public function publish(
        Request $request,
        CmsArticle $article
    ): RedirectResponse {
        abort_unless(
            $request->user()->hasPermission('cms.articles.publish'),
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
     * Reject article.
     */
    public function reject(
        CmsArticleReviewRequest $request,
        CmsArticle $article
    ): RedirectResponse {
        abort_unless(
            $request->user()->hasPermission('cms.articles.reject'),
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
     * Delete article.
     */
    public function destroy(
        Request $request,
        CmsArticle $article
    ): RedirectResponse {
        abort_unless(
            $request->user()->hasPermission('cms.articles.delete'),
            403
        );

        $image = $article->featured_image;

        $this->articleService->delete(
            $request->user(),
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
     * Ensure an article is accessible.
     */
    protected function authorizeArticle(
        Request $request,
        CmsArticle $article
    ): void {
        $user = $request->user();

        $canManageAll = $user->hasPermission(
            'cms.articles.view_all'
        ) || $user->hasPermission(
            'cms.articles.publish'
        );

        $isOwner = (int) $article->author_id === (int) $user->id;

        if (!$canManageAll && !$isOwner) {
            abort(403);
        }

        if (
            !$canManageAll
            && !$user->hasPermission('cms.articles.edit_own')
        ) {
            abort(403);
        }
    }
}
