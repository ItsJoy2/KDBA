<?php

namespace Database\Seeders;

use App\Models\Cms\CommitteeDesignation;
use App\Models\Cms\CommitteeMember;
use App\Models\Cms\CommitteeTerm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Committee2026_2027Seeder extends Seeder
{
    private const PASSWORD = 'AA112233$';

    private const TERM_LABEL = '2026-2027';

    public function run(): void
    {
        $members = [
            [
                'name' => 'Adv. Md. Abdul Malek',
                'role' => 'President',
                'photo' => 'assets/images/committee/2026-2027/adv-abdul-malek-mintu.jpg',
            ],
            [
                'name' => 'Adv. Kamal Uddin Majumder',
                'role' => 'Senior Vice President',
            ],
            [
                'name' => 'Adv. Subhra Deb Tripura',
                'role' => 'Vice President',
            ],
            [
                'name' => 'Adv. Sheikh Md. Jamal Hossen Siddiky',
                'role' => 'General Secretary',
                'photo' => 'assets/images/committee/2026-2027/adv-shaikh-md-jamal-hossain-siddiky.jpeg',
            ],
            [
                'name' => 'Adv. Md. Mokhlesur Rahman Bhuiyan',
                'role' => 'Joint General Secretary',
            ],
            [
                'name' => 'Adv. Muhammad Kabir Hossain',
                'role' => 'Finance Secretary',
            ],
            [
                'name' => 'Adv. Jasim Uddin Khan',
                'role' => 'Information & Technology Secretary',
            ],
            [
                'name' => 'Adv. Nazrul Islam Sohag',
                'role' => 'Library Secretary',
            ],
            [
                'name' => 'Adv. Abdullah Al Mamun',
                'role' => 'Sports & Cultural Secretary',
            ],
            [
                'name' => 'Adv. Gouri Prova Dey',
                'role' => 'Education & Scholarship Secretary',
            ],
            [
                'name' => 'Adv. Islam Mohammad Merajul Islam Miraj',
                'role' => 'Social Welfare & Public Welfare Secretary',
            ],
            [
                'name' => 'Adv. Karim Ullah',
                'role' => 'Executive Member',
                'photo' => 'assets/images/committee/2026-2027/karim-ulla.jpg',
            ],
            [
                'name' => 'Adv. Md. Shahjahan',
                'role' => 'Executive Member',
            ],
            [
                'name' => 'Adv. Abu Sufian Sabuj',
                'role' => 'Executive Member',
            ],
            [
                'name' => 'Adv. Shahinur Akter Pinky',
                'role' => 'Executive Member',
            ],
        ];

        DB::transaction(function () use ($members) {

            /*
             * Create or update committee term.
             */
            CommitteeTerm::query()
                ->where('is_current', true)
                ->update(['is_current' => false]);

            $term = CommitteeTerm::updateOrCreate(
                ['term_label' => self::TERM_LABEL],
                [
                    'start_year' => 2026,
                    'end_year' => 2027,
                    'description' => 'Executive Committee 2026-2027',
                    'is_current' => true,
                    'is_active' => true,
                ]
            );

            /*
             * Create users and committee designations.
             */
            foreach ($members as $index => $memberData) {

                $emailNumber = $index + 2;

                $userData = [
                    'full_name' => $memberData['name'],

                    // Membership Number: 0010 to 0024
                    'membership_number' => str_pad(
                        10 + $index,
                        4,
                        '0',
                        STR_PAD_LEFT
                    ),

                    'password' => Hash::make(self::PASSWORD),
                    'approval_status' => 'approved',
                    'member_status' => 'member',
                    'member_type' => 'mother_member',
                ];

                if (isset($memberData['photo'])) {
                    $userData['photo'] = $memberData['photo'];
                }

                $user = User::updateOrCreate(
                    [
                        'email' => "member{$emailNumber}@gmail.com",
                    ],
                    $userData
                );

                /*
                 * Reuse existing designation if available.
                 */
                $slug = Str::slug($memberData['role']);

                $designation = CommitteeDesignation::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $memberData['role'],
                        'description' => $memberData['role'],
                        'sort_order' => $this->designationOrder(
                            $memberData['role']
                        ),
                        'is_president' => $memberData['role'] === 'President',
                        'is_active' => true,
                    ]
                );

                /*
                 * Assign user to the committee.
                 */
                CommitteeMember::updateOrCreate(
                    [
                        'committee_term_id' => $term->id,
                        'user_id' => $user->id,
                        'designation_id' => $designation->id,
                    ],
                    [
                        'sort_order' => $index + 1,
                        'remarks' => null,
                    ]
                );
            }
        });

        $this->command->info(
            '2026-2027 Executive Committee seeded successfully.'
        );

        $this->command->info('Total demo members: ' . count($members));
        $this->command->info('Membership Numbers: 0010 to 0024');
        $this->command->info('Emails: member2@gmail.com to member16@gmail.com');
        $this->command->info('Password: ' . self::PASSWORD);
    }

    private function designationOrder(string $role): int
    {
        return match ($role) {
            'President' => 1,
            'Senior Vice President' => 2,
            'Vice President' => 3,
            'General Secretary' => 4,
            'Joint General Secretary' => 5,
            'Finance Secretary' => 6,
            'Information & Technology Secretary' => 7,
            'Library Secretary' => 8,
            'Sports & Cultural Secretary' => 9,
            'Education & Scholarship Secretary' => 10,
            'Social Welfare & Public Welfare Secretary' => 11,
            'Executive Member' => 12,
            default => 99,
        };
    }
}
