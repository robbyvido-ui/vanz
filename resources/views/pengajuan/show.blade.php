@extends('layouts.app')

@section('page-title', 'Detail Pengajuan')

@section('extra-styles')
<style>
    .detail-card {
        background: var(--card);
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 22px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-header h2 {
        margin: 0 0 8px;
        font-size: 1.6rem;
    }

    .detail-header .meta {
        color: #6b7280;
        font-size: 0.95rem;
    }

    .detail-header .pengaju {
        text-align: right;
    }

    .detail-body {
        display: grid;
        grid-template-columns: 1fr 280px;
        gap: 22px;
    }

    .detail-content h4 {
        margin-top: 0;
        margin-bottom: 12px;
        color: #374151;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 16px;
    }

    .status-pending {
        background: #fff7ed;
        color: #92400e;
    }

    .status-approved {
        background: #ecfdf5;
        color: #166534;
    }

    .status-rejected {
        background: #fff1f2;
        color: #9f1239;
    }

    .detail-text {
        color: #374151;
        line-height: 1.6;
        white-space: pre-line;
        margin: 0 0 16px;
    }

    .file-section {
        background: #f9fafb;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 16px;
    }

    .file-section a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }

    .file-section a:hover {
        text-decoration: underline;
    }

    .action-buttons {
        background: var(--card);
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .action-buttons form {
        margin-bottom: 10px;
    }

    .action-buttons form:last-child {
        margin-bottom: 0;
    }

    .action-buttons button {
        width: 100%;
    }

    .admin-only {
        color: #6b7280;
        font-size: 0.95rem;
        text-align: center;
        padding: 16px;
        background: #f9fafb;
        border-radius: 8px;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 16px;
        color: #2563eb;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .detail-body {
            grid-template-columns: 1fr;
        }

        .detail-header {
            flex-direction: column;
        }

        .detail-header .pengaju {
            text-align: left;
            margin-top: 12px;
        }
    }
</style>
@endsection

@section('content')
<a href="{{ route('pengajuan.index') }}" class="back-link">← Kembali ke Daftar</a>

<div class="detail-card">
    <div class="detail-header">
        <div>
            <h2>{{ $pengajuan->judul }}</h2>
            <div class="meta">
                Jenis: <strong>{{ $pengajuan->jenis }}</strong><br>
                Tanggal: <strong>{{ $pengajuan->created_at->format('d/m/Y H:i') }}</strong>
            </div>
        </div>
        <div class="pengaju">
            <strong>Pengaju:</strong><br>
            {{ $pengajuan->user->name ?? '—' }}
        </div>
    </div>

    <div class="detail-body">
        <div class="detail-content">
            @if($pengajuan->status === 'Menunggu')
                <span class="status-badge status-pending">⏳ Menunggu Verifikasi</span>
            @elseif($pengajuan->status === 'Disetujui')
                <span class="status-badge status-approved">✓ Disetujui</span>
            @else
                <span class="status-badge status-rejected">✗ Ditolak</span>
            @endif

            <h4>Deskripsi</h4>
            <p class="detail-text">{{ $pengajuan->deskripsi }}</p>

            @if($pengajuan->file_path)
                <div class="file-section">
                    <h4 style="margin:0 0 8px">📎 File Pendukung</h4>
                    <a href="{{ asset('storage/' . $pengajuan->file_path) }}" target="_blank" download>
                        Lihat / Unduh File
                    </a>
                </div>
            @endif

            <div style="background:#f0f9ff;padding:12px 16px;border-radius:8px;border-left:4px solid #3b82f6;color:#1e40af;font-size:0.95rem">
                📌 Pengajuan ini dibuat pada {{ $pengajuan->created_at->format('d M Y \p\u\k\u\l H:i') }}
            </div>
        </div>

        <div class="action-buttons">
            @if(auth()->check() && auth()->user()->is_admin)
                <h4 style="margin-top:0">Tindakan Admin</h4>
                @if($pengajuan->status === 'Menunggu')
                    <form method="POST" action="{{ route('pengajuan.approve', $pengajuan->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success">✓ Setujui</button>
                    </form>
                    <form method="POST" action="{{ route('pengajuan.reject', $pengajuan->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">✗ Tolak</button>
                    </form>
                @else
                    <div style="color:#6b7280;font-size:0.95rem;text-align:center">
                        Status sudah <strong>{{ strtolower($pengajuan->status) }}</strong><br>
                        <small>Tidak dapat diubah</small>
                    </div>
                @endif
            @else
                <div class="admin-only">
                    🔒 Tindakan verifikasi hanya untuk admin
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
