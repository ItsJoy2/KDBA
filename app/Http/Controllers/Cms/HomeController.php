<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsAboutContent;
use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsNotice;
use App\Models\Cms\CommitteeTerm;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $aboutContents = CmsAboutContent::query()
            ->where('is_active', true)
            ->get()
            ->keyBy('section_key');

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

        $events = CmsEvent::query()
            ->with('category')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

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

        return view('cms.pages.home', compact(
            'aboutContents',
            'notices',
            'events',
            'currentCommittee'
        ));
    }
}