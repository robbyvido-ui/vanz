@extends('layouts.app')

@section('page-title', 'Detail Laporan')

@section('content')
<a href="{{ route('laporan.index') }}" class="back-link">← Kembali ke Daftar</a>

<div style="background: var(--card); border-radius: 18px; padding: 22px; box-shadow: 0 8px 20px rgba(0,0,0,0.08);">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:22px;padding-bottom:16px;border-bottom:1px solid #f1f5f9">
        <div>
            <h2 style="margin:0 0 8px">{{ $laporan->judul }}</h2>
            <div style="color:#6b7280;font-size:0.95rem">
                Jenis: <strong>{{ $laporan->jenis }}</strong><br>
                Lokasi: <strong>{{ $laporan->lokasi ?? '—' }}</strong><br>
                Tanggal: <strong>{{ $laporan->created_at->format('d/m/Y H:i') }}</strong>
            </div>
        </div>
        <div style="text-align:right">
            <strong>Pelapor:</strong><br>
            {{ $laporan->user->name ?? '—' }}
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 280px;gap:22px">
        <div>
            @if($laporan->status === 'Diterima')
                <span class="badge badge-pending" style="font-size:0.95rem">⏳ Diterima</span>
            @elseif($laporan->status === 'Diverifikasi')
                <span class="badge" style="background:#fef3c7;color:#92400e;font-size:0.95rem">🔍 Diverifikasi</span>
            @elseif($laporan->status === 'Ditindaklanjuti')
                <span class="badge" style="background:#bfdbfe;color:#1e40af;font-size:0.95rem">⚙️ Ditindaklanjuti</span>
            @else
                <span class="badge badge-approved" style="font-size:0.95rem">✓ Selesai</span>
            @endif

            <h4 style="margin-top:16px;margin-bottom:12px">Deskripsi</h4>
            <p style="color:#374151;line-height:1.6;white-space:pre-line;margin:0">{{ $laporan->deskripsi }}</p>

            @if($laporan->file_path)
                <div style="background:#f9fafb;padding:16px;border-radius:8px;margin-top:16px">
                    <h4 style="margin-top:0;margin-bottom:8px">📎 Bukti Pendukung</h4>
                    <a href="{{ asset('storage/' . $laporan->file_path) }}" target="_blank" download style="color:#2563eb;text-decoration:none;font-weight:600">
                        Lihat / Unduh File
                    </a>
                </div>
            @endif

            <div style="background:#f0f9ff;padding:12px 16px;border-radius:8px;border-left:4px solid #3b82f6;color:#1e40af;font-size:0.95rem;margin-top:16px">
                📌 Laporan dibuat pada {{ $laporan->created_at->format('d M Y \p\u\k\u\l H:i') }}
            </div>
        </div>

        <div>
            @if(auth()->check() && auth()->user()->is_admin)
                <div style="background:var(--card);border-radius:12px;padding:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08)">
                    <h4 style="margin-top:0">Tindakan Admin</h4>
                    
                    <form method="POST" action="{{ route('laporan.update-status', $laporan->id) }}" style="margin-bottom:12px">
                        @csrf
                        <select name="status" style="width:100%;padding:8px;border:1px solid #d1d5db;border-radius:6px;margin-bottom:8px">
                            <option value="Diterima" @selected($laporan->status === 'Diterima')>Diterima</option>
                            <option value="Diverifikasi" @selected($laporan->status === 'Diverifikasi')>Diverifikasi</option>
                            <option value="Ditindaklanjuti" @selected($laporan->status === 'Ditindaklanjuti')>Ditindaklanjuti</option>
                            <option value="Selesai" @selected($laporan->status === 'Selesai')>Selesai</option>
                        </select>
                        <button type="submit" class="btn btn-primary" style="width:100%;padding:8px;font-size:0.9rem">Update Status</button>
                    </form>
                </div>
            @else
                <div style="background:#f9fafb;padding:16px;border-radius:8px;color:#6b7280;font-size:0.95rem;text-align:center">
                    🔒 Tindakan hanya untuk admin
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .back-link {
        display: inline-block;
        margin-bottom: 16px;
        color: #2563eb;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>
@endsection
