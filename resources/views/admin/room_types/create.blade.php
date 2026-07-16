@extends('layouts.admin')

@section('title', 'Tambah Tipe Kamar')
@section('page-title', 'Tambah Tipe Kamar')

@section('content')
<div class="card p-4" style="max-width:700px;">
    <h5 class="fw-bold mb-4">Form Tambah Tipe Kamar</h5>

    <form method="POST" action="{{ route('admin.room-types.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Tipe Kamar</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-circle me-1"></i> Simpan</button>
            <a href="{{ route('admin.room-types.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection