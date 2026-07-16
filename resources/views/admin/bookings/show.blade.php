@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')

@section('content')
@php
    $statusColor = match($booking->status) {
        'pending' => 'warning', 'confirmed' => 'info', 'check_in' => 'primary',
        'check_out' => 'success', 'cancelled' => 'danger', default => 'secondary',
    };
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $booking->booking_code }}</h5>
                    <small class="text-secondary">Dibuat {{ $booking->created_at->format('d M Y, H:i') }}</small>
                </div>
                <span class="badge bg-{{ $statusColor }} fs-6">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
            </div>
            <hr>
            <div class="row g-3">
                <div class="col-md-6"><small class="text-secondary d-block">Nama Tamu</small><span class="fw-semibold">{{ $booking->user->name }}</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Email</small><span class="fw-semibold">{{ $booking->user->email }}</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Kamar</small><span class="fw-semibold">{{ $booking->room->name }} ({{ $booking->room->roomType->name ?? '-' }})</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Jumlah Tamu</small><span class="fw-semibold">{{ $booking->guests }} orang</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Check-in</small><span class="fw-semibold">{{ $booking->check_in->format('d M Y') }}</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Check-out</small><span class="fw-semibold">{{ $booking->check_out->format('d M Y') }}</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Lama Menginap</small><span class="fw-semibold">{{ $booking->nights }} malam</span></div>
                <div class="col-md-6"><small class="text-secondary d-block">Total</small><span class="fw-bold text-brand fs-5">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
                @if($booking->notes)
                <div class="col-12"><small class="text-secondary d-block">Catatan</small><span>{{ $booking->notes }}</span></div>
                @endif
            </div>
        </div>

        {{-- AKSI ADMIN --}}
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Aksi Booking</h6>
            <div class="d-flex gap-2 flex-wrap">
                @if($booking->status === 'pending')
                    <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-info text-white"><i class="bi bi-check2-circle me-1"></i> Konfirmasi Booking</button>
                    </form>
                @endif
                @if($booking->status === 'confirmed')
                    <form method="POST" action="{{ route('admin.bookings.check-in', $booking) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-1"></i> Proses Check-in</button>
                    </form>
                @endif
                @if($booking->status === 'check_in')
                    <form method="POST" action="{{ route('admin.bookings.check-out', $booking) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-success"><i class="bi bi-box-arrow-right me-1"></i> Proses Check-out</button>
                    </form>
                @endif
                @if(!in_array($booking->status, ['check_out', 'cancelled']))
                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" id="cancel-booking-form">
                        @csrf @method('PATCH')
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete('cancel-booking-form')"><i class="bi bi-x-circle me-1"></i> Batalkan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3">Rincian Biaya</h6>
            @foreach($booking->details as $detail)
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-secondary">{{ $detail->item_name }}</span>
                    <span>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <hr>
            <div class="d-flex justify-content-between">
                <span class="fw-bold">Total</span>
                <span class="fw-bold text-brand">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-3">Status Pembayaran</h6>
            @if($booking->payment)
                @php
                    $payColor = match($booking->payment->status) {
                        'pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger', default => 'secondary',
                    };
                @endphp
                <span class="badge bg-{{ $payColor }} mb-2">{{ ucfirst($booking->payment->status) }}</span>
                <img src="{{ asset('storage/'.$booking->payment->proof_image) }}" class="img-fluid rounded-3 mb-2">
                <p class="small text-secondary mb-0">Bank: {{ $booking->payment->bank_name ?? '-' }}</p>
                <p class="small text-secondary">Diupload: {{ $booking->payment->paid_at?->format('d M Y, H:i') }}</p>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary w-100 mt-2">Kelola di Menu Pembayaran</a>
            @else
                <p class="text-secondary small">Tamu belum mengupload bukti pembayaran.</p>
            @endif
        </div>
    </div>
</div>
@endsection