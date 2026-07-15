@extends('layouts.app')

@section('page-title', 'Kelola Barang Ditemukan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Kelola Barang Ditemukan</h2>
        <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola daftar barang yang telah ditemukan.</p>
    </div>
    <a href="{{ route('admin.found-items.create') }}" class="btn btn-accent">
        <i class="bi bi-plus-lg"></i> Tambah Barang Ditemukan
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.found-items.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Cari</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama barang, kategori, lokasi...">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Kategori</label>
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary" title="Cari">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($foundItems->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foundItems as $item)
                    @php
                        $statusLabels = [
                            'available' => 'Tersedia',
                            'claimed' => 'Diklaim',
                            'matched' => 'Cocok',
                        ];
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $item->image ? Storage::url($item->image) : 'https://placehold.co/50x50' }}" alt="foto" width="50" height="50" class="rounded" style="object-fit:cover">
                        </td>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $item->title }}</td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->location }}</td>
                        <td>{{ $item->date?->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $item->status }}">{{ $statusLabels[$item->status] ?? ucfirst($item->status) }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('admin.found-items.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.found-items.edit', $item) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.found-items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus barang ditemukan ini?')">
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
            {{ $foundItems->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-3" style="color:var(--neutral-500)">Belum ada barang ditemukan.</p>
            <a href="{{ route('admin.found-items.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg"></i> Tambah Barang Ditemukan
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
