<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsLeadershipMessage;
use Illuminate\Contracts\View\View;

class LeadershipMessageController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $messages = CmsLeadershipMessage::query()
            ->whereIn('position', [
                'president',
                'general_secretary',
            ])
            ->orderByRaw("
                CASE
                    WHEN is_active = 1
                        AND (effective_from IS NULL OR effective_from <= ?)
                        AND (effective_until IS NULL OR effective_until >= ?)
                    THEN 0
                    ELSE 1
                END ASC
            ", [$today, $today])
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('cms.pages.leadership-messages', compact('messages'));
    }
}
