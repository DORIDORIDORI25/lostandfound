@extends('layouts.app')

@section('page-title', 'AI Matching')

@push('styles')
<style>
    .ai-result { transition: opacity 0.2s; }
    .ai-result.loading { opacity: 0.6; pointer-events: none; }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">AI Matching</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Jalankan pencocokan barang hilang dan ditemukan menggunakan AI.</p>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-info-circle me-1"></i> Tentang AI Matching</div>
    <div class="card-body">
        <div class="d-flex align-items-start gap-3">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary);width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0">
                <i class="bi bi-robot"></i>
            </div>
            <div>
                <p class="mb-1" style="font-weight:600;color:var(--neutral-800)">YOLOv8 + CLIP untuk pencocokan gambar</p>
                <p class="mb-0" style="color:var(--neutral-500);font-size:0.875rem">Sistem menggunakan model YOLOv8 untuk deteksi objek dan CLIP untuk ekstraksi fitur gambar, lalu menghitung cosine similarity untuk menentukan tingkat kecocokan antara barang hilang dan ditemukan.</p>
            </div>
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <span style="font-weight:600;color:var(--neutral-700)"><i class="bi bi-sliders me-1"></i> Threshold Kecocokan</span>
            <span class="badge bg-primary" style="font-size:0.9rem">{{ number_format((float) $threshold, 2) }}%</span>
        </div>
        <small class="text-muted d-block mt-1">Kecocokan dengan similarity di atas threshold akan otomatis dikonfirmasi.</small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-play-circle me-1"></i> Jalankan Matching</div>
            <div class="card-body">
                <form id="matchingForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:0.85rem">Pilih Barang Hilang <span class="text-danger">*</span></label>
                            <select name="lost_item_id" id="lostItemId" class="form-select" required>
                                <option value="">-- Pilih Barang Hilang --</option>
                                @foreach($lostItems as $item)
                                <option value="{{ $item->id }}">{{ $item->title }} ({{ $item->category }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:0.85rem">Pilih Barang Ditemukan <span class="text-danger">*</span></label>
                            <select name="found_item_id" id="foundItemId" class="form-select" required>
                                <option value="">-- Pilih Barang Ditemukan --</option>
                                @foreach($foundItems as $item)
                                <option value="{{ $item->id }}">{{ $item->title }} ({{ $item->category }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary" id="runMatchingBtn">
                            <i class="bi bi-play-fill"></i> Run Matching
                        </button>
                        <button type="button" class="btn btn-accent" id="runBatchBtn">
                            <i class="bi bi-collection-play"></i> Run Batch Matching
                        </button>
                    </div>
                </form>

                <div id="resultsArea" class="mt-4"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-lightbulb me-1"></i> Panduan</div>
            <div class="card-body" style="font-size:0.875rem;color:var(--neutral-600)">
                <p><strong style="color:var(--neutral-800)">Run Matching:</strong> Pilih satu barang hilang dan satu barang ditemukan, lalu jalankan untuk melihat skor similarity.</p>
                <p class="mb-0"><strong style="color:var(--neutral-800)">Run Batch Matching:</strong> Jalankan pencocokan untuk semua kombinasi barang hilang dan ditemukan sekaligus.</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-1"></i> Hasil Matching Terbaru</span>
        <a href="{{ route('admin.match-results') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if($recentMatches->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang Hilang</th>
                        <th>Barang Ditemukan</th>
                        <th style="width:200px">Similarity</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMatches as $match)
                    @php
                        $similarity = (float) $match->similarity;
                        $barColor = $similarity >= 85 ? 'var(--success)' : ($similarity >= 50 ? 'var(--accent)' : 'var(--error)');
                        $matchStatusLabels = [
                            'pending' => 'Menunggu',
                            'confirmed' => 'Dikonfirmasi',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp
                    <tr>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $match->lostItem?->title ?? '-' }}</td>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $match->foundItem?->title ?? '-' }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="similarity-bar flex-grow-1">
                                    <div class="similarity-fill" style="width: {{ $similarity }}%; background: {{ $barColor }};"></div>
                                </div>
                                <small style="font-weight:700;color:var(--neutral-800);min-width:45px">{{ number_format($similarity, 2) }}%</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $match->status }}">{{ $matchStatusLabels[$match->status] ?? ucfirst($match->status) }}</span>
                        </td>
                        <td class="text-end">
                            @if($match->status === 'pending')
                            <form method="POST" action="{{ route('admin.match.confirm', $match) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Konfirmasi">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.match.reject', $match) }}" class="d-inline" onsubmit="return confirm('Tolak kecocokan ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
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
            {{ $recentMatches->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-robot" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada hasil matching. Jalankan matching di atas.</p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const runUrl = "{{ route('admin.ai.run') }}";
    const batchUrl = "{{ route('admin.ai.batch') }}";

    function renderResult(data) {
        const similarity = parseFloat(data.similarity);
        const barColor = similarity >= 85 ? 'var(--success)' : (similarity >= 50 ? 'var(--accent)' : 'var(--error)');
        const statusBadge = data.status === 'confirmed' ? 'badge-confirmed' : (data.status === 'pending' ? 'badge-pending' : 'badge-rejected');

        return `
            <div class="border rounded p-3" style="border-color:var(--neutral-200)!important">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span style="font-weight:600;color:var(--neutral-800)"><i class="bi bi-check-circle text-success me-1"></i> Hasil Matching</span>
                    <span class="badge ${statusBadge}">${data.status_label ?? ucfirst(data.status)}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small style="color:var(--neutral-500)">Skor Kemiripan</small>
                    <small style="font-weight:700;color:var(--neutral-800)">${similarity.toFixed(2)}%</small>
                </div>
                <div class="similarity-bar">
                    <div class="similarity-fill" style="width:${similarity}%;background:${barColor};"></div>
                </div>
            </div>
        `;
    }

    function renderBatchResults(data) {
        let html = '<div class="border rounded p-3" style="border-color:var(--neutral-200)!important"><h6 class="mb-3"><i class="bi bi-collection-play text-success me-1"></i> Hasil Batch Matching</h6><div class="d-flex flex-column gap-2">';
        data.results.slice(0, 10).forEach(function(r) {
            const similarity = parseFloat(r.similarity);
            const barColor = similarity >= 85 ? 'var(--success)' : (similarity >= 50 ? 'var(--accent)' : 'var(--error)');
            const statusBadge = r.status === 'confirmed' ? 'badge-confirmed' : 'badge-pending';
            html += `
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div style="font-size:0.85rem">
                        <span style="font-weight:600;color:var(--neutral-800)">${r.lost_item}</span>
                        <i class="bi bi-arrow-left-right mx-1 text-muted"></i>
                        <span style="font-weight:600;color:var(--neutral-800)">${r.found_item}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="min-width:200px">
                        <div class="similarity-bar flex-grow-1">
                            <div class="similarity-fill" style="width:${similarity}%;background:${barColor};"></div>
                        </div>
                        <small style="font-weight:700;color:var(--neutral-800);min-width:45px">${similarity.toFixed(2)}%</small>
                        <span class="badge ${statusBadge}" style="min-width:80px">${r.status === 'confirmed' ? 'Dikonfirmasi' : 'Menunggu'}</span>
                    </div>
                </div>
            `;
        });
        html += `<small class="text-muted mt-2">Menampilkan ${Math.min(10, data.results.length)} dari ${data.results.length} hasil.</small></div></div>`;
        return html;
    }

    document.getElementById('matchingForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('runMatchingBtn');
        const resultsArea = document.getElementById('resultsArea');
        const lostId = document.getElementById('lostItemId').value;
        const foundId = document.getElementById('foundItemId').value;

        if (!lostId || !foundId) {
            resultsArea.innerHTML = '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Pilih barang hilang dan ditemukan terlebih dahulu.</div>';
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
        resultsArea.innerHTML = '<div class="text-center py-3"><span class="spinner-border text-primary"></span><p class="mt-2 mb-0 text-muted">Menjalankan AI matching...</p></div>';

        fetch(runUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                lost_item_id: lostId,
                found_item_id: foundId,
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                resultsArea.innerHTML = renderResult(data);
            } else {
                resultsArea.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Gagal menjalankan matching.</div>';
            }
        })
        .catch(err => {
            resultsArea.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Terjadi kesalahan. Coba lagi.</div>';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-play-fill"></i> Run Matching';
        });
    });

    document.getElementById('runBatchBtn').addEventListener('click', function() {
        const btn = document.getElementById('runBatchBtn');
        const resultsArea = document.getElementById('resultsArea');

        if (!confirm('Jalankan batch matching untuk semua kombinasi? Ini mungkin membutuhkan waktu.')) return;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
        resultsArea.innerHTML = '<div class="text-center py-3"><span class="spinner-border text-accent"></span><p class="mt-2 mb-0 text-muted">Menjalankan batch matching...</p></div>';

        fetch(batchUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                resultsArea.innerHTML = renderBatchResults(data);
            } else {
                resultsArea.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Gagal menjalankan batch matching.</div>';
            }
        })
        .catch(err => {
            resultsArea.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Terjadi kesalahan. Coba lagi.</div>';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-collection-play"></i> Run Batch Matching';
        });
    });

    function ucfirst(str) {
        return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
    }
</script>
@endpush
