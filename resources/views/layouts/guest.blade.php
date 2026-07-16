<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GrandHotel') }} - Autentikasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(10,20,40,0.75), rgba(10,20,40,0.85)),
                        url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=1600') center/cover no-repeat fixed;
            padding: 2rem 1rem;
        }
        :root { --brand-blue: #0d5eff; --brand-blue-dark: #0a44c2; }
        .auth-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            overflow: hidden;
            max-width: 960px;
            width: 100%;
        }
        .auth-side {
            background: linear-gradient(160deg, var(--brand-blue), var(--brand-blue-dark));
            color: #fff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100%;
        }
        .auth-form { padding: 3rem 2.5rem; }
        .btn-brand { background-color: var(--brand-blue); border-color: var(--brand-blue); color: #fff; }
        .btn-brand:hover { background-color: var(--brand-blue-dark); border-color: var(--brand-blue-dark); color: #fff; }
        .form-control:focus { border-color: var(--brand-blue); box-shadow: 0 0 0 .2rem rgba(13,94,255,0.15); }
        .text-brand { color: var(--brand-blue) !important; }
        a { color: var(--brand-blue); }
        .feature-list li { margin-bottom: .9rem; display:flex; align-items:center; gap:.6rem; }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="row g-0">
            <div class="col-lg-5 d-none d-lg-block">
                <div class="auth-side">
                    <a href="{{ route('home') }}" class="text-white text-decoration-none mb-4 d-inline-flex align-items-center gap-2 fs-4 fw-bold">
                        <i class="bi bi-building"></i> GrandHotel
                    </a>
                    <h3 class="fw-bold mb-3">Selamat Datang Kembali</h3>
                    <p class="text-white-50 mb-4">Kelola pemesanan kamar Anda dengan mudah dan nikmati pengalaman menginap terbaik bersama kami.</p>
                    <ul class="list-unstyled feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> Booking kamar online 24 jam</li>
                        <li><i class="bi bi-check-circle-fill"></i> Riwayat pemesanan lengkap</li>
                        <li><i class="bi bi-check-circle-fill"></i> Verifikasi pembayaran cepat</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="auth-form">
                    <div class="d-lg-none text-center mb-4">
                        <a href="{{ route('home') }}" class="text-decoration-none fs-4 fw-bold text-dark">
                            <i class="bi bi-building text-brand"></i> Grand<span class="text-brand">Hotel</span>
                        </a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>