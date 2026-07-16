@extends('layouts.admin')

@section('title', 'Testimoni')
@section('page-title', 'Testimoni')

@section('content')
<div class="card p-4">
    <h5 class="fw-bold mb-4">Kelola Testimoni</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Rating</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                    <tr>
                        <td class="fw-semibold">{{ $testimonial->name }}</td>
                        <td>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $testimonial->rating ? '-fill' : '' }} text-warning"></i>
                            @endfor
                        </td>
                        <td>{{ Str::limit($testimonial->message, 60) }}</td>
                        <td>
                            @if($testimonial->is_published)
                                <span class="badge bg-success">Tampil</span>
                            @else
                                <span class="badge bg-secondary">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.testimonials.toggle', $testimonial) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $testimonial->is_published ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                    <i class="bi {{ $testimonial->is_published ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" id="delete-testi-{{ $testimonial->id }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-testi-{{ $testimonial->id }}')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data testimoni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $testimonials->links() }}</div>
</div>
@endsection