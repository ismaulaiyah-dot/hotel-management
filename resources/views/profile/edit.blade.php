@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<section class="py-5">
    <div class="container py-4">
        <h2 class="fw-bold mb-4"><i class="bi bi-person-gear text-brand me-2"></i>Profil Saya</h2>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Informasi Profil</h5>
                    <p class="text-secondary small mb-4">Perbarui informasi profil dan alamat email akun Anda.</p>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. HP</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Alamat</label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $user->address) }}">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Foto Profil</label>
                                <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept=".jpg,.jpeg,.png">
                                @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="alert alert-warning mt-3">
                                Email Anda belum terverifikasi.
                                <button form="send-verification" class="btn btn-link p-0 align-baseline">Kirim ulang email verifikasi.</button>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-brand mt-4"><i class="bi bi-check-circle me-1"></i> Simpan Perubahan</button>

                        @if (session('status') === 'profile-updated')
                            <span class="text-success ms-2"><i class="bi bi-check-circle"></i> Tersimpan.</span>
                        @endif
                    </form>
                </div>

                <div class="card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Ubah Password</h5>
                    <p class="text-secondary small mb-4">Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                                @error('current_password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Password Baru</label>
                                <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                                @error('password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror">
                                @error('password_confirmation', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brand mt-4"><i class="bi bi-key me-1"></i> Update Password</button>
                    </form>
                </div>

                <div class="card p-4 border-danger">
                    <h5 class="fw-bold mb-3 text-danger">Hapus Akun</h5>
                    <p class="text-secondary small mb-4">Setelah akun dihapus, semua data akan dihapus permanen. Unduh data penting sebelum menghapus akun.</p>

                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        <i class="bi bi-trash me-1"></i> Hapus Akun
                    </button>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 text-center">
                    <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://placehold.co/200x200/0d5eff/ffffff?text='.substr($user->name,0,1) }}"
                         class="rounded-circle mx-auto mb-3" style="width:120px;height:120px;object-fit:cover;">
                    <h6 class="fw-bold mb-0">{{ $user->name }}</h6>
                    <small class="text-secondary">{{ $user->email }}</small>
                    <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-secondary' }} mt-2">{{ ucfirst($user->role->name ?? '-') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Konfirmasi Hapus Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tindakan ini tidak dapat dibatalkan. Masukkan password Anda untuk konfirmasi.</p>
                    <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Password">
                    @error('password', 'userDeletion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus Akun Saya</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection