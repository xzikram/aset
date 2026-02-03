<!DOCTYPE html>
<html>

<head>
    <title>Asset Return Receipt</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 14px;
            color: #555;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 3px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 5px;
            text-align: left;
        }

        .label {
            font-weight: bold;
            width: 150px;
        }

        .status-box {
            padding: 10px;
            border: 1px solid #ccc;
            background: #eee;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin: 20px 0;
        }

        .signatures {
            margin-top: 50px;
            width: 100%;
        }

        .sig-box {
            width: 45%;
            float: left;
            text-align: center;
        }

        .sig-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            width: 80%;
            margin-left: 10%;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            font-size: 10px;
            text-align: center;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">ASSET RETURN RECEIPT</div>
        <div class="subtitle">Reference: {{ $borrowing->id }} | Return Date:
            {{ $borrowing->returned_at->format('d M Y H:i') }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">A. RETURN DETAILS</div>
        <table>
            <tr>
                <td class="label">Returned By:</td>
                <td>{{ $borrowing->borrower->name }}</td>
            </tr>
            <tr>
                <td class="label">Received By:</td>
                <td>{{ $borrowing->receiver->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Date Borrowed:</td>
                <td>{{ $borrowing->borrowed_at->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Date Returned:</td>
                <td>{{ $borrowing->returned_at->format('d M Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">B. ASSET NFORMATION</div>
        <table>
            <tr>
                <td class="label">Asset Code:</td>
                <td><strong>{{ $borrowing->asset->asset_code }}</strong></td>
            </tr>
            <tr>
                <td class="label">Asset Name:</td>
                <td>{{ $borrowing->asset->name }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">C. CONDITION & NOTES</div>
        <div class="status-box">
            ASSET CONDITION: {{ strtoupper($borrowing->return_condition) }}
        </div>
        <table>
            <tr>
                <td class="label" style="vertical-align: top;">Notes:</td>
                <td>{{ $borrowing->return_notes ?? 'No additional notes.' }}</td>
            </tr>
        </table>
    </div>

    <div class="signatures">
        <div class="sig-box">
            <div>Received / Verified By (Admin)</div>
            @if($borrowing->receiver && $borrowing->receiver->signature_path && extension_loaded('gd'))
                <div style="height: 50px; margin: 10px 0;">
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $borrowing->receiver->signature_path))) }}"
                        style="height: 50px; max-width: 150px;">
                </div>
            @else
                <div style="height: 60px;"></div>
                <div style="font-size: 10px;">(Signature not available - Enable GD Extension)</div>
            @endif
            <div class="sig-line"></div>
            <div>{{ $borrowing->receiver->name ?? 'Administrator' }}</div>
        </div>

        <div class="sig-box" style="float: right;">
            <div>Returned By</div>
            <div style="height: 60px;"></div>
            <div class="sig-line"></div>
            <div>{{ $borrowing->borrower->name }}</div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        This receipt confirms the return of the specified asset.
    </div>
</body>

</html>