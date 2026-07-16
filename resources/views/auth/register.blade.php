<x-guest-layout>
    <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
    <p class="text-secondary mb-4">Daftar sekarang untuk mulai memesan kamar impian Anda.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                   required autofocus autocomplete="name" placeholder="Nama lengkap Anda">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                   required autocomplete="username" placeholder="nama@email.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input id="password" type="password" name="password"
                       class="form-control form-control-lg @error('password') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="Minimal 8 karakter">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="Ulangi password">
                @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-brand btn-lg w-100 mb-3 mt-2">
            <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
        </button>

        <p class="text-center text-secondary mb-0">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>