<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Report</title>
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
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .footer {
            margin-top: 50px;
        }

        .signature-box {
            width: 200px;
            text-align: center;
            display: inline-block;
            margin-right: 50px;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            margin-bottom: 5px;
            height: 50px;
        }

        .status-pass {
            color: green;
            font-weight: bold;
        }

        .status-fail {
            color: red;
            font-weight: bold;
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
        <h2>Maintenance Report</h2>
        <p>Generated on: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Scheduled</th>
                <th>Asset</th>
                <th>Type</th>
                <th>Title</th>
                <th>Technician</th>
                <th>Performed</th>
                <th>Status</th>
                <th>Sign Off</th>
            </tr>
        </thead>
        <tbody>
            @foreach($maintenances as $index => $task)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $task->scheduled_date->format('d/m/Y') }}</td>
                    <td>
                        <b>{{ $task->asset->name }}</b><br>
                        <small>{{ $task->asset->asset_code }}</small>
                    </td>
                    <td>{{ ucfirst($task->type) }}</td>
                    <td>
                        {{ $task->title }}
                        @if($task->pmPlan)
                            <br><small class="text-gray-500">Plan: {{ $task->pmPlan->title }}</small>
                        @endif
                    </td>
                    <td>{{ $task->technician->name ?? '-' }}</td>
                    <td>{{ $task->performed_date ? $task->performed_date->format('d/m/Y') : '-' }}</td>
                    <td>
                        {{ ucfirst($task->status) }}
                        @if($task->status == 'completed' && $task->cost > 0)
                            <br><small>Cost: {{ number_format($task->cost) }}</small>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($task->signed_off_by)
                            <div style="font-size: 10px;">
                                Signed by: {{ $task->signer->name }}<br>
                                Date: {{ $task->signed_off_at->format('d/m/Y') }}
                                @if($task->signer->signature_path && extension_loaded('gd'))
                                    <br><img
                                        src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $task->signer->signature_path))) }}"
                                        height="30" alt="Sig">
                                @elseif($task->signer->signature_path)
                                    <br><small>(Sig: GD Required)</small>
                                @endif
                            </div>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Prepared By</p>
            <div class="signature-line"></div> <!-- Space for manual sign if needed -->
            <p>{{ auth()->user()->name }}</p>
        </div>

        <div class="signature-box">
            <p>Approved By</p>
            <div class="signature-line"></div>
            <p>(Unit Head / Manager)</p>
        </div>
    </div>

</body>

</html>