<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Apply common member sorting.
     */
    private function applyMemberSorting(Builder $query): Builder
    {
        return $query
            ->orderByRaw('doe IS NULL ASC')
            ->orderBy('doe', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Display all approved members except deceased members.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = User::query()
            ->where('approval_status', 'approved')
            ->where('member_status', '!=', 'deceased')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $subQuery) use ($search) {
                    $subQuery
                        ->where('full_name', 'like', "%{$search}%")
                        ->orWhere('membership_number', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });

        $members = $this->applyMemberSorting($query)
            ->paginate(12)
            ->withQueryString();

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
            ->where('member_status', 'deceased')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $subQuery) use ($search) {
                    $subQuery
                        ->where('full_name', 'like', "%{$search}%")
                        ->orWhere('membership_number', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });

        $members = $this->applyMemberSorting($query)
            ->paginate(12)
            ->withQueryString();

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
