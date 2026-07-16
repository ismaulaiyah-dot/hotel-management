@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')
@section('page-title', 'Tambah Fasilitas')

@section('content')
<div class="card p-4" style="max-width:600px;">
    <h5 class="fw-bold mb-4">Form Tambah Fasilitas</h5>

    <form method="POST" action="{{ route('admin.facilities.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Fasilitas</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Icon (Bootstrap Icons)</label>
            <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon') }}" placeholder="cth: bi-wifi">
            <small class="text-secondary">Lihat daftar ikon di <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></small>
            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-circle me-1"></i> Simpan</button>
            <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection