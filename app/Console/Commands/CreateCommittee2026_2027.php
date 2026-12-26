<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class CreateCommittee2026_2027 extends Command
{
    protected $signature = 'committee:create-2026-2027
                            {--force : Skip confirmation}';

    protected $description = 'Create KDBA Committee for the 2026-2027 term';

    private const TERM_LABEL = '2026-2027';

    /**
     * Confirmed committee members.
     */
    private const MEMBERS = [
        [
            'membership_number' => 'KDBA-ADV-1998-13',
            'designation_slug' => 'president',
            'designation_name' => 'President',
            'sort_order' => 1,
            'is_president' => true,
        ],
        [
            'membership_number' => 'KDBA-ADV-1993-10',
            'designation_slug' => 'senior-vice-president',
            'designation_name' => 'Senior Vice President',
            'sort_order' => 2,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2009-32',
            'designation_slug' => 'vice-president',
            'designation_name' => 'Vice President',
            'sort_order' => 3,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2013-43',
            'designation_slug' => 'general-secretary',
            'designation_name' => 'General Secretary',
            'sort_order' => 4,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2012-39',
            'designation_slug' => 'joint-general-secretary',
            'designation_name' => 'Joint General Secretary',
            'sort_order' => 5,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2013-46',
            'designation_slug' => 'finance-secretary',
            'designation_name' => 'Finance Secretary',
            'sort_order' => 6,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2016-56',
            'designation_slug' => 'information-technology-secretary',
            'designation_name' => 'Information & Technology Secretary',
            'sort_order' => 7,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2019-64',
            'designation_slug' => 'library-secretary',
            'designation_name' => 'Library Secretary',
            'sort_order' => 8,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2016-52',
            'designation_slug' => 'sports-cultural-secretary',
            'designation_name' => 'Sports & Cultural Secretary',
            'sort_order' => 9,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2019-66',
            'designation_slug' => 'education-scholarship-secretary',
            'designation_name' => 'Education & Scholarship Secretary',
            'sort_order' => 10,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2019-69',
            'designation_slug' => 'social-welfare-public-welfare-secretary',
            'designation_name' => 'Social Welfare & Public Welfare Secretary',
            'sort_order' => 11,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2021-79',
            'designation_slug' => 'executive-member',
            'designation_name' => 'Executive Member',
            'sort_order' => 12,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2021-80',
            'designation_slug' => 'executive-member',
            'designation_name' => 'Executive Member',
            'sort_order' => 13,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2022-81',
            'designation_slug' => 'executive-member',
            'designation_name' => 'Executive Member',
            'sort_order' => 14,
            'is_president' => false,
        ],
        [
            'membership_number' => 'KDBA-ADV-2021-75',
            'designation_slug' => 'executive-member',
            'designation_name' => 'Executive Member',
            'sort_order' => 15,
            'is_president' => false,
        ],
    ];

    public function handle(): int
    {
        try {
            $this->validateTables();

            $membershipNumbers = collect(self::MEMBERS)
                ->pluck('membership_number')
                ->all();

            /*
             * Find existing users by membership number.
             * No new users will be created.
             */
            $users = User::query()
                ->whereIn('membership_number', $membershipNumbers)
                ->get([
                    'id',
                    'full_name',
                    'membership_number',
                    'approval_status',
                ])
                ->keyBy('membership_number');

            /*
             * Validate missing members.
             */
            $missingMembers = collect($membershipNumbers)
                ->filter(fn (string $number) => ! $users->has($number))
                ->values();

            if ($missingMembers->isNotEmpty()) {
                $this->components->error(
                    'নিচের Membership Number-গুলো database-এ পাওয়া যায়নি:'
                );

                foreach ($missingMembers as $number) {
                    $this->line(" - {$number}");
                }

                return self::FAILURE;
            }

            /*
             * Only approved members can be assigned.
             */
            $invalidMembers = $users->filter(
                fn (User $user) => $user->approval_status !== 'approved'
            );

            if ($invalidMembers->isNotEmpty()) {
                $this->components->error(
                    'নিচের সদস্যদের approval_status approved নয়:'
                );

                foreach ($invalidMembers as $user) {
                    $this->line(
                        " - {$user->full_name} ({$user->membership_number})"
                    );
                }

                return self::FAILURE;
            }

            /*
             * Display committee before confirmation.
             */
            $this->newLine();

            $this->components->info(
                'KDBA Committee 2026-2027'
            );

            $rows = [];

            foreach (self::MEMBERS as $member) {
                $user = $users->get($member['membership_number']);

                $rows[] = [
                    $member['sort_order'],
                    $member['designation_name'],
                    $user->full_name,
                    $user->membership_number,
                ];
            }

            $this->table(
                [
                    'ক্রম',
                    'পদবি',
                    'সদস্যের নাম',
                    'Membership Number',
                ],
                $rows
            );

            if (
                ! $this->option('force')
                && ! $this->confirm(
                    'এই ১৫ জনকে ২০২৬-২০২৭ কমিটিতে যুক্ত করতে চান?'
                )
            ) {
                $this->components->warn(
                    'কোনো পরিবর্তন করা হয়নি।'
                );

                return self::SUCCESS;
            }

            DB::transaction(function () use ($users): void {
                $now = now();

                /*
                 * Create or update committee designations.
                 */
                $designationIds = [];

                $uniqueDesignations = collect(self::MEMBERS)
                    ->unique('designation_slug')
                    ->values();

                foreach ($uniqueDesignations as $designation) {
                    $this->saveRow(
                        'committee_designations',
                        [
                            'slug' => $designation['designation_slug'],
                        ],
                        [
                            'name' => $designation['designation_name'],
                            'description' => $designation['designation_name'],
                            'sort_order' => $designation['sort_order'],
                            'is_president' => $designation['is_president'],
                            'is_active' => true,
                        ],
                        $now
                    );

                    $designationIds[$designation['designation_slug']] =
                        DB::table('committee_designations')
                            ->where(
                                'slug',
                                $designation['designation_slug']
                            )
                            ->value('id');
                }

                /*
                 * Create or update committee term.
                 */
                $this->saveRow(
                    'committee_terms',
                    [
                        'term_label' => self::TERM_LABEL,
                    ],
                    [
                        'start_year' => 2026,
                        'end_year' => 2027,
                        'description' =>
                            'Khagrachari District Bar Association Committee 2026-2027',
                        'is_current' => true,
                        'is_active' => true,
                    ],
                    $now
                );

                $termId = DB::table('committee_terms')
                    ->where('term_label', self::TERM_LABEL)
                    ->value('id');

                if (! $termId) {
                    throw new RuntimeException(
                        'Committee term তৈরি করা যায়নি।'
                    );
                }

                /*
                 * Make other terms non-current.
                 */
                if (
                    Schema::hasColumn(
                        'committee_terms',
                        'is_current'
                    )
                ) {
                    DB::table('committee_terms')
                        ->where('id', '!=', $termId)
                        ->update([
                            'is_current' => false,
                            'updated_at' => $now,
                        ]);
                }

                /*
                 * Assign existing users to committee.
                 * IMPORTANT: designation_id is used here.
                 */
                foreach (self::MEMBERS as $member) {
                    $user = $users->get(
                        $member['membership_number']
                    );

                    $designationId =
                        $designationIds[$member['designation_slug']];

                    if (! $designationId) {
                        throw new RuntimeException(
                            "Designation পাওয়া যায়নি: {$member['designation_name']}"
                        );
                    }

                    $this->saveRow(
                        'committee_members',
                        [
                            'committee_term_id' => $termId,
                            'user_id' => $user->id,
                        ],
                        [
                            'designation_id' => $designationId,
                            'sort_order' => $member['sort_order'],
                            'is_active' => true,
                        ],
                        $now
                    );
                }
            });

            $this->newLine();

            $this->components->success(
                '২০২৬-২০২৭ কমিটি সফলভাবে তৈরি/আপডেট হয়েছে। মোট সদস্য: ১৫ জন।'
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {
            report($exception);

            $this->components->error(
                'Committee তৈরি করা যায়নি: '
                . $exception->getMessage()
            );

            return self::FAILURE;
        }
    }

    /**
     * Validate required tables and columns.
     */
    private function validateTables(): void
    {
        $requiredTables = [
            'users',
            'committee_terms',
            'committee_designations',
            'committee_members',
        ];

        foreach ($requiredTables as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException(
                    "{$table} table পাওয়া যায়নি।"
                );
            }
        }

        $requiredColumns = [
            'users' => [
                'id',
                'full_name',
                'membership_number',
                'approval_status',
            ],
            'committee_terms' => [
                'id',
                'term_label',
                'start_year',
                'end_year',
            ],
            'committee_designations' => [
                'id',
                'slug',
                'name',
            ],
            'committee_members' => [
                'committee_term_id',
                'user_id',
                'designation_id',
            ],
        ];

        foreach ($requiredColumns as $table => $columns) {
            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    throw new RuntimeException(
                        "{$table}.{$column} column পাওয়া যায়নি।"
                    );
                }
            }
        }
    }

    /**
     * Insert or update a database row.
     */
    private function saveRow(
        string $table,
        array $unique,
        array $values,
        mixed $now
    ): void {
        $unique = $this->filterExistingColumns(
            $table,
            $unique
        );

        $values = $this->filterExistingColumns(
            $table,
            $values
        );

        $query = DB::table($table);

        foreach ($unique as $column => $value) {
            $query->where($column, $value);
        }

        if ($query->exists()) {
            if (Schema::hasColumn($table, 'updated_at')) {
                $values['updated_at'] = $now;
            }

            $query->update($values);

            return;
        }

        $insertData = array_merge($unique, $values);

        if (Schema::hasColumn($table, 'created_at')) {
            $insertData['created_at'] = $now;
        }

        if (Schema::hasColumn($table, 'updated_at')) {
            $insertData['updated_at'] = $now;
        }

        DB::table($table)->insert($insertData);
    }

    /**
     * Filter values using actual database columns.
     */
    private function filterExistingColumns(
        string $table,
        array $data
    ): array {
        return collect($data)
            ->filter(
                fn ($value, $column) => Schema::hasColumn(
                    $table,
                    $column
                )
            )
            ->all();
    }
}
