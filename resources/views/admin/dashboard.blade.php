@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- STAT CARDS --}}
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Pengguna</small>
                    <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                    <i class="bi bi-people fs-4 text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Kamar</small>
                    <h3 class="fw-bold mb-0">{{ $totalRooms }}</h3>
                </div>
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                    <i class="bi bi-door-closed fs-4 text-info"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Booking</small>
                    <h3 class="fw-bold mb-0">{{ $totalBookings }}</h3>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                    <i class="bi bi-journal-check fs-4 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Pendapatan</small>
                    <h5 class="fw-bold mb-0">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</h5>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                    <i class="bi bi-cash-stack fs-4 text-success"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-calendar-day fs-2 text-brand"></i>
                <div>
                    <small class="text-secondary">Booking Hari Ini</small>
                    <h4 class="fw-bold mb-0">{{ $bookingsToday }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-calendar-month fs-2 text-brand"></i>
                <div>
                    <small class="text-secondary">Booking Bulan Ini</small>
                    <h4 class="fw-bold mb-0">{{ $bookingsThisMonth }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CHARTS --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Booking Bulanan ({{ date('Y') }})</h6>
            <canvas id="bookingChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Pendapatan Bulanan ({{ date('Y') }})</h6>
            <canvas id="revenueChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Tipe Kamar Terpopuler</h6>
            @if($popularRoomTypes->isEmpty())
                <p class="text-secondary text-center py-4">Belum ada data booking.</p>
            @else
                <canvas id="roomTypeChart" height="220"></canvas>
            @endif
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Booking Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tamu</th>
                            <th>Kamar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBookings as $booking)
                            <tr>
                                <td><small>{{ $booking->booking_code }}</small></td>
                                <td>{{ $booking->user->name ?? '-' }}</td>
                                <td>{{ $booking->room->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $color = match($booking->status) {
                                            'pending' => 'warning', 'confirmed' => 'info', 'check_in' => 'primary',
                                            'check_out' => 'success', 'cancelled' => 'danger', default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada booking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Booking Chart
    new Chart(document.getElementById('bookingChart'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                label: 'Jumlah Booking',
                data: {!! json_encode($bookingChartData) !!},
                backgroundColor: '#0d5eff',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($revenueChartData) !!},
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,0.1)',
                fill: true,
                tension: 0.3,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return 'Rp' + value.toLocaleString('id-ID'); }
                    }
                }
            }
        }
    });

    @if($popularRoomTypes->isNotEmpty())
    // Room Type Popularity Chart
    new Chart(document.getElementById('roomTypeChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($popularRoomTypes->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($popularRoomTypes->pluck('total')) !!},
                backgroundColor: ['#0d5eff', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'],
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
    @endif
</script>
@endpush