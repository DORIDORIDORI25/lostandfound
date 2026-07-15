@extends('layouts.app')

@section('page-title', 'Sistem Klaim')

@push('styles')
<style>
    .qr-box { background: var(--neutral-50); border: 1px solid var(--neutral-200); border-radius: 8px; padding: 0.75rem; text-align: center; }
    .qr-box code { font-size: 0.75rem; word-break: break-all; color: var(--neutral-700); }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Sistem Klaim</h2>
        <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola pengajuan klaim barang dari user.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.claims.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                        <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-primary" title="Filter">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($claims->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang Hilang</th>
                        <th>Barang Ditemukan</th>
                        <th>User</th>
                        <th>Deskripsi Bukti</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($claims as $claim)
                    @php
                        $claimStatusLabels = [
                            'pending' => 'Menunggu',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp
                    <tr>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $claim->lostItem?->title ?? '-' }}</td>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $claim->foundItem?->title ?? '-' }}</td>
                        <td>
                            <div>{{ $claim->user?->name ?? '-' }}</div>
                            <small style="color:var(--neutral-500)">{{ $claim->user?->email ?? '' }}</small>
                        </td>
                        <td style="max-width:250px">
                            <small style="color:var(--neutral-600)">{{ \Illuminate\Support\Str::limit($claim->proof_description, 80) }}</small>
                        </td>
                        <td>
                            <span class="badge badge-{{ $claim->status }}">{{ $claimStatusLabels[$claim->status] ?? ucfirst($claim->status) }}</span>
                        </td>
                        <td class="text-end">
                            @if($claim->status === 'pending')
                            <div class="d-flex gap-1 justify-content-end">
                                <form method="POST" action="{{ route('admin.claims.approve', $claim) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.claims.reject', $claim) }}" class="d-inline" onsubmit="return confirm('Tolak klaim ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak">
                                        <i class="bi bi-x-circle"></i> Reject
                                    </button>
                                </form>
                            </div>
                            @elseif($claim->status === 'approved')
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#qrModal{{ $claim->id }}">
                                <i class="bi bi-qr-code"></i> QR Code
                            </button>
                            @else
                            <span class="text-muted" style="font-size:0.8rem">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $claims->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-clipboard-check" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada pengajuan klaim.</p>
        </div>
        @endif
    </div>
</div>

@foreach($claims->where('status', 'approved') as $claim)
<div class="modal fade" id="qrModal{{ $claim->id }}" tabindex="-1" aria-labelledby="qrModalLabel{{ $claim->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalLabel{{ $claim->id }}"><i class="bi bi-qr-code me-1"></i> QR Code Klaim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p style="color:var(--neutral-500);font-size:0.875rem">Klaim untuk:</p>
                <p class="mb-3" style="font-weight:700;color:var(--neutral-800)">{{ $claim->lostItem?->title }} &harr;; {{ $claim->foundItem?->title }}</p>
                <div class="qr-box mb-3">
                    <div class="d-flex align-items-center justify-content-center mb-2" style="height:180px">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($claim->qr_code) }}" alt="QR Code" width="180" height="180" class="rounded">
                    </div>
                    <code>{{ $claim->qr_code }}</code>
                </div>
                <small class="text-muted d-block">Tunjukkan QR code ini saat pengambilan barang.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
