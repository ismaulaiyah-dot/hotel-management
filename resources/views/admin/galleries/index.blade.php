@extends('layouts.admin')

@section('title', 'Galeri')
@section('page-title', 'Galeri')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Kelola Galeri Foto</h5>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-circle me-1"></i> Tambah Foto
        </a>
    </div>

    <div class="row g-3">
        @forelse($galleries as $gallery)
            <div class="col-md-3 col-6">
                <div class="card overflow-hidden h-100">
                    <img src="{{ asset('storage/'.$gallery->image) }}" style="height:150px;object-fit:cover;" class="w-100">
                    <div class="p-2 d-flex justify-content-between align-items-center">
                        <small class="text-secondary text-truncate">{{ $gallery->title ?? 'Tanpa judul' }}</small>
                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" id="delete-gallery-{{ $gallery->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-gallery-{{ $gallery->id }}')"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-secondary py-4">Belum ada foto galeri.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $galleries->links() }}</div>
</div>
@endsection