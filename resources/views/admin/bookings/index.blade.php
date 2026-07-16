@extends('layouts.admin')

@section('title', 'Booking')
@section('page-title', 'Booking')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Booking</h5>
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="confirmed" {{ request('status')=='confirmed'?'selected':'' }}>Confirmed</option>
                <option value="check_in" {{ request('status')=='check_in'?'selected':'' }}>Check In</option>
                <option value="check_out" {{ request('status')=='check_out'?'selected':'' }}>Check Out</option>
                <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option>
            </select>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode booking..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-brand"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="bookingsTable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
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
                        <td class="text-end">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $bookings->links() }}</div>
</div>
@endsection