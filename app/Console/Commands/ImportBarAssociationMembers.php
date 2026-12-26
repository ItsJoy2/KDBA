<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ImportBarAssociationMembers extends Command
{
    protected $signature = 'members:import-csv
                            {file : CSV file absolute path}';

    protected $description = 'Import Bar Association members and create user accounts from CSV';

    private array $banglaDigits = [
        '০' => '0',
        '১' => '1',
        '২' => '2',
        '৩' => '3',
        '৪' => '4',
        '৫' => '5',
        '৬' => '6',
        '৭' => '7',
        '৮' => '8',
        '৯' => '9',
    ];

    public function handle(): int
    {
        $file = $this->argument('file');

        if (!is_file($file) || !is_readable($file)) {
            $this->error('CSV file not found or not readable.');

            return self::FAILURE;
        }

        $handle = fopen($file, 'rb');

        if ($handle === false) {
            $this->error('Unable to open CSV file.');

            return self::FAILURE;
        }

        try {
            return $this->import($handle);
        } finally {
            fclose($handle);
        }
    }

    private function import($handle): int
    {
        $headers = fgetcsv($handle, 0, ',', '"', '');

        if (!$headers) {
            $this->error('CSV header is missing.');

            return self::FAILURE;
        }

        $headers = array_map(function ($header) {
            return trim(
                preg_replace('/^\xEF\xBB\xBF/', '', $header)
            );
        }, $headers);

        $created = 0;
        $skipped = 0;
        $failed = 0;
        $rowNumber = 1;

        $memberRoleId = DB::table('roles')
            ->where('slug', 'member')
            ->value('id');

        if (!$memberRoleId) {
            $this->error('Member role not found. Please create the member role first.');

            return self::FAILURE;
        }

        $this->info('Starting member import...');

        while (($values = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $rowNumber++;

            if (count($values) !== count($headers)) {
                $failed++;

                $this->warn(
                    "Row {$rowNumber}: Invalid column count."
                );

                continue;
            }

            $row = array_combine($headers, $values);

            if (!$row) {
                $failed++;
                continue;
            }

            try {
                $result = DB::transaction(function () use (
                    $row,
                    $memberRoleId
                ) {
                    $name = $this->nullableValue(
                        $row['নাম'] ?? null
                    );

                    $membershipNumber = $this->nullableValue(
                        $row['সদস্য আইডি নম্বর'] ?? null
                    );

                    if (!$name || !$membershipNumber) {
                        return 'skipped';
                    }

                    // Prevent duplicate account creation.
                    if (User::query()
                        ->where('membership_number', $membershipNumber)
                        ->exists()) {
                        return 'skipped';
                    }

                    $mobile = $this->normalizeMobile(
                        $row['মোবাইল নম্বর'] ?? ''
                    );

                    // Avoid duplicate mobile numbers.
                    if ($mobile && User::query()
                        ->where('mobile', $mobile)
                        ->exists()) {
                        $mobile = null;
                    }

                    $nid = $this->normalizeNid(
                        $row['এনআইডি নম্বর'] ?? ''
                    );

                    // Avoid duplicate NID numbers.
                    if ($nid && User::query()
                        ->where('nid_passport_number', $nid)
                        ->exists()) {
                        $nid = null;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Dates
                    |--------------------------------------------------------------------------
                    */

                    // Bangladesh Bar Council enrolment date.
                    $doe = $this->parseBanglaDate(
                        $row['বাংলাদেশ বার কাউন্সিলে তালিকাভুক্তির তারিখ'] ?? ''
                    );

                    // Khagrachari District Bar Association joining date.
                    $barJoinDate = $this->parseBanglaDate(
                        $row['খাগড়াছড়ি জেলা আইনজীবী সমিতিতে সদস্যভুক্তির তারিখ'] ?? ''
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Member Status
                    |--------------------------------------------------------------------------
                    */

                    $deathInformation = $this->nullableValue(
                        $row['মৃত্যু জনিত তথ্য'] ?? null
                    );

                    $isDeceased = $deathInformation !== null;

                    $memberStatus = $isDeceased
                        ? 'deceased'
                        : 'member';

                    /*
                    |--------------------------------------------------------------------------
                    | Member Type
                    |--------------------------------------------------------------------------
                    */

                    $barName = $row[
                        'যে বারের মাধ্যমে বার কাউন্সিল ফি পরিশোধ করেন'
                    ] ?? '';

                    $memberType = $this->resolveMemberType(
                        $barName
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Profile Photo
                    |--------------------------------------------------------------------------
                    */

                    // Store the existing CSV file path without uploading/copying.
                    $photo = $this->nullableValue(
                        $row['file path'] ?? null
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Create User
                    |--------------------------------------------------------------------------
                    */

                    $user = new User();

                    $user->forceFill([
                        'full_name' => $name,

                        'photo' => $photo,

                        'mobile' => $mobile,
                        'email' => null,

                        'father_name' => $this->nullableValue(
                            $row['পিতার নাম'] ?? null
                        ),

                        'mother_name' => $this->nullableValue(
                            $row['মাতার নাম'] ?? null
                        ),

                        'nid_passport_number' => $nid,

                        'permanent_address' => $this->nullableValue(
                            $row['স্থায়ী ঠিকানা'] ?? null
                        ),

                        'present_address' => $this->nullableValue(
                            $row['বর্তমান ঠিকানা'] ?? null
                        ),

                        // Bangladesh Bar Council enrolment date.
                        'doe' => $doe,

                        // District Bar Association membership date.
                        'bar_join_date' => $barJoinDate,

                        'membership_number' => $membershipNumber,

                        'member_status' => $memberStatus,
                        'member_type' => $memberType,

                        'approval_status' => 'approved',

                        'status' => $isDeceased
                            ? 'Deceased'
                            : 'Active',

                        'created_by' => null,
                        'updated_by' => null,

                        'password' => Hash::make('11223344'),
                    ]);

                    $user->save();

                    // Assign existing Member role.
                    $user->roles()->sync([$memberRoleId]);

                    return 'created';
                });

                if ($result === 'created') {
                    $created++;

                    $this->info(
                        "Row {$rowNumber}: Account created successfully."
                    );
                } else {
                    $skipped++;

                    $this->warn(
                        "Row {$rowNumber}: Skipped - missing or existing membership number."
                    );
                }
            } catch (Throwable $exception) {
                $failed++;

                Log::error('Bar Association CSV import failed.', [
                    'row' => $rowNumber,
                    'membership_number' => $row['সদস্য আইডি নম্বর'] ?? null,
                    'error' => $exception->getMessage(),
                ]);

                $this->error(
                    "Row {$rowNumber}: {$exception->getMessage()}"
                );
            }
        }

        $this->newLine();

        $this->info('========== IMPORT SUMMARY ==========');
        $this->info("Created: {$created}");
        $this->warn("Skipped: {$skipped}");
        $this->error("Failed: {$failed}");
        $this->info('====================================');

        return $failed > 0
            ? self::FAILURE
            : self::SUCCESS;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Mobile
    |--------------------------------------------------------------------------
    */

    private function normalizeMobile(?string $value): ?string
    {
        $value = $this->normalizeDigits($value ?? '');

        $mobile = preg_replace('/\D+/', '', $value);

        return $mobile !== '' ? $mobile : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize NID
    |--------------------------------------------------------------------------
    */

    private function normalizeNid(?string $value): ?string
    {
        $value = $this->normalizeDigits($value ?? '');

        $nid = preg_replace('/\D+/', '', $value);

        return $nid !== '' ? $nid : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Bangla Digits
    |--------------------------------------------------------------------------
    */

    private function normalizeDigits(string $value): string
    {
        return strtr($value, $this->banglaDigits);
    }

    /*
    |--------------------------------------------------------------------------
    | Nullable Value
    |--------------------------------------------------------------------------
    */

    private function nullableValue(?string $value): ?string
    {
        $value = trim($value ?? '');

        return $value !== '' ? $value : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Parse Bangla / English Date
    |--------------------------------------------------------------------------
    */

    private function parseBanglaDate(?string $value): ?string
    {
        $value = $this->normalizeDigits(
            trim($value ?? '')
        );

        if ($value === '') {
            return null;
        }

        // Supports DD/MM/YYYY and DD-MM-YYYY.
        if (!preg_match(
            '/(\d{1,2})\s*[\/-]\s*(\d{1,2})\s*[\/-]\s*(\d{2,4})/',
            $value,
            $matches
        )) {
            return null;
        }

        $day = (int) $matches[1];
        $month = (int) $matches[2];
        $year = (int) $matches[3];

        if ($year < 100) {
            $year += $year <= 29 ? 2000 : 1900;
        }

        if (!checkdate($month, $day, $year)) {
            return null;
        }

        return sprintf(
            '%04d-%02d-%02d',
            $year,
            $month,
            $day
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Resolve Member Type
    |--------------------------------------------------------------------------
    */

    private function resolveMemberType(string $barName): string
    {
        $barName = trim($barName);

        if (
            str_contains($barName, 'খাগড়াছড়ি')
            || str_contains($barName, 'খাগড়াছড়ি')
        ) {
            return 'mother_member';
        }

        return 'sub_member';
    }
}
