@extends('layouts.app')

@section('title', 'Detail Booking - ' . $booking->booking_code)

@section('content')
<section class="py-5">
    <div class="container py-4">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Booking Saya</a></li>
                <li class="breadcrumb-item active">{{ $booking->booking_code }}</li>
            </ol>
        </nav>

        @php
            $statusColor = match($booking->status) {
                'pending' => 'warning', 'confirmed' => 'info', 'check_in' => 'primary',
                'check_out' => 'success', 'cancelled' => 'danger', default => 'secondary',
            };
            $statusLabel = match($booking->status) {
                'pending' => 'Menunggu Pembayaran', 'confirmed' => 'Dikonfirmasi', 'check_in' => 'Sedang Menginap',
                'check_out' => 'Selesai', 'cancelled' => 'Dibatalkan', default => $booking->status,
            };
        @endphp

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Booking {{ $booking->booking_code }}</h5>
                            <small class="text-secondary">Dibuat pada {{ $booking->created_at->format('d M Y, H:i') }}</small>
                        </div>
                        <span class="badge bg-{{ $statusColor }} fs-6">{{ $statusLabel }}</span>
                    </div>

                    <hr>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Kamar</small>
                            <span class="fw-bold">{{ $booking->room->name }} ({{ $booking->room->roomType->name ?? '-' }})</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Jumlah Tamu</small>
                            <span class="fw-bold">{{ $booking->guests }} orang</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Check-in</small>
                            <span class="fw-bold">{{ $booking->check_in->format('d M Y') }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Check-out</small>
                            <span class="fw-bold">{{ $booking->check_out->format('d M Y') }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Lama Menginap</small>
                            <span class="fw-bold">{{ $booking->nights }} malam</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Total Biaya</small>
                            <span class="fw-bold text-brand fs-5">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        @if($booking->notes)
                        <div class="col-12">
                            <small class="text-secondary d-block">Catatan</small>
                            <span>{{ $booking->notes }}</span>
                        </div>
                        @endif
                    </div>

                    @if($booking->status === 'pending')
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-4" id="cancelForm">
                            @csrf
                            @method('PATCH')
                            <button type="button" onclick="cancelConfirm()" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Booking
                            </button>
                        </form>
                    @endif
                </div>

                {{-- UPLOAD BUKTI PEMBAYARAN --}}
                @if(in_array($booking->status, ['pending', 'confirmed']))
                <div class="card p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-upload text-brand me-2"></i>Upload Bukti Pembayaran</h6>

                    @if($booking->payment)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-1"></i>
                            Anda sudah mengupload bukti pembayaran pada {{ $booking->payment->paid_at?->format('d M Y, H:i') }}.
                            Status:
                            @php
                                $payStatusColor = match($booking->payment->status) {
                                    'pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger', default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $payStatusColor }}">{{ ucfirst($booking->payment->status) }}</span>

                            @if($booking->payment->status === 'rejected' && $booking->payment->rejection_reason)
                                <div class="mt-2 text-danger small">Alasan ditolak: {{ $booking->payment->rejection_reason }}</div>
                            @endif
                        </div>
                        <img src="{{ asset('storage/'.$booking->payment->proof_image) }}" class="img-fluid rounded-3 mb-3" style="max-height:250px;">
                    @endif

                    <form method="POST" action="{{ route('payments.store', $booking) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Bank Pengirim</label>
                            <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" placeholder="cth: BCA, Mandiri, BRI">
                            @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bukti Transfer (JPG/PNG, maks 2MB)</label>
                            <input type="file" name="proof_image" class="form-control @error('proof_image') is-invalid @enderror" accept=".jpg,.jpeg,.png" required>
                            @error('proof_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-brand"><i class="bi bi-upload me-1"></i> {{ $booking->payment ? 'Upload Ulang' : 'Upload Bukti' }}</button>
                    </form>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card p-4 sticky-top" style="top:100px;">
                    <h6 class="fw-bold mb-3">Rincian Pembayaran</h6>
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
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function cancelConfirm() {
        Swal.fire({
            title: 'Batalkan booking ini?',
            text: "Tindakan ini tidak dapat dibatalkan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, batalkan',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancelForm').submit();
            }
        });
    }
</script>
@endpush
@endsection