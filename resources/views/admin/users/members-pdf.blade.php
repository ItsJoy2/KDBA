
@php
    $members = $members ?? collect();

    $assistantStatuses = $assistantStatuses ?? [
        'apprentice',
        'lawyer_assistant',
    ];

    $hasSeniorMember = $hasSeniorMember
        ?? $members->contains(fn ($member) => in_array(
            $member->member_status,
            $assistantStatuses,
            true
        ));

    $hasNonAssistantMembers = $hasNonAssistantMembers
        ?? $members->contains(fn ($member) => !in_array(
            $member->member_status,
            $assistantStatuses,
            true
        ));

    $directoryTitle = $directoryTitle ?? 'Member Directory';

    $totalColumns = 8
        + ($hasSeniorMember ? 1 : 0)
        + ($hasNonAssistantMembers ? 3 : 0);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>{{ $directoryTitle }}</title>

    <style>
        body {
            font-family: dejavusans, sans-serif;
            font-size: 8px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .organization-name {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .report-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .report-meta {
            margin-top: 5px;
            font-size: 8px;
            color: #555;
        }

        .summary {
            margin-bottom: 7px;
            font-size: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        th,
        td {
            border: 0.5px solid #999;
            padding: 4px 3px;
            vertical-align: middle;
        }

        th {
            background-color: #e9ecef;
            font-weight: bold;
            text-align: center;
        }

        td {
            text-align: left;
        }

        .center {
            text-align: center;
        }

        .empty-message {
            text-align: center;
            padding: 12px;
            font-weight: bold;
        }

        .footer {
            margin-top: 8px;
            font-size: 7px;
            text-align: right;
            color: #666;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <div class="organization-name">
            Khagrachari District Bar Association
        </div>

        <div class="report-title">
            {{ $directoryTitle }}
        </div>

        <div class="report-meta">
            Generated: {{ now()->format('d-m-Y h:i A') }}
            |
            Total Records: {{ $members->count() }}
        </div>
    </div>

    <div class="summary">
        <strong>Total Records:</strong> {{ $members->count() }}
    </div>

    {{-- Members Table --}}
    <table autosize="1">
        <thead>
            <tr>
                <th>SL</th>
                <th>Member Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Membership No.</th>
                <th>Joining Date</th>
                <th>Approval</th>
                <th>Member Status</th>

                @if ($hasSeniorMember)
                    <th>Senior Member</th>
                @endif

                @if ($hasNonAssistantMembers)
                    <th>Member Type</th>
                    <th>Pending Invoice</th>
                    <th>Pending Amount (BDT)</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($members as $index => $member)

                @php
                    $isAssistant = in_array(
                        $member->member_status,
                        $assistantStatuses,
                        true
                    );

                    $joiningDate = $member->bar_join_date
                        ? \Illuminate\Support\Carbon::parse(
                            $member->bar_join_date
                        )->format('d-m-Y')
                        : 'N/A';

                    $memberStatus = $member->member_status
                        ? ucwords(str_replace(
                            '_',
                            ' ',
                            $member->member_status
                        ))
                        : 'General Portal User';

                    $approvalStatus = $member->approval_status
                        ? ucfirst($member->approval_status)
                        : 'N/A';
                @endphp

                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $member->full_name ?: 'N/A' }}</td>

                    <td>{{ $member->email ?: 'N/A' }}</td>

                    <td>{{ $member->mobile ?: 'N/A' }}</td>

                    <td class="center">
                        {{ $member->membership_number ?: 'N/A' }}
                    </td>

                    <td class="center">
                        {{ $joiningDate }}
                    </td>

                    <td class="center">
                        {{ $approvalStatus }}
                    </td>

                    <td class="center">
                        {{ $memberStatus }}
                    </td>

                    @if ($hasSeniorMember)
                        <td>
                            @if ($isAssistant)
                                {{ $member->senior_member_name ?: 'N/A' }}
                            @else
                                —
                            @endif
                        </td>
                    @endif

                    @if ($hasNonAssistantMembers)
                        @if ($isAssistant)
                            <td></td>
                            <td></td>
                            <td></td>
                        @else
                            <td class="center">
                                {{ $member->member_type
                                    ? ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $member->member_type
                                    ))
                                    : 'N/A' }}
                            </td>

                            <td class="center">
                                {{ (int) $member->pending_invoice_count > 0
                                    ? 'Yes'
                                    : 'No' }}
                            </td>

                            <td class="center">
                                {{ number_format(
                                    (float) $member->pending_invoice_amount,
                                    2
                                ) }}
                            </td>
                        @endif
                    @endif
                </tr>

            @empty
                <tr>
                    <td colspan="{{ $totalColumns }}" class="empty-message">
                        No member records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Khagrachari District Bar Association
        |
        {{ now()->format('d-m-Y h:i A') }}
    </div>

</body>
</html>
