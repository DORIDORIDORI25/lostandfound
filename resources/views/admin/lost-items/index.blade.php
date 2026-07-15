@extends('layouts.app')

@section('page-title', 'Kelola Laporan Barang Hilang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Kelola Laporan Barang Hilang</h2>
        <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Verifikasi dan kelola semua laporan barang hilang dari user.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.lost-items.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Cari</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama barang, kategori, lokasi, pelapor...">
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Kategori</label>
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                        <option value="verified" @selected(request('status') === 'verified')>Diverifikasi</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                        <option value="matched" @selected(request('status') === 'matched')>Cocok</option>
                        <option value="claimed" @selected(request('status') === 'claimed')>Diklaim</option>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary" title="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($lostItems->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Barang</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lostItems as $item)
                    @php
                        $statusLabels = [
                            'pending' => 'Menunggu',
                            'verified' => 'Diverifikasi',
                            'rejected' => 'Ditolak',
                            'matched' => 'Cocok',
                            'claimed' => 'Diklaim',
                        ];
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $item->image ? Storage::url($item->image) : 'https://placehold.co/50x50' }}" alt="foto" width="50" height="50" class="rounded" style="object-fit:cover">
                        </td>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $item->title }}</td>
                        <td>{{ $item->user?->name ?? '-' }}</td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->location }}</td>
                        <td>{{ $item->date?->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $item->status }}">{{ $statusLabels[$item->status] ?? ucfirst($item->status) }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('admin.lost-items.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($item->status === 'pending' || $item->status === 'rejected')
                                <form method="POST" action="{{ route('admin.lost-items.verify', $item) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Verifikasi">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                @endif
                                @if($item->status === 'pending' || $item->status === 'verified')
                                <form method="POST" action="{{ route('admin.lost-items.reject', $item) }}" class="d-inline" onsubmit="return confirm('Tolak laporan ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Tolak">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('admin.lost-items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $lostItems->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-0" style="color:var(--neutral-500)">Tidak ada laporan ditemukan.</p>
        </div>
        @endif
    </div>
</div>
@endsection
