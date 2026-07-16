<x-guest-layout>
    <h4 class="fw-bold mb-1">Masuk ke Akun Anda</h4>
    <p class="text-secondary mb-4">Silakan masuk untuk melanjutkan pemesanan kamar Anda.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username" placeholder="nama@email.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                   required autocomplete="current-password" placeholder="Masukkan password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-brand btn-lg w-100 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>

        <p class="text-center text-secondary mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>