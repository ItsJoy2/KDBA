<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Apply common member sorting by membership date.
     */
    private function applyMemberSorting(Builder $query): Builder
    {
        return $query
            ->orderByRaw('bar_join_date IS NULL ASC')
            ->orderBy('bar_join_date', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Apply common member search.
     */
    private function applyMemberSearch(
        Builder $query,
        string $search
    ): Builder {
        return $query->when($search !== '', function (Builder $query) use ($search) {
            $query->where(function (Builder $subQuery) use ($search) {
                $subQuery
                    ->where('full_name', 'like', "%{$search}%")
                    ->orWhere('membership_number', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        });
    }

    /**
     * Load member photos from private storage.
     *
     * Expected path:
     * storage/app/private/members/photos/
     */
    private function attachMemberPhotos($members): void
    {
        $disk = Storage::disk('local');

        foreach ($members as $member) {
            $member->photo_url = null;

            if (blank($member->photo)) {
                continue;
            }

            // Extract filename from CSV path or absolute path.
            $filename = basename(
                str_replace('\\', '/', $member->photo)
            );

            if (in_array($filename, ['', '.', '..'], true)) {
                continue;
            }

            $path = 'members/photos/' . $filename;

            if (! $disk->exists($path)) {
                continue;
            }

            $mimeType = $disk->mimeType($path);

            // Allow only supported image formats.
            $allowedMimeTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/gif',
            ];

            if (! in_array($mimeType, $allowedMimeTypes, true)) {
                continue;
            }

            $contents = $disk->get($path);

            $member->photo_url = sprintf(
                'data:%s;base64,%s',
                $mimeType,
                base64_encode($contents)
            );
        }
    }

    /**
     * Display all approved members, including deceased.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = User::query()
            ->where('approval_status', 'approved');

        $this->applyMemberSearch($query, $search);

        $members = $this->applyMemberSorting($query)
            ->paginate(15)
            ->withQueryString();

        $this->attachMemberPhotos($members);

        return view('cms.pages.members', [
            'members' => $members,
            'search' => $search,
            'pageTitle' => 'Our Members',
            'pageDescription' => 'Meet the members of Khagrachari District Bar Association. Our members are committed to justice, professionalism and the rule of law.',
            'searchRoute' => 'members',
            'isDeceased' => false,
        ]);
    }

    /**
     * Display approved deceased members.
     */
    public function deceased(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = User::query()
            ->where('approval_status', 'approved')
            ->where('member_status', 'deceased');

        $this->applyMemberSearch($query, $search);

        $members = $this->applyMemberSorting($query)
            ->paginate(12)
            ->withQueryString();

        $this->attachMemberPhotos($members);

        return view('cms.pages.members', [
            'members' => $members,
            'search' => $search,
            'pageTitle' => 'In Loving Memory',
            'pageDescription' => 'Remembering the respected members of Khagrachari District Bar Association. Their contributions and memories will always remain with us.',
            'searchRoute' => 'members.deceased',
            'isDeceased' => true,
        ]);
    }
}
