@extends('layouts.app')

@section('page-title', 'Pengajuan')

@section('extra-styles')
<style>
    .card-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 22px;
        margin-bottom: 26px;
    }

    .stat-card {
        background: var(--card);
        padding: 22px;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .stat-card h3 {
        margin: 0 0 12px;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .stat-card .num {
        font-size: 2.4rem;
        font-weight: 700;
        margin: 0;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 22px;
    }

    .form-section {
        background: var(--card);
        padding: 22px;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .form-section h3 {
        margin-top: 0;
        margin-bottom: 12px;
        font-size: 1.2rem;
    }

    .form-section > p {
        color: #6b7280;
        margin: 0 0 16px;
    }

    .info-panel {
        background: var(--card);
        padding: 22px;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .info-panel h4 {
        margin-top: 0;
        margin-bottom: 12px;
    }

    .info-panel p {
        color: #6b7280;
        font-size: 0.95rem;
        margin: 0;
    }

    .info-panel hr {
        border: none;
        border-top: 1px solid #f1f5f9;
        margin: 16px 0;
    }

    .info-panel ul {
        padding-left: 18px;
        color: #6b7280;
        margin: 0;
    }

    .info-panel li {
        margin-bottom: 8px;
    }

    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="card-stats">
    <div class="stat-card">
        <h3>Total Pengajuan</h3>
        <p class="num">{{ $pengajuans->count() }}</p>
    </div>
    <div class="stat-card">
        <h3>Menunggu</h3>
        <p class="num">{{ $pengajuans->where('status', 'Menunggu')->count() }}</p>
    </div>
    <div class="stat-card">
        <h3>Disetujui</h3>
        <p class="num">{{ $pengajuans->where('status', 'Disetujui')->count() }}</p>
    </div>
    <div class="stat-card">
        <h3>Ditolak</h3>
        <p class="num">{{ $pengajuans->where('status', 'Ditolak')->count() }}</p>
    </div>
</div>

<div class="content-grid">
    <div class="form-section">
        <h3>Form Pengajuan</h3>
        <p>Isi detail pengajuan di form berikut.</p>

        @auth
            <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="jenis">Jenis Pengajuan</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Izin">Izin</option>
                        <option value="Peminjaman">Peminjaman</option>
                        <option value="Beasiswa">Beasiswa</option>
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    @error('jenis')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="judul">Judul Pengajuan</label>
                    <input type="text" id="judul" name="judul" placeholder="Contoh: Izin Sakit" required />
                    @error('judul')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan alasan pengajuan..." required></textarea>
                    @error('deskripsi')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="file">File Pendukung (PDF / JPG)</label>
                    <input type="file" id="file" name="file" accept="application/pdf,image/jpeg,image/jpg,image/png" />
                    @error('file')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Kirim Pengajuan</button>
            </form>
        @else
            <div class="alert alert-warning">
                Anda harus <a href="{{ route('login') }}" style="color:#92400e;font-weight:600">login</a> terlebih dahulu untuk membuat pengajuan.
            </div>
        @endauth

        <hr style="border:none;border-top:1px solid #f1f5f9;margin:22px 0" />

        <h4>Daftar Pengajuan Terbaru</h4>
        @if($pengajuans->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Pengaju</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th style="width:80px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengajuans as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $p->user->name ?? '—' }}</td>
                                <td>{{ $p->jenis }}</td>
                                <td>{{ $p->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($p->status === 'Menunggu')
                                        <span class="badge badge-pending">Menunggu</span>
                                    @elseif($p->status === 'Disetujui')
                                        <span class="badge badge-approved">Disetujui</span>
                                    @else
                                        <span class="badge badge-rejected">Ditolak</span>
                                    @endif
                                </td>
                                <td><a href="{{ route('pengajuan.show', $p->id) }}" class="btn" style="background:#eef2ff;color:#1e40af;padding:6px 10px;font-size:0.85rem">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align:center;color:#6b7280">Belum ada pengajuan.</p>
        @endif
    </div>

    <div class="info-panel">
        <h4>📌 Informasi</h4>
        <p>Halaman untuk mengajukan berbagai keperluan kepada sekolah.</p>
        
        <hr />

        <p><strong>Jenis Pengajuan:</strong></p>
        <ul>
            <li>Izin (sakit, keluarga, dll)</li>
            <li>Peminjaman (ruang, alat)</li>
            <li>Beasiswa</li>
            <li>Kegiatan sekolah</li>
        </ul>

        <hr />

        <p><strong>Tips:</strong></p>
        <ul>
            <li>Gunakan judul singkat dan jelas</li>
            <li>Lengkapi dengan file pendukung bila perlu</li>
            <li>Status akan diupdate oleh admin</li>
            <li>Pantau notifikasi untuk update status</li>
        </ul>
    </div>
</div>

@endsection
