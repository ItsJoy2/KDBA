<?php

namespace App\Services\Cms;

use App\Models\Cms\CmsArticle;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CmsArticleService
{
    public function __construct(
        protected CmsHtmlSanitizer $sanitizer
    ) {
    }

    /**
     * Determine whether the author must submit articles for review.
     */
    protected function requiresReview(User $user): bool
    {
        return $user->member_status === 'member';
    }

    /**
     * Get articles according to the user's permissions.
     */
    public function queryFor(User $user): Builder
    {
        $query = CmsArticle::query()
            ->with(['author', 'reviewer']);

        $canViewAll = $user->hasPermission('cms.articles.view_all')
            || $user->hasPermission('cms.articles.publish');

        if ($canViewAll) {
            return $query;
        }

        return $query->where('author_id', $user->id);
    }

    /**
     * Create article.
     */
    public function create(User $user, array $data): CmsArticle
    {
        $canPublish = $user->hasPermission('cms.articles.publish');

        // Members must always submit articles for review.
        if ($this->requiresReview($user)) {
            $status = 'pending_review';
        } elseif ($canPublish && empty($data['submit_for_review'])) {
            $status = 'published';
        } elseif (!empty($data['submit_for_review'])) {
            $status = 'pending_review';
        } else {
            $status = 'draft';
        }

        return DB::transaction(function () use (
            $user,
            $data,
            $status
        ) {
            return CmsArticle::create([
                'author_id' => $user->id,
                'title' => $data['title'],
                'slug' => $data['slug'],
                'excerpt' => $data['excerpt'] ?? null,

                'content' => $this->sanitizer->clean(
                    $data['content']
                ),

                'featured_image' => $data['featured_image'] ?? null,
                'status' => $status,

                'submitted_at' => $status === 'pending_review'
                    ? now()
                    : null,

                'published_at' => $status === 'published'
                    ? now()
                    : null,

                'allow_comments' => (bool) (
                    $data['allow_comments'] ?? false
                ),

                'is_featured' => false,
                'view_count' => 0,
            ]);
        });
    }

    /**
     * Update article.
     */
    public function update(
        User $user,
        CmsArticle $article,
        array $data
    ): CmsArticle {
        $this->authorizeEdit($user, $article);

        return DB::transaction(function () use (
            $user,
            $article,
            $data
        ) {
            $lockedArticle = CmsArticle::query()
                ->whereKey($article->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedArticle->title = $data['title'];
            $lockedArticle->slug = $data['slug'];
            $lockedArticle->excerpt = $data['excerpt'] ?? null;

            $lockedArticle->content = $this->sanitizer->clean(
                $data['content']
            );

            if (array_key_exists('featured_image', $data)) {
                $lockedArticle->featured_image = $data['featured_image'];
            }

            $lockedArticle->allow_comments = (bool) (
                $data['allow_comments'] ?? false
            );

            /*
             * Member articles must return to review whenever edited.
             * This prevents members from directly modifying published
             * content without another review.
             */
            if ($this->requiresReview($user)) {
                $lockedArticle->status = 'pending_review';
                $lockedArticle->submitted_at = now();
                $lockedArticle->reviewed_by = null;
                $lockedArticle->reviewed_at = null;
                $lockedArticle->published_at = null;
                $lockedArticle->rejection_note = null;
            } elseif (
                !empty($data['submit_for_review'])
                && $lockedArticle->status !== 'published'
            ) {
                $lockedArticle->status = 'pending_review';
                $lockedArticle->submitted_at = now();
                $lockedArticle->reviewed_by = null;
                $lockedArticle->reviewed_at = null;
                $lockedArticle->published_at = null;
                $lockedArticle->rejection_note = null;
            }

            $lockedArticle->save();

            return $lockedArticle->refresh();
        });
    }

    /**
     * Publish article after review.
     */
    public function publish(
        User $reviewer,
        CmsArticle $article
    ): CmsArticle {
        if (!$reviewer->hasPermission('cms.articles.publish')) {
            abort(403);
        }

        return DB::transaction(function () use ($reviewer, $article) {
            $lockedArticle = CmsArticle::query()
                ->whereKey($article->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedArticle->status !== 'pending_review') {
                throw ValidationException::withMessages([
                    'article' => 'Only articles pending review can be published.',
                ]);
            }

            $lockedArticle->update([
                'status' => 'published',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'published_at' => now(),
                'rejection_note' => null,
            ]);

            return $lockedArticle->refresh();
        });
    }

    /**
     * Reject article after review.
     */
    public function reject(
        User $reviewer,
        CmsArticle $article,
        string $note
    ): CmsArticle {
        if (!$reviewer->hasPermission('cms.articles.reject')) {
            abort(403);
        }

        return DB::transaction(function () use (
            $reviewer,
            $article,
            $note
        ) {
            $lockedArticle = CmsArticle::query()
                ->whereKey($article->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedArticle->status !== 'pending_review') {
                throw ValidationException::withMessages([
                    'article' => 'Only articles pending review can be rejected.',
                ]);
            }

            $lockedArticle->update([
                'status' => 'rejected',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'published_at' => null,
                'rejection_note' => $note,
            ]);

            return $lockedArticle->refresh();
        });
    }

    /**
     * Delete article.
     */
    public function delete(
        User $user,
        CmsArticle $article
    ): void {
        if (!$user->hasPermission('cms.articles.delete')) {
            abort(403);
        }

        DB::transaction(function () use ($article) {
            $lockedArticle = CmsArticle::query()
                ->whereKey($article->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedArticle->delete();
        });
    }

    /**
     * Authorize article modification.
     */
    protected function authorizeEdit(
        User $user,
        CmsArticle $article
    ): void {
        $canManageAll = $user->hasPermission('cms.articles.view_all')
            || $user->hasPermission('cms.articles.publish');

        if ($canManageAll) {
            return;
        }

        $isOwner = (int) $article->author_id === (int) $user->id;

        if (
            !$isOwner
            || !$user->hasPermission('cms.articles.edit_own')
        ) {
            abort(403);
        }
    }
}
