@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')
<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-4">Filter Laporan</h5>
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Jenis Filter</label>
            <select name="filter_type" class="form-select">
                <option value="daily" {{ $filterType=='daily'?'selected':'' }}>Harian</option>
                <option value="monthly" {{ $filterType=='monthly'?'selected':'' }}>Bulanan</option>
                <option value="yearly" {{ $filterType=='yearly'?'selected':'' }}>Tahunan</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Tanggal Acuan</label>
            <input type="date" name="date" class="form-control" value="{{ $date }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-brand w-100"><i class="bi bi-filter me-1"></i> Filter</button>
        </div>
        <div class="col-md-4 d-flex gap-2 justify-content-md-end">
            <a href="{{ route('admin.reports.export-pdf', ['filter_type'=>$filterType,'date'=>$date]) }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
            </a>
            <a href="{{ route('admin.reports.export-excel', ['filter_type'=>$filterType,'date'=>$date]) }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Excel
            </a>
        </div>
    </form>
</div>

<div class="card p-4 mb-4">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-cash-stack fs-2 text-brand"></i>
        <div>
            <small class="text-secondary">Total Pendapatan (Terverifikasi)</small>
            <h4 class="fw-bold mb-0">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

<div class="card p-4">
    <h6 class="fw-bold mb-3">Detail Booking</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td><small>{{ $booking->booking_code }}</small></td>
                        <td>{{ $booking->user->name ?? '-' }}</td>
                        <td>{{ $booking->room->name ?? '-' }}</td>
                        <td>{{ $booking->check_in->format('d/m/Y') }}</td>
                        <td>{{ $booking->check_out->format('d/m/Y') }}</td>
                        <td>Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $color = match($booking->status) {
                                    'pending' => 'warning', 'confirmed' => 'info', 'check_in' => 'primary',
                                    'check_out' => 'success', 'cancelled' => 'danger', default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data untuk periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection