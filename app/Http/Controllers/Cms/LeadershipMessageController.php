<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsLeadershipMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class LeadershipMessageController extends Controller
{
    /**
     * Display leadership messages.
     */
    public function index(): View
    {
        $today = now()->toDateString();

        $messages = CmsLeadershipMessage::query()
            ->whereIn('position', [
                'president',
                'general_secretary',
            ])
            ->orderByRaw(
                "
                CASE
                    WHEN is_active = 1
                        AND (effective_from IS NULL OR effective_from <= ?)
                        AND (effective_until IS NULL OR effective_until >= ?)
                    THEN 0
                    ELSE 1
                END ASC
                ",
                [$today, $today]
            )
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        /*
         * Resolve private member photos.
         */
        $messages->getCollection()->transform(function ($message) {
            $message->photo_url = $this->getPhotoUrl($message->photo);

            return $message;
        });

        return view(
            'cms.pages.leadership-messages',
            compact('messages')
        );
    }

    /**
     * Convert a private member photo into a browser-accessible URL.
     */
    private function getPhotoUrl(?string $photo): ?string
    {
        if (blank($photo)) {
            return null;
        }

        $photo = str_replace('\\', '/', trim($photo));

        $filename = basename($photo);

        if (
            $filename === ''
            || in_array($filename, ['.', '..'], true)
        ) {
            return null;
        }

        $disk = Storage::disk('local');

        $possiblePaths = [
            $photo,
            'members/photos/' . $filename,
        ];

        $photoPath = null;

        foreach (array_unique($possiblePaths) as $path) {
            if ($disk->exists($path)) {
                $photoPath = $path;
                break;
            }
        }

        if ($photoPath === null) {
            return null;
        }

        $mimeType = $disk->mimeType($photoPath);

        $allowedMimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ];

        if (! in_array($mimeType, $allowedMimeTypes, true)) {
            return null;
        }

        $contents = $disk->get($photoPath);

        return 'data:' . $mimeType . ';base64,' . base64_encode($contents);
    }
}
