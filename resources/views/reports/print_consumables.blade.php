<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Consumables Transaction Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
        }

        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #999;
        }

        .type-badge {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Consumables Transaction Report</h1>
        <p>Generated on {{ date('d M Y, H:i') }} by {{ auth()->user()->name }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Item</th>
                <th>Code</th>
                <th>Type</th>
                <th>Qty</th>
                <th>Department</th>
                <th>User</th>
                <th width="20%">Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $txn)
                <tr>
                    <td>{{ $txn->transaction_date ? $txn->transaction_date->format('d/m/Y') : '-' }}</td>
                    <td>{{ $txn->item->name ?? '-' }}</td>
                    <td>{{ $txn->item->code ?? '-' }}</td>
                    <td>
                        {{ ucfirst($txn->transaction_type) }}
                    </td>
                    <td style="text-align: center; font-weight: bold;">
                        {{ $txn->quantity > 0 ? '+' : '' }}{{ $txn->quantity }}
                    </td>
                    <td>{{ $txn->department->name ?? '-' }}</td>
                    <td>{{ $txn->user->name ?? '-' }}</td>
                    <td>{{ $txn->notes ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Page
        <script
            type="text/php">if ( isset($pdf) ) { echo $pdf->get_page_number() . ' of ' . $pdf->get_page_count(); }</script>
    </div>
</body>

</html>