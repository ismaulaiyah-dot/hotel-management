@extends('layouts.admin')

@section('title', 'Fasilitas')
@section('page-title', 'Fasilitas')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Fasilitas</h5>
        <a href="{{ route('admin.facilities.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-circle me-1"></i> Tambah Fasilitas
        </a>
    </div>

    <div class="row g-3">
        @forelse($facilities as $facility)
            <div class="col-md-4 col-lg-3">
                <div class="card p-3 text-center h-100">
                    <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle bg-brand bg-opacity-10" style="width:55px;height:55px;">
                        <i class="bi {{ $facility->icon ?? 'bi-check-circle' }} fs-4 text-brand"></i>
                    </div>
                    <h6 class="fw-semibold mb-2">{{ $facility->name }}</h6>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" id="delete-facility-{{ $facility->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-facility-{{ $facility->id }}')"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-secondary py-4">Belum ada data fasilitas.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $facilities->links() }}</div>
</div>
@endsection