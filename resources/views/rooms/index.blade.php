@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-brand fw-bold text-uppercase">Akomodasi</h6>
            <h2 class="fw-bold">Semua Kamar Tersedia</h2>
        </div>

        {{-- FILTER --}}
        <div class="card p-4 mb-5">
            <form method="GET" action="{{ route('rooms.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tipe Kamar</label>
                    <select name="room_type_id" class="form-select">
                        <option value="">Semua Tipe</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ request('room_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kapasitas Min.</label>
                    <input type="number" name="capacity" class="form-control" min="1" value="{{ request('capacity') }}" placeholder="cth: 2">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Maks./Malam</label>
                    <input type="number" name="max_price" class="form-control" min="0" value="{{ request('max_price') }}" placeholder="cth: 500000">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-brand w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                </div>
            </form>
        </div>

        {{-- LIST KAMAR --}}
        <div class="row g-4">
            @forelse($rooms as $room)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 overflow-hidden">
                        <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800' }}"
                             class="w-100" style="height:220px;object-fit:cover;" alt="{{ $room->name }}">
                        <div class="card-body">
                            <span class="badge bg-brand bg-opacity-10 text-brand mb-2">{{ $room->roomType->name ?? '-' }}</span>
                            <h5 class="fw-bold">{{ $room->name }}</h5>
                            <p class="text-secondary small mb-1"><i class="bi bi-hash"></i> Kamar {{ $room->room_number }}</p>
                            <p class="text-secondary small mb-2"><i class="bi bi-people me-1"></i> {{ $room->capacity }} Tamu</p>
                            <div class="mb-2">
                                @foreach($room->facilities->take(3) as $facility)
                                    <span class="badge bg-light text-dark border me-1"><i class="bi {{ $facility->icon ?? 'bi-check' }}"></i> {{ $facility->name }}</span>
                                @endforeach
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <span class="fw-bold fs-5 text-brand">Rp{{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                    <small class="text-secondary">/malam</small>
                                </div>
                                <a href="{{ route('rooms.show', $room) }}" class="btn btn-brand btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-door-closed fs-1 text-secondary"></i>
                    <p class="text-secondary mt-2">Tidak ada kamar yang sesuai dengan filter Anda.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $rooms->links() }}
        </div>
    </div>
</section>
@endsection