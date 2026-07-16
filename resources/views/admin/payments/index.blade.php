@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Pembayaran</h5>
        <form method="GET">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="verified" {{ request('status')=='verified'?'selected':'' }}>Verified</option>
                <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
            </select>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Jumlah</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td><small>{{ $payment->booking->booking_code }}</small></td>
                        <td>{{ $payment->booking->user->name ?? '-' }}</td>
                        <td>{{ $payment->booking->room->name ?? '-' }}</td>
                        <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ asset('storage/'.$payment->proof_image) }}" target="_blank">
                                <img src="{{ asset('storage/'.$payment->proof_image) }}" style="width:50px;height:40px;object-fit:cover;border-radius:4px;">
                            </a>
                        </td>
                        <td>
                            @php
                                $color = match($payment->status) {
                                    'pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger', default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst($payment->status) }}</span>
                        </td>
                        <td class="text-end">
                            @if($payment->status === 'pending')
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#verifyModal{{ $payment->id }}"><i class="bi bi-check2"></i></button>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $payment->id }}"><i class="bi bi-x"></i></button>
                            @else
                                <span class="text-secondary small">-</span>
                            @endif
                        </td>
                    </tr>

                    {{-- MODAL VERIFY --}}
                    <div class="modal fade" id="verifyModal{{ $payment->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="verified">
                                    <div class="modal-header"><h5 class="modal-title">Verifikasi Pembayaran</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">Yakin ingin memverifikasi pembayaran untuk booking <strong>{{ $payment->booking->booking_code }}</strong>?</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Verifikasi</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL REJECT --}}
                    <div class="modal fade" id="rejectModal{{ $payment->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <div class="modal-header"><h5 class="modal-title">Tolak Pembayaran</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <label class="form-label">Alasan Penolakan</label>
                                        <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $payments->links() }}</div>
</div>
@endsection