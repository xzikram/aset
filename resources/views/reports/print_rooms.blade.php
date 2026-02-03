<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Room Usage Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 18pt;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            bg-color: #f2f2f2;
            font-weight: bold;
        }

        .status {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8pt;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 9pt;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Penggunaan Ruangan</h1>
        <p>Generated on: {{ now()->format('d F Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Booking Code</th>
                <th>Ruangan</th>
                <th>Kegiatan</th>
                <th>Peminjam</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ $booking->room->name ?? '-' }}</td>
                    <td>
                        <b>{{ $booking->title }}</b><br>
                        <small>{{ Str::limit($booking->description, 50) }}</small>
                    </td>
                    <td>
                        {{ $booking->user->name ?? '-' }} <br>
                        <small>{{ $booking->user->department->name ?? '' }}</small>
                    </td>
                    <td>{{ $booking->start_time->format('d M Y H:i') }}</td>
                    <td>{{ $booking->end_time->format('d M Y H:i') }}</td>
                    <td>
                        <span class="status">{{ ucfirst($booking->status) }}</span>
                        @if($booking->approved_at)
                            <br><small>by: {{ $booking->approver->name ?? '-' }}</small>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Page <span class="page-number"></span>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script('
                $font = $fontMetrics->get_font("sans-serif", "normal");
                $pdf->text(270, 820, "Page " . $PAGE_NUM . " of " . $PAGE_COUNT, $font, 9);
            ');
        }
    </script>
</body>

</html>