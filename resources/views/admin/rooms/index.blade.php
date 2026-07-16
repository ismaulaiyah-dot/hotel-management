@extends('layouts.admin')

@section('title', 'Kamar')
@section('page-title', 'Kamar')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Kamar</h5>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kamar
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>No. Kamar</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Harga/Malam</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td>
                            <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : 'https://placehold.co/80x60/e9ecef/6c757d?text=No+Img' }}"
                                 style="width:60px;height:45px;object-fit:cover;border-radius:6px;">
                        </td>
                        <td class="fw-semibold">{{ $room->room_number }}</td>
                        <td>{{ $room->name }}</td>
                        <td><span class="badge bg-brand bg-opacity-10 text-brand">{{ $room->roomType->name ?? '-' }}</span></td>
                        <td>Rp{{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                        <td>{{ $room->capacity }} orang</td>
                        <td>
                            @php
                                $color = match($room->status) {
                                    'available' => 'success', 'unavailable' => 'danger', 'maintenance' => 'warning', default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst($room->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" id="delete-room-{{ $room->id }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-room-{{ $room->id }}')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $rooms->links() }}</div>
</div>
@endsection