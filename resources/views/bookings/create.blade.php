@extends('layouts.app')

@section('title', 'Booking - ' . $room->name)

@section('content')
<section class="py-5">
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('rooms.index') }}">Kamar</a></li>
                <li class="breadcrumb-item"><a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a></li>
                <li class="breadcrumb-item active">Booking</li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-7">
                <div class="card p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-calendar-check text-brand me-2"></i>Form Pemesanan</h5>

                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Check-in</label>
                                <input type="date" name="check_in" id="check_in" class="form-control @error('check_in') is-invalid @enderror"
                                       value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}" required>
                                @error('check_in') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Check-out</label>
                                <input type="date" name="check_out" id="check_out" class="form-control @error('check_out') is-invalid @enderror"
                                       value="{{ old('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                @error('check_out') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Tamu</label>
                                <input type="number" name="guests" id="guests" class="form-control @error('guests') is-invalid @enderror"
                                       value="{{ old('guests', 1) }}" min="1" max="{{ $room->capacity }}" required>
                                <small class="text-secondary">Maks. {{ $room->capacity }} orang</small>
                                @error('guests') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lama Menginap</label>
                                <input type="text" id="nights_display" class="form-control bg-light" value="0 malam" disabled>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan Tambahan (opsional)</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" maxlength="500">{{ old('notes') }}</textarea>
                                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        @error('room_id')
                            <div class="alert alert-danger mt-3 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-brand w-100 py-2 mt-4">
                            <i class="bi bi-check-circle me-1"></i> Konfirmasi Booking
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 sticky-top" style="top:100px;">
                    <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800' }}"
                         class="rounded-3 mb-3 w-100" style="height:180px;object-fit:cover;" alt="{{ $room->name }}">
                    <h5 class="fw-bold">{{ $room->name }}</h5>
                    <p class="text-secondary small mb-3">{{ $room->roomType->name ?? '-' }} &middot; Kapasitas {{ $room->capacity }} orang</p>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Harga per malam</span>
                        <span class="fw-bold">Rp{{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Jumlah malam</span>
                        <span class="fw-bold" id="nights_summary">0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-brand" id="total_price">Rp0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    const pricePerNight = {{ $room->price_per_night }};
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const nightsDisplay = document.getElementById('nights_display');
    const nightsSummary = document.getElementById('nights_summary');
    const totalPrice = document.getElementById('total_price');

    function calculateTotal() {
        if (checkIn.value && checkOut.value) {
            const d1 = new Date(checkIn.value);
            const d2 = new Date(checkOut.value);
            const diffTime = d2 - d1;
            const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (nights > 0) {
                nightsDisplay.value = nights + ' malam';
                nightsSummary.textContent = nights;
                const total = nights * pricePerNight;
                totalPrice.textContent = 'Rp' + total.toLocaleString('id-ID');
            } else {
                nightsDisplay.value = '0 malam';
                nightsSummary.textContent = '0';
                totalPrice.textContent = 'Rp0';
            }
        }
    }

    checkIn.addEventListener('change', function () {
        checkOut.min = new Date(new Date(checkIn.value).getTime() + 86400000).toISOString().split('T')[0];
        calculateTotal();
    });
    checkOut.addEventListener('change', calculateTotal);
</script>
@endpush
@endsection