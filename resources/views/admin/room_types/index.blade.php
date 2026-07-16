@extends('layouts.admin')

@section('title', 'Tipe Kamar')
@section('page-title', 'Tipe Kamar')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Tipe Kamar</h5>
        <a href="{{ route('admin.room-types.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-circle me-1"></i> Tambah Tipe Kamar
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Tipe</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Kamar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roomTypes as $index => $type)
                    <tr>
                        <td>{{ $roomTypes->firstItem() + $index }}</td>
                        <td class="fw-semibold">{{ $type->name }}</td>
                        <td>{{ Str::limit($type->description, 60) }}</td>
                        <td><span class="badge bg-info">{{ $type->rooms_count }} kamar</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.room-types.edit', $type) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.room-types.destroy', $type) }}" method="POST" id="delete-form-{{ $type->id }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-form-{{ $type->id }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data tipe kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $roomTypes->links() }}</div>
</div>
@endsection