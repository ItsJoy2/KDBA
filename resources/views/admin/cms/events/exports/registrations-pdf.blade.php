
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">

    <title>Event Registration List</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
            color: #263238;
            line-height: 1.5;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 2px solid #263b50;
        }

        .header h2 {
            font-size: 19pt;
            font-weight: bold;
            color: #263b50;
            margin: 0 0 3px;
        }

        .header h3 {
            font-size: 13pt;
            margin: 2px 0;
            color: #455a64;
        }

        .header p {
            font-size: 10pt;
            margin: 3px 0 0;
            color: #607d8b;
        }

        /* Event Overview */
        .summary-heading {
            font-size: 12pt;
            font-weight: bold;
            color: #263b50;
            margin: 0 0 8px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .summary td {
            width: 50%;
            padding: 5px 10px 10px 0;
            vertical-align: top;
        }

        .summary-label {
            font-size: 9pt;
            color: #607d8b;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 11pt;
            font-weight: bold;
            color: #263b50;
        }

        /* Registered Members */
        .section-heading {
            font-size: 12pt;
            font-weight: bold;
            color: #263b50;
            margin: 0 0 8px;
        }

        .registrations {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }

        .registrations thead {
            display: table-header-group;
        }

        .registrations tr {
            page-break-inside: avoid;
        }

        .registrations th,
        .registrations td {
            border: 1px solid #cbd5dc;
            padding: 6px 5px;
            vertical-align: middle;
        }

        .registrations th {
            background-color: #e8eef2;
            color: #263b50;
            font-weight: bold;
            text-align: center;
        }

        .registrations tbody tr:nth-child(even) {
            background-color: #f7f9fa;
        }

        .text-center {
            text-align: center;
        }

        /* Footer */
        .footer {
            margin-top: 14px;
            padding-top: 7px;
            border-top: 1px solid #dce3e8;
            font-size: 8.5pt;
            color: #607d8b;
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <h2>Khagrachari District Bar Association</h2>

        <h3>Event Registration List</h3>

        <p>Registered Members Information</p>
    </div>

    {{-- Event Overview --}}
    <div class="summary-heading">
        Event Overview
    </div>

    <table class="summary">
        <tr>
            <td width="50%">
                <div class="summary-label">
                    Event Name
                </div>

                <div class="summary-value">
                    {{ $event->title ?: '—' }}
                </div>
            </td>

            <td width="50%">
                <div class="summary-label">
                    Venue
                </div>

                <div class="summary-value">
                    {{ $event->venue ?: '—' }}
                </div>
            </td>
        </tr>

        <tr>
            <td width="50%">
                <div class="summary-label">
                    Start Date &amp; Time
                </div>

                <div class="summary-value">
                    {{ $event->starts_at?->format('d M Y, h:i A') ?? '—' }}
                </div>
            </td>

            <td width="50%">
                <div class="summary-label">
                    Total Registrations
                </div>

                <div class="summary-value">
                    {{ $registrations->count() }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Registered Members --}}
    <div class="section-heading">
        Registered Members
    </div>

    <table class="registrations">
        <thead>
            <tr>
                <th width="4%">SL</th>
                <th width="12%">Registration No.</th>
                <th width="18%">Member Name</th>
                <th width="8%">Member ID</th>
                <th width="11%">Mobile</th>
                <th width="12%">Membership No.</th>
                <th width="8%">Fee</th>
                <th width="15%">Registration Date</th>
                <th width="12%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($registrations as $index => $registration)

                @php
                    $member = $registration->user;
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $registration->registration_no ?: '—' }}
                    </td>

                    <td>
                        {{ $member?->full_name ?? 'Member unavailable' }}
                    </td>

                    <td class="text-center">
                        {{ $member?->id ?? '—' }}
                    </td>

                    <td>
                        {{ $member?->mobile ?: '—' }}
                    </td>

                    <td>
                        {{ $member?->membership_number ?: '—' }}
                    </td>

                    <td class="text-center">
                        {{ number_format((float) $registration->fee_amount, 2) }}
                    </td>

                    <td class="text-center">
                        {{ $registration->registered_at?->format('d-m-Y h:i A')
                            ?? $registration->created_at?->format('d-m-Y h:i A')
                            ?? '—' }}
                    </td>

                    <td class="text-center">
                        {{ ucwords(str_replace('_', ' ', $registration->status)) }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="9" class="text-center">
                        No registrations found.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Generated at: {{ now()->format('d M Y, h:i A') }}
    </div>

</body>
</html>
