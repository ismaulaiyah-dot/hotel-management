@extends('layouts.app')

@section('title', $room->name)

@section('content')
<section class="py-5">
    <div class="container py-4">

        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('rooms.index') }}">Kamar</a></li>
                <li class="breadcrumb-item active">{{ $room->name }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-7">
                <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=1200' }}"
                     class="img-fluid rounded-4 shadow-sm w-100" style="height:420px;object-fit:cover;" alt="{{ $room->name }}">

                <div class="mt-4">
                    <h3 class="fw-bold">{{ $room->name }}</h3>
                    <span class="badge bg-brand bg-opacity-10 text-brand mb-3">{{ $room->roomType->name ?? '-' }}</span>
                    <p class="text-secondary">{{ $room->description ?: 'Kamar nyaman dengan fasilitas lengkap untuk kenyamanan menginap Anda.' }}</p>

                    <h6 class="fw-bold mt-4 mb-3">Fasilitas Kamar</h6>
                    <div class="row g-2">
                        @forelse($room->facilities as $facility)
                            <div class="col-6 col-md-4">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi {{ $facility->icon ?? 'bi-check-circle' }} text-brand"></i>
                                    <span class="small">{{ $facility->name }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-secondary small">Belum ada data fasilitas untuk kamar ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 sticky-top" style="top: 100px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="fw-bold fs-3 text-brand">Rp{{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                            <small class="text-secondary d-block">per malam</small>
                        </div>
                        @if($room->status === 'available')
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Tidak Tersedia</span>
                        @endif
                    </div>

                    <ul class="list-unstyled text-secondary small mb-4">
                        <li class="mb-2"><i class="bi bi-people me-2"></i>Kapasitas: {{ $room->capacity }} orang</li>
                        <li class="mb-2"><i class="bi bi-hash me-2"></i>Nomor Kamar: {{ $room->room_number }}</li>
                    </ul>

                    @if($room->status === 'available')
                        @auth
                            <a href="{{ route('bookings.create', $room) }}" class="btn btn-brand w-100 py-2"><i class="bi bi-calendar-check me-1"></i> Booking Sekarang</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-brand w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Booking</a>
                        @endauth
                    @else
                        <button class="btn btn-secondary w-100 py-2" disabled>Kamar Tidak Tersedia</button>
                    @endif
                </div>
            </div>
        </div>

        @if($relatedRooms->count())
        <div class="mt-5 pt-4">
            <h5 class="fw-bold mb-4">Kamar Serupa Lainnya</h5>
            <div class="row g-4">
                @foreach($relatedRooms as $related)
                    <div class="col-md-4">
                        <div class="card h-100 overflow-hidden">
                            <img src="{{ $related->main_image ? asset('storage/'.$related->main_image) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800' }}"
                                 class="w-100" style="height:180px;object-fit:cover;" alt="{{ $related->name }}">
                            <div class="card-body">
                                <h6 class="fw-bold">{{ $related->name }}</h6>
                                <p class="text-brand fw-bold mb-2">Rp{{ number_format($related->price_per_night, 0, ',', '.') }}/malam</p>
                                <a href="{{ route('rooms.show', $related) }}" class="btn btn-outline-primary btn-sm w-100">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection