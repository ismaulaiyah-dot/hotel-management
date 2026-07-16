<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Grand Hotel') - Sistem Manajemen Hotel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fb;
            color: #2b2f38;
        }
        :root {
            --brand-blue: #0d5eff;
            --brand-blue-dark: #0a44c2;
            --brand-gray: #f1f3f6;
        }
        .navbar-brand span { color: var(--brand-blue); font-weight: 700; }
        .btn-brand {
            background-color: var(--brand-blue);
            border-color: var(--brand-blue);
            color: #fff;
        }
        .btn-brand:hover {
            background-color: var(--brand-blue-dark);
            border-color: var(--brand-blue-dark);
            color: #fff;
        }
        .text-brand { color: var(--brand-blue) !important; }
        .bg-brand { background-color: rgba(13, 94, 255, var(--bs-bg-opacity, 1)) !important; }
        .section-title {
            font-weight: 700;
            position: relative;
            margin-bottom: 2rem;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--brand-blue);
            margin-top: 10px;
            border-radius: 2px;
        }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-radius: 12px; }
        footer a { color: #cfd8e3; text-decoration: none; }
        footer a:hover { color: #fff; }

        /* NAVBAR HOVER & ACTIVE EFFECT */
        .navbar-nav .nav-link {
            position: relative;
            font-weight: 500;
            color: #495057;
            padding: 0.5rem 0.9rem;
            transition: color 0.25s ease;
        }
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0.1rem;
            height: 2px;
            background: var(--brand-blue);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.25s ease;
        }
        .navbar-nav .nav-link:hover {
            color: var(--brand-blue);
        }
        .navbar-nav .nav-link:hover::after {
            transform: scaleX(1);
        }
        .navbar-nav .nav-link.active {
            color: var(--brand-blue);
            font-weight: 600;
        }
        .navbar-nav .nav-link.active::after {
            transform: scaleX(1);
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            <i class="bi bi-building text-brand"></i> Grand<span>Hotel</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}#about">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">Kamar</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#gallery">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#testimonials">Testimoni</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Kontak</a></li>

                @guest
                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-brand btn-sm px-3">Daftar</a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i> {{ Str::limit(auth()->user()->name, 15) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profil Saya</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('bookings.index') }}"><i class="bi bi-journal-bookmark me-2"></i>Booking Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profil Saya</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-dark text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-building"></i> GrandHotel</h5>
                <p class="text-secondary">Pengalaman menginap terbaik dengan pelayanan profesional dan fasilitas modern untuk kenyamanan Anda.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Tautan Cepat</h6>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('rooms.index') }}">Daftar Kamar</a></li>
                    <li><a href="{{ route('home') }}#testimonials">Testimoni</a></li>
                    <li><a href="{{ route('home') }}#contact">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Kontak Kami</h6>
                <ul class="list-unstyled text-secondary">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Jl. Sudirman No. 123, Surabaya</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>+62 812 3456 7890</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@grandhotel.com</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center text-secondary mb-0">&copy; {{ date('Y') }} GrandHotel. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), timer: 3000, showConfirmButton: false });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')) });
    @endif
</script>

@stack('scripts')
</body>
</html>