<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Report - {{ $opname->code }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .meta {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f5f5f5;
        }

        .status-match {
            color: green;
        }

        .status-missing {
            color: red;
        }

        .status-extra {
            color: orange;
        }

        .summary {
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header">
        <div class="title">Stock Opname Audit Report</div>
        <div class="meta">
            Code: {{ $opname->code }} | Title: {{ $opname->title }}<br>
            Date: {{ $opname->start_date->format('d M Y') }} -
            {{ $opname->completed_at ? $opname->completed_at->format('d M Y') : 'In Progress' }}<br>
            Location: {{ $opname->location->name ?? 'All' }}
        </div>
    </div>

    <div class="summary">
        <strong>Summary:</strong>
        Total: {{ $opname->total_assets }} |
        Matched: {{ $opname->matched_count }} |
        Missing: {{ $opname->missing_count }} |
        Extra: {{ $opname->extra_count }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Asset Code</th>
                <th>Name</th>
                <th>Expected Location</th>
                <th>Actual Location</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($opname->items as $item)
                <tr>
                    <td>{{ $item->asset->asset_code ?? 'N/A' }}</td>
                    <td>{{ $item->asset->name ?? 'Unknown' }}</td>
                    <td>{{ $item->expectedLocation->name ?? '-' }}</td>
                    <td>{{ $item->actualLocation->name ?? '-' }}</td>
                    <td class="status-{{ $item->status }}">{{ ucfirst($item->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>