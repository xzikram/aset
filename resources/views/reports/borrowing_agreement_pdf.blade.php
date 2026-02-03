<!DOCTYPE html>
<html>

<head>
    <title>Asset Borrowing Agreement</title>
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

        .terms {
            font-size: 11px;
            text-align: justify;
            margin-top: 20px;
            border: 1px solid #eee;
            padding: 10px;
            background-color: #f9f9f9;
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

        .stamp {
            color: green;
            font-weight: bold;
            border: 2px solid green;
            padding: 5px;
            display: inline-block;
            transform: rotate(-5deg);
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">ASSET BORROWING AGREEMENT</div>
        <div class="subtitle">Agreement Ref: {{ $borrowing->id }}/{{ $borrowing->created_at->format('Y') }}</div>
    </div>

    <div class="section">
        <div class="section-title">A. BORROWER INFORMATION</div>
        <table>
            <tr>
                <td class="label">Name:</td>
                <td>{{ $borrowing->borrower->name }}</td>
            </tr>
            <tr>
                <td class="label">Date Required:</td>
                <td>{{ $borrowing->borrowed_at->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Department/Unit:</td>
                <td>{{ $borrowing->borrowing_unit }}</td>
            </tr>
            <tr>
                <td class="label">Responsible Person:</td>
                <td>{{ $borrowing->responsible_person }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">B. ASSET DETAILS</div>
        <table>
            <tr>
                <td class="label">Asset Code:</td>
                <td><strong>{{ $borrowing->asset->asset_code }}</strong></td>
            </tr>
            <tr>
                <td class="label">Asset Name:</td>
                <td>{{ $borrowing->asset->name }}</td>
            </tr>
            <tr>
                <td class="label">Category:</td>
                <td>{{ $borrowing->asset->category->name }}</td>
            </tr>
            <tr>
                <td class="label">Purpose:</td>
                <td>{{ $borrowing->purpose ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Expected Return:</td>
                <td>{{ $borrowing->expected_return_at->format('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">C. TERMS AND CONDITIONS</div>
        <div class="terms">
            <ol>
                <li>The Borrower acknowledges receipt of the asset in good working condition.</li>
                <li>The Borrower agrees to use the asset solely for the stated purpose and in accordance with hospital
                    policies.</li>
                <li>The Borrower accepts full responsibility for any loss or damage to the asset while in their
                    possession.</li>
                <li>The asset must be returned by the Expected Return Date. Extensions must be requested in writing.
                </li>
                <li>Failure to return the asset on time may result in administrative action.</li>
            </ol>
        </div>
    </div>

    <div class="signatures">
        <div class="sig-box">
            <div>Authorized By (Admin)</div>
            @if($borrowing->signer && $borrowing->signer->signature_path && extension_loaded('gd'))
                <div style="height: 50px; margin: 10px 0;">
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $borrowing->signer->signature_path))) }}"
                        style="height: 50px; max-width: 150px;">
                </div>
                <div style="font-size: 10px;">{{ $borrowing->approved_at->format('d M Y H:i:s') }}</div>
            @else
                <div style="height: 60px;"></div>
                <div style="font-size: 10px;">(Signature not available - Enable GD Extension)</div>
            @endif
            <div class="sig-line"></div>
            <div>{{ $borrowing->signer->name ?? 'Administrator' }}</div>
        </div>

        <div class="sig-box" style="float: right;">
            <div>Received By (Borrower)</div>
            <div style="height: 60px;"></div>
            <!-- Borrower manually signs printed copy or we assume digital acceptance -->
            <div class="sig-line"></div>
            <div>{{ $borrowing->borrower->name }}</div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        Generated by Asset Management System on {{ now()->format('d M Y H:i') }}
    </div>
</body>

</html>