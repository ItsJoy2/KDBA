
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Financial Ledger Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        .header p {
            margin: 3px 0;
        }

        .summary {
            width: 100%;
            margin-bottom: 15px;
        }

        .summary td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
        }

        table.report th,
        table.report td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        table.report th {
            background: #eee;
        }

        .text-right {
            text-align: right !important;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Financial Ledger Report</h2>
        <p>Khagrachari District Bar Association</p>
        <p>Generated: {{ now()->format('d M Y h:i A') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Income</strong><br>
                {{ number_format($totalIncome, 2) }}
            </td>

            <td>
                <strong>Total Expense</strong><br>
                {{ number_format($totalExpense, 2) }}
            </td>

            <td>
                <strong>Net Balance</strong><br>
                {{ number_format($totalIncome - $totalExpense, 2) }}
            </td>

            <td>
                <strong>Total Entries</strong><br>
                {{ $rows->count() }}
            </td>
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Member</th>
                <th>Membership No.</th>
                <th>Type</th>
                <th>Category</th>
                <th>Gateway</th>
                <th>TRX ID</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['member_name'] }}</td>
                    <td>{{ $row['membership_number'] }}</td>
                    <td>{{ ucfirst($row['transaction_type']) }}</td>
                    <td>{{ $row['category'] }}</td>
                    <td>{{ $row['payment_gateway'] }}</td>
                    <td>{{ $row['trx_id'] }}</td>
                    <td>{{ $row['quantity'] }}</td>
                    <td class="text-right">
                        {{ number_format($row['unit_price'], 2) }}
                    </td>
                    <td class="text-right">
                        {{ number_format($row['amount'], 2) }}
                    </td>
                    <td>{{ $row['status'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" style="text-align:center">
                        No financial records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Printed on {{ now()->format('d M Y h:i A') }}
    </div>

</body>
</html>
