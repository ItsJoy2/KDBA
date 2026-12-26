<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsLeadershipMessageRequest;
use App\Models\Cms\CmsLeadershipMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CmsLeadershipMessageController extends Controller
{
    private const STORAGE_PATH = 'cms/leadership-messages';

    public function index(): View
    {
        $messages = CmsLeadershipMessage::query()
            ->with('person:id,full_name')
            ->latestFirst()
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.cms.leadership-messages.index',
            compact('messages')
        );
    }

    public function create(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->filled('q')) {
            return $this->searchUsersResponse($request);
        }

        return view('admin.cms.leadership-messages.create');
    }

    /**
     * Store leadership message.
     */
    public function store(
        CmsLeadershipMessageRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $photoPath = null;

        try {
            $person = !empty($data['user_id'])
                ? User::query()->findOrFail($data['user_id'])
                : null;

            if ($person) {
                $data['person_name'] = $person->full_name;
            }

            // New uploaded photo has priority.
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')
                    ->store(self::STORAGE_PATH, 'public');
            } elseif ($person) {
                // Copy profile photo if no custom photo uploaded.
                $photoPath = $this->copyProfilePhoto($person);
            }

            $data['photo'] = $photoPath;
            $data['created_by'] = auth()->id();
            $data['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use ($data) {
                CmsLeadershipMessage::create($data);
            });

            return redirect()
                ->route('admin.cms.leadership-messages.index')
                ->with(
                    'success',
                    'Leadership message created successfully.'
                );

        } catch (Throwable $exception) {

            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to create leadership message.');
        }
    }

    public function edit(
        Request $request,
        CmsLeadershipMessage $leadershipMessage
    ): View|JsonResponse {
        if ($request->ajax() && $request->filled('q')) {
            return $this->searchUsersResponse($request);
        }

        $leadershipMessage->load('person:id,full_name');

        return view(
            'admin.cms.leadership-messages.edit',
            compact('leadershipMessage')
        );
    }

    /**
     * Update leadership message.
     */
    public function update(
        CmsLeadershipMessageRequest $request,
        CmsLeadershipMessage $leadershipMessage
    ): RedirectResponse {
        $data = $request->validated();

        $oldPhoto = $leadershipMessage->photo;
        $newPhoto = null;

        try {
            $person = !empty($data['user_id'])
                ? User::query()->findOrFail($data['user_id'])
                : null;

            if ($person) {
                $data['person_name'] = $person->full_name;
            }

            /*
             * PHOTO HANDLING
             */

            if ($request->hasFile('photo')) {

                // Case 1: New custom image uploaded.
                $newPhoto = $request->file('photo')
                    ->store(self::STORAGE_PATH, 'public');

                $data['photo'] = $newPhoto;

            } elseif (
                $person &&
                (int) $person->id !== (int) $leadershipMessage->user_id
            ) {

                // Case 2: User changed, copy new user's profile photo.
                $newPhoto = $this->copyProfilePhoto($person);

                $data['photo'] = $newPhoto;

            } else {

                // Case 3: No new image and same user.
                // Preserve existing photo.
                unset($data['photo']);
            }

            $data['is_active'] = $request->boolean('is_active');

            DB::transaction(function () use (
                $leadershipMessage,
                $data
            ) {
                $leadershipMessage->update($data);
            });

            /*
             * Delete old CMS photo after successful update.
             */

            if (
                $newPhoto &&
                $oldPhoto &&
                $newPhoto !== $oldPhoto &&
                $this->isCmsPhoto($oldPhoto)
            ) {
                Storage::disk('public')->delete($oldPhoto);
            }

            return redirect()
                ->route('admin.cms.leadership-messages.index')
                ->with(
                    'success',
                    'Leadership message updated successfully.'
                );

        } catch (Throwable $exception) {

            // Cleanup new image if update fails.
            if ($newPhoto && $newPhoto !== $oldPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to update leadership message.');
        }
    }

    /**
     * Delete leadership message.
     */
    public function destroy(
        CmsLeadershipMessage $leadershipMessage
    ): RedirectResponse {
        $photo = $leadershipMessage->photo;

        try {
            DB::transaction(function () use ($leadershipMessage) {
                $leadershipMessage->delete();
            });

            // Delete only CMS-owned image.
            if ($photo && $this->isCmsPhoto($photo)) {
                Storage::disk('public')->delete($photo);
            }

            return redirect()
                ->route('admin.cms.leadership-messages.index')
                ->with(
                    'success',
                    'Leadership message deleted successfully.'
                );

        } catch (Throwable $exception) {

            report($exception);

            return back()
                ->with('error', 'Unable to delete leadership message.');
        }
    }

    /**
     * Search users for autocomplete.
     */
    private function searchUsersResponse(
        Request $request
    ): JsonResponse {
        $validated = $request->validate([
            'q' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
        ]);

        $search = trim($validated['q']);

        $users = User::query()
            ->where(function ($query) use ($search) {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere(
                        'membership_number',
                        'like',
                        "%{$search}%"
                    );
            })
            ->orderBy('full_name')
            ->limit(15)
            ->get([
                'id',
                'full_name',
                'email',
                'photo',
                'membership_number',
            ]);

        $results = $users->map(function (User $user) {
            return [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'membership_number' => $user->membership_number,
                'photo_url' => $this->getUserPhotoDataUrl($user),
            ];
        });

        return response()->json($results);
    }

    /**
     * Generate profile photo preview.
     */
    private function getUserPhotoDataUrl(User $user): ?string
    {
        if (
            !$user->photo ||
            !Storage::disk('local')->exists($user->photo)
        ) {
            return null;
        }

        $mimeType = Storage::disk('local')->mimeType($user->photo);

        if (!in_array($mimeType, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            return null;
        }

        return 'data:' . $mimeType . ';base64,' .
            base64_encode(
                Storage::disk('local')->get($user->photo)
            );
    }

    /**
     * Copy private user profile photo to public CMS storage.
     */
    private function copyProfilePhoto(User $user): ?string
    {
        $sourcePath = $user->photo;

        if (
            empty($sourcePath) ||
            !Storage::disk('local')->exists($sourcePath)
        ) {
            return null;
        }

        $mimeType = Storage::disk('local')->mimeType($sourcePath);

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mimeType])) {
            return null;
        }

        $fileName = 'profile-' . $user->id . '-' .
            Str::uuid() . '.' . $extensions[$mimeType];

        $destinationPath = self::STORAGE_PATH . '/' . $fileName;

        $stored = Storage::disk('public')->put(
            $destinationPath,
            Storage::disk('local')->get($sourcePath)
        );

        return $stored ? $destinationPath : null;
    }

    /**
     * Check whether image belongs to CMS storage.
     */
    private function isCmsPhoto(string $photo): bool
    {
        return str_starts_with(
            $photo,
            self::STORAGE_PATH . '/'
        );
    }
}
