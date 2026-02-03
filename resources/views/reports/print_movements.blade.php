<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Movement Report</title>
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
        <h1>Asset Movement Report</h1>
        <p>Generated on: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Asset Code</th>
                <th>Asset Name</th>
                <th>From</th>
                <th>To</th>
                <th>Type</th>
                <th>Moved By / Date</th>
                <th>Reason</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $movement)
                <tr>
                    <td>{{ $movement->asset->asset_code ?? '-' }}</td>
                    <td>{{ $movement->asset->name ?? '-' }}</td>
                    <td>{{ $movement->fromLocation->name ?? 'N/A' }}</td>
                    <td>{{ $movement->toLocation->name ?? '-' }}</td>
                    <td>{{ ucfirst($movement->movement_type) }}</td>
                    <td>
                        {{ $movement->mover->name ?? 'System' }}<br>
                        <small>{{ $movement->moved_at ? $movement->moved_at->format('Y-m-d H:i') : '' }}</small>
                    </td>
                    <td>{{ $movement->reason }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>