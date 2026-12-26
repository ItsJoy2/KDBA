<?php

namespace App\Console\Commands;

use App\Models\Cms\CmsLeadershipMessage;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class CreateLeadershipMessages extends Command
{
    protected $signature = 'cms:create-leadership-messages
                            {--created-by= : Admin user ID who created the messages}
                            {--force : Skip confirmation}';

    protected $description = 'Create President and General Secretary leadership messages';

    /**
     * Leadership message information.
     *
     * Names and photos are fetched from the users table.
     */
    private const LEADERS = [
        [
            'position' => 'president',
            'membership_number' => 'KDBA-ADV-1998-13',
            'designation' => 'President',
            'title' => 'সভাপতির শুভেচ্ছা বার্তা',
            'message' => 'বার সমিতির ঐক্য, মর্যাদা ও সদস্যদের কল্যাণে আমরা আন্তরিকভাবে কাজ করে যাব। সকল সদস্যের সহযোগিতা ও অংশগ্রহণই আমাদের শক্তি।',
        ],
        [
            'position' => 'general_secretary',
            'membership_number' => 'KDBA-ADV-2013-43',
            'designation' => 'General Secretary',
            'title' => 'সাধারণ সম্পাদকের শুভেচ্ছা বার্তা',
            'message' => 'স্বচ্ছতা, শৃঙ্খলা ও আন্তরিকতার সঙ্গে সমিতির কার্যক্রম পরিচালনায় আমরা প্রতিশ্রুতিবদ্ধ। সকলের সহযোগিতায় এগিয়ে যাবে আমাদের বার সমিতি।',
        ],
    ];

    public function handle(): int
    {
        try {
            $creatorId = $this->option('created-by');

            /*
             * Validate creator.
             */
            if ($creatorId !== null) {
                $creator = User::query()->find((int) $creatorId);

                if (! $creator) {
                    $this->components->error(
                        "Creator user ID {$creatorId} পাওয়া যায়নি।"
                    );

                    return self::FAILURE;
                }
            }

            /*
             * Fetch leaders from database.
             */
            $membershipNumbers = collect(self::LEADERS)
                ->pluck('membership_number')
                ->all();

            $users = User::query()
                ->whereIn('membership_number', $membershipNumbers)
                ->get([
                    'id',
                    'full_name',
                    'membership_number',
                    'photo',
                    'approval_status',
                ])
                ->keyBy('membership_number');

            /*
             * Validate all required users.
             */
            foreach (self::LEADERS as $leaderData) {
                $user = $users->get($leaderData['membership_number']);

                if (! $user) {
                    $this->components->error(
                        "সদস্য পাওয়া যায়নি: {$leaderData['membership_number']}"
                    );

                    return self::FAILURE;
                }

                if ($user->approval_status !== 'approved') {
                    $this->components->error(
                        "সদস্য approved নয়: {$user->full_name} ({$user->membership_number})"
                    );

                    return self::FAILURE;
                }
            }

            /*
             * Display confirmation table.
             */
            $this->newLine();

            $this->table(
                [
                    'Position',
                    'Name',
                    'Membership Number',
                    'Designation',
                ],
                collect(self::LEADERS)->map(function ($leaderData) use ($users) {
                    $user = $users->get($leaderData['membership_number']);

                    return [
                        ucfirst(str_replace('_', ' ', $leaderData['position'])),
                        $user->full_name,
                        $user->membership_number,
                        $leaderData['designation'],
                    ];
                })->all()
            );

            if (! $this->option('force') && ! $this->confirm(
                'আপনি কি এই leadership messages তৈরি/আপডেট করতে চান?'
            )) {
                $this->components->warn('Operation cancelled.');

                return self::SUCCESS;
            }

            /*
             * Create or update messages atomically.
             */
            DB::transaction(function () use ($users, $creatorId): void {
                foreach (self::LEADERS as $leaderData) {
                    $user = $users->get($leaderData['membership_number']);

                    /*
                     * Find the latest active message for this position.
                     */
                    $message = CmsLeadershipMessage::query()
                        ->where('position', $leaderData['position'])
                        ->active()
                        ->latestFirst()
                        ->lockForUpdate()
                        ->first();

                    if (! $message) {
                        $message = new CmsLeadershipMessage();
                    }

                    /*
                     * Update message information.
                     */
                    $message->fill([
                        'user_id' => $user->id,
                        'position' => $leaderData['position'],
                        'person_name' => $user->full_name,
                        'photo' => $user->photo,
                        'designation' => $leaderData['designation'],
                        'title' => $leaderData['title'],
                        'message' => $leaderData['message'],
                        'effective_from' => null,
                        'effective_until' => null,
                        'is_active' => true,
                    ]);

                    if ($creatorId !== null) {
                        $message->created_by = (int) $creatorId;
                    }

                    $message->save();

                    /*
                     * Deactivate other active messages for this position.
                     */
                    CmsLeadershipMessage::query()
                        ->where('position', $leaderData['position'])
                        ->where('id', '!=', $message->id)
                        ->where('is_active', true)
                        ->update([
                            'is_active' => false,
                        ]);
                }
            });

            $this->newLine();

            $this->components->info(
                'President এবং General Secretary-এর leadership messages সফলভাবে তৈরি/আপডেট হয়েছে।'
            );

            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);

            $this->components->error(
                'Leadership messages তৈরি করা যায়নি: ' . $exception->getMessage()
            );

            return self::FAILURE;
        }
    }
}
