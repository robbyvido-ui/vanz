@extends('layouts.app')

@section('page-title', 'Laporan')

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
        <h3>Total Laporan</h3>
        <p class="num">{{ $laporans->count() }}</p>
    </div>
    <div class="stat-card">
        <h3>Diterima</h3>
        <p class="num">{{ $laporans->where('status', 'Diterima')->count() }}</p>
    </div>
    <div class="stat-card">
        <h3>Diverifikasi</h3>
        <p class="num">{{ $laporans->where('status', 'Diverifikasi')->count() }}</p>
    </div>
    <div class="stat-card">
        <h3>Selesai</h3>
        <p class="num">{{ $laporans->where('status', 'Selesai')->count() }}</p>
    </div>
</div>

<div class="content-grid">
    <div class="form-section">
        <h3>Form Laporan</h3>
        <p style="color:#6b7280;margin:0 0 16px">Laporkan insiden atau masalah yang terjadi di sekolah.</p>

        @auth
            <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="judul">Judul Laporan</label>
                    <input type="text" id="judul" name="judul" placeholder="Contoh: Kerusakan Meja Belajar" required>
                    @error('judul')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Laporan</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Kehilangan">Kehilangan Barang</option>
                        <option value="Kerusakan">Kerusakan Fasilitas</option>
                        <option value="Pelanggaran">Pelanggaran</option>
                        <option value="Insiden">Insiden/Kecelakaan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    @error('jenis')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Ruang kelas, kantin, halaman, dll">
                    @error('lokasi')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi Laporan</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan detail kejadian..." required></textarea>
                    @error('deskripsi')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="file">Bukti Foto (Opsional)</label>
                    <input type="file" id="file" name="file" accept="image/jpeg,image/jpg,image/png,application/pdf">
                    @error('file')
                        <span style="color:#dc2626;font-size:0.875rem">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Kirim Laporan</button>
            </form>
        @else
            <div class="alert alert-warning">
                Anda harus <a href="{{ route('login') }}" style="color:#92400e;font-weight:600">login</a> untuk membuat laporan.
            </div>
        @endauth

        <hr style="border:none;border-top:1px solid #f1f5f9;margin:22px 0" />

        <h4>Daftar Laporan</h4>
        @if($laporans->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Judul</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th style="width:80px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporans as $i => $l)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $l->judul }}</td>
                                <td>{{ $l->jenis }}</td>
                                <td>
                                    @if($l->status === 'Diterima')
                                        <span class="badge badge-pending">Diterima</span>
                                    @elseif($l->status === 'Diverifikasi')
                                        <span class="badge" style="background:#fef3c7;color:#92400e">Diverifikasi</span>
                                    @elseif($l->status === 'Ditindaklanjuti')
                                        <span class="badge" style="background:#bfdbfe;color:#1e40af">Ditindaklanjuti</span>
                                    @else
                                        <span class="badge badge-approved">Selesai</span>
                                    @endif
                                </td>
                                <td><a href="{{ route('laporan.show', $l->id) }}" class="btn" style="background:#eef2ff;color:#1e40af;padding:6px 10px;font-size:0.85rem">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align:center;color:#6b7280">Belum ada laporan.</p>
        @endif
    </div>

    <div style="background: var(--card); padding: 22px; border-radius: 18px; box-shadow: 0 8px 20px rgba(0,0,0,0.08);">
        <h4>📌 Panduan Laporan</h4>
        <p style="color:#6b7280;font-size:0.95rem">Laporan akan kami verifikasi dan ditindaklanjuti dengan cepat.</p>
        
        <hr style="border:none;border-top:1px solid #f1f5f9;margin:16px 0" />

        <p><strong>Jenis Laporan:</strong></p>
        <ul style="padding-left:18px;color:#6b7280;margin:0;font-size:0.9rem">
            <li>Kehilangan barang</li>
            <li>Kerusakan fasilitas</li>
            <li>Pelanggaran</li>
            <li>Insiden/Kecelakaan</li>
        </ul>

        <hr style="border:none;border-top:1px solid #f1f5f9;margin:16px 0" />

        <p style="font-size:0.9rem"><strong>Tips:</strong></p>
        <ul style="padding-left:18px;color:#6b7280;margin:0;font-size:0.85rem">
            <li>Sertakan detail lokasi</li>
            <li>Tambahkan bukti foto jika ada</li>
            <li>Jelaskan situasi dengan jelas</li>
        </ul>
    </div>
</div>

@endsection
