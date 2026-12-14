<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsArticle;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    /**
     * Display all published articles.
     */
    public function index(): View
    {
        $articles = CmsArticle::query()
            ->with('author:id,full_name')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(3)
            ->withQueryString();

        return view('cms.pages.articles.index', compact('articles'));
    }

    /**
     * Display a single published article.
     */
    public function show(string $slug): View
    {
        $article = CmsArticle::query()
            ->with('author:id,full_name')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        // Increment article view count.
        $article->increment('view_count');

        // Related published articles.
        $relatedArticles = CmsArticle::query()
            ->with('author:id,full_name')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('cms.pages.articles.show', compact(
            'article',
            'relatedArticles'
        ));
    }
}