<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Label - {{ $asset->asset_code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .label-container {
            width: 300px;
            border: 2px solid #000;
            padding: 10px;
            text-align: center;
            page-break-inside: avoid;
        }

        .header {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .barcode {
            margin: 10px 0;
        }

        .asset-code {
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            font-size: 16px;
            letter-spacing: 2px;
        }

        .asset-name {
            font-size: 12px;
            margin-top: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .footer {
            margin-top: 10px;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Print Label</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer;">Close</button>
    </div>

    <div class="label-container">
        <div class="header">HOSPITAL PROPERTY</div>

        <div class="barcode">
            <img src="data:image/svg+xml;base64,{{ $asset->barcode_base64 }}" alt="{{ $asset->asset_code }}"
                style="max-width: 90%; height: 50px;">
        </div>

        <div class="asset-code">{{ $asset->asset_code }}</div>
        <div class="asset-name">{{ $asset->name }}</div>

        <div class="footer">
            <span>LOC: {{ Str::limit($asset->location->code, 10) }}</span>
            <span>CAT: {{ Str::limit($asset->category->code, 10) }}</span>
        </div>
    </div>
</body>

</html>