<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Borrowing Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f3f4f6;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Asset Borrowing Report</h1>
        <p>Generated on: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Asset Code</th>
                <th>Asset Name</th>
                <th>Borrower</th>
                <th>Borrowed Date</th>
                <th>Expected Return</th>
                <th>Actual Return</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->asset->asset_code ?? '-' }}</td>
                    <td>{{ $borrowing->asset->name ?? '-' }}</td>
                    <td>{{ $borrowing->borrower->name ?? '-' }}</td>
                    <td>{{ $borrowing->borrowed_at ? $borrowing->borrowed_at->format('Y-m-d') : '-' }}</td>
                    <td>{{ $borrowing->expected_return_at ? $borrowing->expected_return_at->format('Y-m-d') : '-' }}</td>
                    <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('Y-m-d') : '-' }}</td>
                    <td>
                        <span style="text-transform: capitalize;">{{ $borrowing->status }}</span>
                        @if(is_null($borrowing->returned_at) && $borrowing->expected_return_at < now())
                            <span style="color: red; font-weight: bold;">(Overdue)</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>