<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsNoticeRequest;
use App\Models\Cms\CmsNotice;
use App\Services\CmsCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CmsNoticeController extends Controller
{
    public function __construct(
        protected CmsCacheService $cache
    ) {}

    /**
     * Display notices.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $notices = CmsNotice::query()
            ->with('creator')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(
                    'is_active',
                    $request->input('status') === 'active'
                );
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.cms.notices.index', compact('notices'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        return view('admin.cms.notices.create');
    }

    /**
     * Store a new notice.
     */
    public function store(CmsNoticeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $uploadedPath = null;

        try {
            if ($request->hasFile('attachment_path')) {
                $file = $request->file('attachment_path');

                $uploadedPath = $file->store('cms/notices', 'public');

                if (!$uploadedPath) {
                    throw new RuntimeException(
                        'Notice attachment upload failed.'
                    );
                }

                $data['attachment_path'] = $uploadedPath;
                $data['attachment_name'] = $file->getClientOriginalName();
            } else {
                unset($data['attachment_path']);
                $data['attachment_name'] = null;
            }

            $data['created_by'] = $request->user()->id;

            $notice = DB::transaction(
                fn () => CmsNotice::create($data)
            );
        } catch (Throwable $exception) {
            if ($uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }

            throw $exception;
        }

        $this->cache->forgetForModel($notice);

        return redirect()
            ->route('admin.cms.notices.index')
            ->with('success', 'Notice created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(int $notice): View
    {
        $notice = CmsNotice::query()->findOrFail($notice);

        return view('admin.cms.notices.edit', compact('notice'));
    }

    /**
     * Update an existing notice.
     */
    public function update(
        CmsNoticeRequest $request,
        int $notice
    ): RedirectResponse {
        $notice = CmsNotice::query()->findOrFail($notice);

        $data = $request->validated();

        $oldAttachmentPath = $notice->attachment_path;
        $newAttachmentPath = null;

        try {
            if ($request->hasFile('attachment_path')) {
                $file = $request->file('attachment_path');

                $newAttachmentPath = $file->store(
                    'cms/notices',
                    'public'
                );

                if (!$newAttachmentPath) {
                    throw new RuntimeException(
                        'Notice attachment upload failed.'
                    );
                }

                $data['attachment_path'] = $newAttachmentPath;
                $data['attachment_name'] = $file->getClientOriginalName();
            } else {
                unset($data['attachment_path'], $data['attachment_name']);
            }

            DB::transaction(function () use ($notice, $data) {
                $notice->update($data);
            });
        } catch (Throwable $exception) {
            if ($newAttachmentPath) {
                Storage::disk('public')->delete($newAttachmentPath);
            }

            throw $exception;
        }

        // Database update succeeded. Now remove the previous attachment.
        if (
            $newAttachmentPath &&
            $oldAttachmentPath &&
            $oldAttachmentPath !== $newAttachmentPath
        ) {
            Storage::disk('public')->delete($oldAttachmentPath);
        }

        $this->cache->forgetForModel($notice);

        return redirect()
            ->route('admin.cms.notices.index')
            ->with('success', 'Notice updated successfully.');
    }

    /**
     * Delete a notice and its attachment.
     */
    public function destroy(int $notice): RedirectResponse
    {
        $notice = CmsNotice::query()->findOrFail($notice);

        $attachmentPath = $notice->attachment_path;

        DB::transaction(function () use ($notice) {
            $notice->delete();
        });

        if ($attachmentPath) {
            Storage::disk('public')->delete($attachmentPath);
        }

        $this->cache->forgetForModel($notice);

        return redirect()
            ->route('admin.cms.notices.index')
            ->with('success', 'Notice deleted successfully.');
    }
}
