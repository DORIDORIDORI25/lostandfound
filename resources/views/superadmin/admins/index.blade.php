@extends('layouts.app')

@section('page-title', 'Kelola Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Kelola Admin</h2>
        <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola daftar admin pada sistem.</p>
    </div>
    <a href="{{ route('superadmin.admins.create') }}" class="btn btn-accent">
        <i class="bi bi-plus-lg"></i> Tambah Admin
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('superadmin.admins.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-9">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Cari</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama atau email admin...">
                </div>
                <div class="col-md-3 d-grid">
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
        @if($admins->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar" style="width:36px;height:36px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                                <span style="font-weight:600;color:var(--neutral-800)">{{ $admin->name }}</span>
                            </div>
                        </td>
                        <td style="color:var(--neutral-600)">{{ $admin->email }}</td>
                        <td><small style="color:var(--neutral-500)">{{ $admin->created_at->format('d M Y') }}</small></td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('superadmin.admins.edit', $admin) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('superadmin.admins.destroy', $admin) }}" class="d-inline" onsubmit="return confirm('Hapus admin ini? Tindakan ini tidak dapat dibatalkan.')">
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
            {{ $admins->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-person-gear" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-3" style="color:var(--neutral-500)">Belum ada admin terdaftar.</p>
            <a href="{{ route('superadmin.admins.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg"></i> Tambah Admin
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
