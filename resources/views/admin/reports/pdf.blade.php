<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Booking</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p.subtitle { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #0d5eff; color: #fff; }
        .text-right { text-align: right; }
        .total-box { margin-top: 15px; text-align: right; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Laporan Booking GrandHotel</h2>
    <p class="subtitle">Periode: {{ ucfirst($filterType) }} — {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Nama Tamu</th>
                <th>Kamar</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Malam</th>
                <th class="text-right">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ $booking->user->name ?? '-' }}</td>
                    <td>{{ $booking->room->name ?? '-' }}</td>
                    <td>{{ $booking->check_in->format('d/m/Y') }}</td>
                    <td>{{ $booking->check_out->format('d/m/Y') }}</td>
                    <td>{{ $booking->nights }}</td>
                    <td class="text-right">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td>{{ ucfirst(str_replace('_',' ',$booking->status)) }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Pendapatan Terverifikasi: Rp{{ number_format($totalRevenue, 0, ',', '.') }}
    </div>
</body>
</html>