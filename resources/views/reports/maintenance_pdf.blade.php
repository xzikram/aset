<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Preventive Maintenance Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 14px;
            color: #555;
        }

        .section {
            margin-bottom: 15px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        th {
            bg-color: #f5f5f5;
        }

        .status-pass {
            color: green;
            font-weight: bold;
        }

        .status-fail {
            color: red;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            text-align: center;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }

        .signature-box {
            margin-top: 30px;
        }

        .signature-row {
            display: table;
            width: 100%;
            margin-top: 40px;
        }

        .signature-col {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 80%;
            margin: 10px auto 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">PREVENTIVE MAINTENANCE REPORT</div>
        <div class="subtitle">Reference: {{ $maintenance->reference_batch_id }} | ID: #{{ $maintenance->id }}</div>
    </div>

    <div class="section">
        <div class="section-title">Asset Information</div>
        <table>
            <tr>
                <th width="20%">Asset Name</th>
                <td>{{ $maintenance->asset->name }}</td>
                <th width="20%">Asset Code</th>
                <td>{{ $maintenance->asset->asset_code }}</td>
            </tr>
            <tr>
                <th>Location</th>
                <td>{{ $maintenance->asset->location?->full_path ?? $maintenance->asset->location?->name ?? 'N/A' }}
                </td>
                <th>Category</th>
                <td>{{ $maintenance->asset->category?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Model / Serial</th>
                <td colspan="3">{{ $maintenance->asset->model }} / {{ $maintenance->asset->serial_number }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Maintenance Details</div>
        <table>
            <tr>
                <th width="20%">PM Plan</th>
                <td>{{ $maintenance->title }}</td>
                <th width="20%">Scheduled Date</th>
                <td>{{ $maintenance->scheduled_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Technician</th>
                <td>{{ $maintenance->technician?->name ?? 'N/A' }}</td>
                <th>Performed Date</th>
                <td>{{ $maintenance->performed_date ? $maintenance->performed_date->format('d M Y') : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Approving Unit</th>
                <td colspan="3">{{ $maintenance->approvingDepartment?->name ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Checklist Execution</div>
        <table>
            <thead>
                <tr>
                    <th width="50%">Task Description</th>
                    <th width="15%">Status</th>
                    <th width="35%">Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($maintenance->checklists as $item)
                    <tr>
                        <td>{{ $item->task_description }}</td>
                        <td>
                            @if($item->status == 'pass')
                                <span class="status-pass">PASS</span>
                            @elseif($item->status == 'fail')
                                <span class="status-fail">FAIL</span>
                            @else
                                {{ strtoupper($item->status) }}
                            @endif
                        </td>
                        <td>{{ $item->notes }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Findings & Summary</div>
        <p><strong>Overall Status:</strong> {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}</p>
        <p><strong>Notes / Findings:</strong></p>
        <div style="border: 1px solid #ddd; padding: 10px; min-height: 50px; background: #f9f9f9;">
            {{ $maintenance->findings ?? 'No specific findings recorded.' }}
        </div>
    </div>

    <div class="section signature-box">
        <div class="signature-row">
            <div class="signature-col">
                <div>Performed By:</div>
                <br><br><br>
                <div class="signature-line"></div>
                <div><strong>{{ $maintenance->technician?->name ?? 'Technician' }}</strong></div>
                <div>Date: {{ $maintenance->performed_date ? $maintenance->performed_date->format('d M Y') : '' }}</div>
            </div>
            <div class="signature-col">
                <div>Verified & Approved By:</div>
                @if($maintenance->signed_off_at)
                    @php
                        $signer = $maintenance->signer;
                        $sigPath = $signer ? $signer->signature_path : null;
                        $imagePath = null;
                        if ($sigPath) {
                            // Try absolute storage path first
                            if (file_exists(storage_path('app/public/' . $sigPath))) {
                                $imagePath = storage_path('app/public/' . $sigPath);
                            }
                            // Try public path (symlink)
                            elseif (file_exists(public_path('storage/' . $sigPath))) {
                                $imagePath = public_path('storage/' . $sigPath);
                            }
                        }
                    @endphp

                    @if($imagePath)
                        <div style="margin-top: 5px; margin-bottom: 5px;">
                            <img src="data:image/png;base64,{{ base64_encode(file_get_contents($imagePath)) }}" style="height: 50px; max-width: 150px;">
                        </div>
                        <div style="font-size: 10px;">{{ $maintenance->signed_off_at->format('d M Y H:i:s') }}</div>
                    @else
                        <div style="color: green; font-weight: bold; margin-top: 15px;">DIGITALLY SIGNED</div>
                        <div style="font-size: 10px;">{{ $maintenance->signed_off_at->format('d M Y H:i:s') }}</div>
                    @endif
                @else
                    <br><br><br>
                @endif
                <div class="signature-line"></div>
                <div><strong>{{ $maintenance->signer?->name ?? 'Approver' }}</strong></div>
                <div>{{ $maintenance->approvingDepartment?->name ?? 'Department' }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        Generated by Asset Management System on {{ date('d M Y H:i:s') }}
        <br>
        This document is computer generated and is valid without a wet signature.
    </div>
</body>

</html>