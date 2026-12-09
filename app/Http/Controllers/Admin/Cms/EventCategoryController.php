<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsEventCategoryRequest;
use App\Models\Cms\CmsEventCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class EventCategoryController extends Controller
{
    public function index(): View
    {
        $categories = CmsEventCategory::query()
            ->withCount('events')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.cms.event-categories.index', compact(
            'categories'
        ));
    }

    public function create(): View
    {
        return view('admin.cms.event-categories.create');
    }

    public function store(
        CmsEventCategoryRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        CmsEventCategory::create($data);

        return redirect()
            ->route('admin.cms.event-categories.index')
            ->with('success', 'Event category created successfully.');
    }

    public function edit(
        CmsEventCategory $category
    ): View {
        return view('admin.cms.event-categories.edit', compact(
            'category'
        ));
    }

    public function update(
        CmsEventCategoryRequest $request,
        CmsEventCategory $category
    ): RedirectResponse {
        $data = $request->validated();

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return redirect()
            ->route('admin.cms.event-categories.index')
            ->with('success', 'Event category updated successfully.');
    }

    public function destroy(
        CmsEventCategory $category
    ): RedirectResponse {
        if ($category->events()->exists()) {
            return back()->with(
                'error',
                'This category cannot be deleted because events are assigned to it.'
            );
        }

        $category->delete();

        return redirect()
            ->route('admin.cms.event-categories.index')
            ->with('success', 'Event category deleted successfully.');
    }
}
