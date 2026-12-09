<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsMenuRequest;
use App\Models\Cms\CmsMenu;
use App\Services\CmsCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CmsMenuController extends Controller
{
    public function __construct(
        protected CmsCacheService $cache
    ) {}

    public function index(Request $request): View
    {
        $menus = CmsMenu::query()
            ->with(['parent:id,label'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('label', 'like', "%{$search}%")
                        ->orWhere('route_name', 'like', "%{$search}%")
                        ->orWhere('url', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(
                    'is_active',
                    $request->status === 'active'
                );
            })
            ->when($request->filled('visibility'), function ($query) use ($request) {
                $query->where(
                    'is_visible',
                    $request->visibility === 'visible'
                );
            })
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('admin.cms.menus.index', compact('menus'));
    }

    public function create(): View
    {
        $parentMenus = CmsMenu::query()
            ->whereNull('parent_menu_id')
            ->ordered()
            ->get(['id', 'label']);

        return view('admin.cms.menus.create', compact('parentMenus'));
    }

    public function store(CmsMenuRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (!empty($data['parent_menu_id'])) {
            $parent = CmsMenu::findOrFail($data['parent_menu_id']);

            if ($parent->parent_menu_id !== null) {
                throw ValidationException::withMessages([
                    'parent_menu_id' => 'Only top-level menus can be selected as parent.',
                ]);
            }
        }

        CmsMenu::create($data);

        $this->cache->clear();

        return redirect()
            ->route('admin.cms.menus.index')
            ->with('success', 'Navigation menu created successfully.');
    }

    public function edit(CmsMenu $menu): View
    {
        $parentMenus = CmsMenu::query()
            ->whereNull('parent_menu_id')
            ->whereKeyNot($menu->id)
            ->ordered()
            ->get(['id', 'label']);

        return view('admin.cms.menus.edit', compact('menu', 'parentMenus'));
    }

    public function update(
        CmsMenuRequest $request,
        CmsMenu $menu
    ): RedirectResponse {
        $data = $request->validated();

        $this->validateParentHierarchy($menu, $data['parent_menu_id'] ?? null);

        $menu->update($data);

        $this->cache->clear();

        return redirect()
            ->route('admin.cms.menus.index')
            ->with('success', 'Navigation menu updated successfully.');
    }

    public function destroy(CmsMenu $menu): RedirectResponse
    {
        try {
            DB::transaction(function () use ($menu) {
                // Prevent deleting a menu that still has child menus.
                if ($menu->children()->exists()) {
                    throw ValidationException::withMessages([
                        'menu' => 'Please move or delete child menus before deleting this menu.',
                    ]);
                }

                $menu->delete();
            });

            $this->cache->clear();

            return redirect()
                ->route('admin.cms.menus.index')
                ->with('success', 'Navigation menu deleted successfully.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Unable to delete the navigation menu.');
        }
    }

    private function validateParentHierarchy(
        CmsMenu $menu,
        mixed $parentMenuId
    ): void {
        if (!$parentMenuId) {
            return;
        }

        $parent = CmsMenu::query()->findOrFail($parentMenuId);

        if ($parent->id === $menu->id) {
            throw ValidationException::withMessages([
                'parent_menu_id' => 'A menu cannot be its own parent.',
            ]);
        }

        // Do not allow assigning a descendant as the parent.
        if ($parent->parent_menu_id === $menu->id) {
            throw ValidationException::withMessages([
                'parent_menu_id' => 'A child menu cannot be assigned as its parent.',
            ]);
        }

        // Keep the current implementation limited to two levels.
        if ($parent->parent_menu_id !== null) {
            throw ValidationException::withMessages([
                'parent_menu_id' => 'Only top-level menus can be selected as parent.',
            ]);
        }
    }
}
