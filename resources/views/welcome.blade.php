@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- HERO SECTION --}}
<section class="position-relative text-white d-flex align-items-center" style="min-height: 90vh; background: linear-gradient(rgba(10,20,40,0.65), rgba(10,20,40,0.75)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1600') center/cover no-repeat;">
    <div class="container py-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge bg-brand px-3 py-2 mb-3 fs-6"><i class="bi bi-star-fill me-1"></i> Hotel Bintang 5</span>
                <h1 class="display-4 fw-bold mb-3">Kenyamanan Menginap Terbaik untuk Anda</h1>
                <p class="lead mb-4 text-white-50">Nikmati pengalaman menginap mewah dengan pelayanan profesional, fasilitas lengkap, dan suasana yang menenangkan di GrandHotel.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('rooms.index') }}" class="btn btn-brand btn-lg px-4"><i class="bi bi-door-open me-1"></i> Lihat Kamar</a>
                    <a href="#about" class="btn btn-outline-light btn-lg px-4">Selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROFIL HOTEL --}}
<section id="about" class="py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://placehold.co/800x600/0d5eff/ffffff?text=Foto+Hotel" class="img-fluid rounded-4 shadow w-100" style="height:400px;object-fit:cover;" alt="Profil Hotel">
            </div>
            <div class="col-lg-6">
                <h6 class="text-brand fw-bold text-uppercase">Tentang Kami</h6>
                <h2 class="section-title">Pengalaman Menginap yang Tak Terlupakan</h2>
                <p class="text-secondary">GrandHotel telah melayani ribuan tamu dari seluruh dunia dengan standar pelayanan hotel bintang 5. Kami menghadirkan kombinasi kenyamanan modern, desain elegan, dan keramahan khas Indonesia.</p>
                <div class="row g-3 mt-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-award fs-3 text-brand"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">15+ Tahun</h6>
                                <small class="text-secondary">Pengalaman</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-emoji-smile fs-3 text-brand"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">10.000+</h6>
                                <small class="text-secondary">Tamu Puas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FASILITAS UNGGULAN --}}
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-brand fw-bold text-uppercase">Fasilitas Unggulan</h6>
            <h2 class="fw-bold">Kenyamanan yang Kami Tawarkan</h2>
        </div>
        <div class="row g-4">
            @forelse($facilities as $facility)
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 text-center p-4">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-brand bg-opacity-10" style="width:70px;height:70px;">
                            <i class="bi {{ $facility->icon ?? 'bi-check-circle' }} fs-3 text-brand"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ $facility->name }}</h6>
                    </div>
                </div>
            @empty
                <p class="text-center text-secondary">Belum ada data fasilitas.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- DAFTAR KAMAR --}}
<section id="rooms" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-brand fw-bold text-uppercase">Akomodasi</h6>
            <h2 class="fw-bold">Pilihan Kamar Terbaik</h2>
        </div>
        <div class="row g-4">
            @forelse($rooms as $room)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 overflow-hidden">
                        <img src="{{ $room->main_image ? asset('storage/'.$room->main_image) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800' }}"
                             class="w-100" style="height:220px;object-fit:cover;" alt="{{ $room->name }}">
                        <div class="card-body">
                            <span class="badge bg-brand bg-opacity-10 text-brand mb-2">{{ $room->roomType->name ?? '-' }}</span>
                            <h5 class="fw-bold">{{ $room->name }}</h5>
                            <p class="text-secondary small mb-2"><i class="bi bi-people me-1"></i> {{ $room->capacity }} Tamu</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <span class="fw-bold fs-5 text-brand">Rp{{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                    <small class="text-secondary">/malam</small>
                                </div>
                                <a href="{{ route('rooms.show', $room) }}" class="btn btn-brand btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-secondary">Belum ada kamar tersedia saat ini.</p>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary px-4">Lihat Semua Kamar <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- TESTIMONI --}}
<section id="testimonials" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-brand fw-bold text-uppercase">Testimoni</h6>
            <h2 class="fw-bold">Apa Kata Tamu Kami</h2>
        </div>
        <div class="row g-4">
            @forelse($testimonials as $testimonial)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 p-4">
                        <div class="mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $testimonial->rating ? '-fill' : '' }} text-warning"></i>
                            @endfor
                        </div>
                        <p class="text-secondary fst-italic">"{{ $testimonial->message }}"</p>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <div class="rounded-circle bg-brand bg-opacity-10 d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                <i class="bi bi-person-fill text-brand"></i>
                            </div>
                            <h6 class="mb-0 fw-bold">{{ $testimonial->name }}</h6>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-secondary">Belum ada testimoni.</p>
            @endforelse
        </div>

        @auth
        <div class="text-center mt-5">
            <button class="btn btn-brand px-4" data-bs-toggle="modal" data-bs-target="#testimonialModal">
                <i class="bi bi-chat-left-text me-1"></i> Tulis Testimoni Anda
            </button>
        </div>
        @endauth
    </div>
</section>

{{-- GALERI --}}
<section id="gallery" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-brand fw-bold text-uppercase">Galeri</h6>
            <h2 class="fw-bold">Momen di GrandHotel</h2>
        </div>
        <div class="row g-3">
            @forelse($galleries as $gallery)
                <div class="col-6 col-md-3">
                    <img src="{{ asset('storage/'.$gallery->image) }}" class="img-fluid rounded-3 shadow-sm" style="height:180px;width:100%;object-fit:cover;" alt="{{ $gallery->title }}">
                </div>
            @empty
                <p class="text-center text-secondary">Belum ada foto galeri.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- KONTAK --}}
<section id="contact" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-brand fw-bold text-uppercase">Kontak</h6>
            <h2 class="fw-bold">Hubungi Kami</h2>
        </div>
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="d-flex gap-3 mb-4">
                    <i class="bi bi-geo-alt-fill fs-4 text-brand"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Alamat</h6>
                        <p class="text-secondary mb-0">Jl. Sudirman No. 123, Surabaya, Jawa Timur</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <i class="bi bi-telephone-fill fs-4 text-brand"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Telepon</h6>
                        <p class="text-secondary mb-0">+62 812 3456 7890</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <i class="bi bi-envelope-fill fs-4 text-brand"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="text-secondary mb-0">info@grandhotel.com</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card p-4">
                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subjek</label>
                                <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}">
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Pesan</label>
                                <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-brand px-4"><i class="bi bi-send me-1"></i> Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@auth
@push('scripts')
<div class="modal fade" id="testimonialModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('testimonials.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tulis Testimoni</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="5">5 - Sangat Puas</option>
                            <option value="4">4 - Puas</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Kurang</option>
                            <option value="1">1 - Tidak Puas</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan Testimoni</label>
                        <textarea name="message" class="form-control" rows="4" required maxlength="500"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
@endauth