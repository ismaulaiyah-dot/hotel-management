@extends('layouts.app')

@section('title', 'Booking Saya')

@section('content')
<section class="py-5">
    <div class="container py-4">
        <h2 class="fw-bold mb-4"><i class="bi bi-journal-bookmark text-brand me-2"></i>Riwayat Booking Saya</h2>

        @forelse($bookings as $booking)
            <div class="card p-4 mb-3">
                <div class="row align-items-center g-3">
                    <div class="col-md-2">
                        <img src="{{ $booking->room->main_image ? asset('storage/'.$booking->room->main_image) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=400' }}"
                             class="rounded-3 w-100" style="height:80px;object-fit:cover;" alt="{{ $booking->room->name }}">
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold mb-1">{{ $booking->room->name }}</h6>
                        <small class="text-secondary d-block">Kode: {{ $booking->booking_code }}</small>
                        <small class="text-secondary">{{ $booking->check_in->format('d M Y') }} - {{ $booking->check_out->format('d M Y') }} ({{ $booking->nights }} malam)</small>
                    </div>
                    <div class="col-md-2">
                        @php
                            $statusColor = match($booking->status) {
                                'pending' => 'warning',
                                'confirmed' => 'info',
                                'check_in' => 'primary',
                                'check_out' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary',
                            };
                            $statusLabel = match($booking->status) {
                                'pending' => 'Menunggu',
                                'confirmed' => 'Dikonfirmasi',
                                'check_in' => 'Check-in',
                                'check_out' => 'Check-out',
                                'cancelled' => 'Dibatalkan',
                                default => $booking->status,
                            };
                        @endphp
                        <span class="badge bg-{{ $statusColor }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="col-md-2">
                        <span class="fw-bold text-brand">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-md-2 text-md-end">
                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-journal-x fs-1 text-secondary"></i>
                <p class="text-secondary mt-2">Anda belum memiliki riwayat booking.</p>
                <a href="{{ route('rooms.index') }}" class="btn btn-brand mt-2">Cari Kamar Sekarang</a>
            </div>
        @endforelse

        <div class="mt-4 d-flex justify-content-center">
            {{ $bookings->links() }}
        </div>
    </div>
</section>
@endsection