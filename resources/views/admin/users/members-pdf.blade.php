
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Directory</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            color: #555;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 5px;
            text-align: left;
        }

        th {
            background-color: #e9ecef;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .amount {
            text-align: right;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            color: #666;
        }
    </style>
</head>
<body>

    <h2>Khagrachari District Bar Association</h2>

    <div class="subtitle">
        Member Directory Report
        <br>
        Generated: {{ now()->format('d M Y h:i A') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">SL</th>
                <th width="19%">Member Name</th>
                <th width="19%">Email</th>
                <th width="12%">Phone</th>
                <th width="12%">Membership No.</th>
                {{-- <th width="10%">Status</th> --}}
                <th width="10%">Member Type</th>
                <th width="7%">Pending invoices</th>
                <th width="10%">Amount (BDT)</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($members as $index => $member)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>

                    <td>{{ $member->full_name }}</td>

                    <td>{{ $member->email ?: '—' }}</td>

                    <td>{{ $member->mobile ?: '—' }}</td>

                    <td>{{ $member->membership_number ?: '—' }}</td>

                    {{-- <td>
                        {{ $member->member_status
                            ? ucwords(str_replace('_', ' ', $member->member_status))
                            : 'General User' }}
                    </td> --}}

                    <td>
                        {{ $member->member_type
                            ? ucwords(str_replace('_', ' ', $member->member_type))
                            : 'N/A' }}
                    </td>

                    <td class="text-center">
                        {{ $member->pending_invoice_count > 0 ? 'Yes' : 'No' }}
                    </td>

                    <td class="amount">
                        {{ number_format((float) $member->pending_invoice_amount, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        No members found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Members: {{ $members->count() }}
    </div>

</body>
</html>
