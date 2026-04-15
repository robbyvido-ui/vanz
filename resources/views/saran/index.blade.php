@extends('layouts.app')

@section('content')
<div style="padding: 20px; max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="margin-bottom: 30px;">
        <h1 style="color: #333; margin: 0 0 10px 0; font-size: 28px;">📋 Saran & Masukan</h1>
        <p style="color: #666; margin: 0;">Sampaikan saran dan masukan Anda untuk perbaikan sekolah</p>
    </div>

    <!-- Alert Messages -->
    @if ($errors->any())
        <div style="background-color: #fee; border: 1px solid #fcc; color: #c33; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px;">
            <strong>Error:</strong>
            <ul style="margin: 5px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="background-color: #efe; border: 1px solid #cfc; color: #3c3; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="background-color: #fee; border: 1px solid #fcc; color: #c33; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px;">
            ✗ {{ session('error') }}
        </div>
    @endif

    @auth
        <!-- Form Saran -->
        <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 25px; margin-bottom: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h2 style="color: #333; margin: 0 0 20px 0; font-size: 20px;">📝 Kirim Saran Baru</h2>

            <form method="POST" action="{{ route('saran.store') }}">
                @csrf

                <!-- Judul Saran -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Judul Saran</label>
                    <input type="text" name="judul" placeholder="Masukkan judul saran..." 
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;"
                        value="{{ old('judul') }}" required>
                </div>

                <!-- Kategori -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Kategori</label>
                    <select name="kategori" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Fasilitas" {{ old('kategori') == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                        <option value="Guru" {{ old('kategori') == 'Guru' ? 'selected' : '' }}>Guru</option>
                        <option value="Sistem" {{ old('kategori') == 'Sistem' ? 'selected' : '' }}>Sistem</option>
                        <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <!-- Isi Saran -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Isi Saran</label>
                    <textarea name="isi" placeholder="Jelaskan saran atau masukan Anda secara detail..." rows="5"
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box; font-family: Arial, sans-serif;" required>{{ old('isi') }}</textarea>
                </div>

                <!-- Checkbox Anonim -->
                <div style="margin-bottom: 20px; display: flex; align-items: center;">
                    <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1" 
                        style="width: 18px; height: 18px; cursor: pointer;" {{ old('is_anonymous') ? 'checked' : '' }}>
                    <label for="is_anonymous" style="margin-left: 10px; color: #666; cursor: pointer;">
                        Kirim sebagai Anonim (identitas Anda tidak akan ditampilkan)
                    </label>
                </div>

                <!-- Tombol -->
                <div style="display: flex; gap: 10px;">
                    <button type="submit" style="background-color: #4CAF50; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; font-size: 14px;">
                        ✓ Kirim Saran
                    </button>
                    <button type="reset" style="background-color: #999; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; font-size: 14px;">
                        Bersihkan Form
                    </button>
                </div>
            </form>
        </div>
    @else
        <div style="background: #f0f8ff; border: 1px solid #87CEEB; color: #333; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
            <p style="margin: 0;">Silakan <a href="{{ route('login') }}" style="color: #0066cc; text-decoration: none; font-weight: 500;">login</a> untuk mengirim saran.</p>
        </div>
    @endauth

    <!-- Statistik -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <div style="font-size: 24px; font-weight: bold;">{{ $sarans->count() }}</div>
            <div style="font-size: 14px; margin-top: 5px;">Total Saran</div>
        </div>
        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <div style="font-size: 24px; font-weight: bold;">{{ $sarans->where('status', 'Baru')->count() }}</div>
            <div style="font-size: 14px; margin-top: 5px;">Saran Baru</div>
        </div>
        <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <div style="font-size: 24px; font-weight: bold;">{{ $sarans->where('status', 'Dibaca')->count() }}</div>
            <div style="font-size: 14px; margin-top: 5px;">Sudah Dibaca</div>
        </div>
        <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 20px; border-radius: 8px; text-align: center;">
            <div style="font-size: 24px; font-weight: bold;">{{ $sarans->where('status', 'Ditindaklanjuti')->count() }}</div>
            <div style="font-size: 14px; margin-top: 5px;">Ditindaklanjuti</div>
        </div>
    </div>

    <!-- Filter Section -->
    @if (Auth::check() && Auth::user()->is_admin)
        <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin: 0 0 15px 0; color: #333; font-size: 16px;">🔍 Filter Saran</h3>
            <form method="GET" action="{{ route('saran.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 500; font-size: 14px;">Kategori</label>
                    <select name="kategori" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 500; font-size: 14px;">Status</label>
                    <select name="status" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box;">
                        <option value="">-- Semua Status --</option>
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" style="background-color: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; width: 100%;">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Daftar Saran -->
    <div style="background: white; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        @if ($sarans->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f5f5f5; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px; text-align: left; color: #333; font-weight: 600; font-size: 14px;">No</th>
                        <th style="padding: 15px; text-align: left; color: #333; font-weight: 600; font-size: 14px;">Judul</th>
                        <th style="padding: 15px; text-align: left; color: #333; font-weight: 600; font-size: 14px;">Kategori</th>
                        <th style="padding: 15px; text-align: left; color: #333; font-weight: 600; font-size: 14px;">Pengirim</th>
                        <th style="padding: 15px; text-align: left; color: #333; font-weight: 600; font-size: 14px;">Tanggal</th>
                        <th style="padding: 15px; text-align: center; color: #333; font-weight: 600; font-size: 14px;">Status</th>
                        @if (Auth::check() && Auth::user()->is_admin)
                            <th style="padding: 15px; text-align: center; color: #333; font-weight: 600; font-size: 14px;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sarans as $index => $saran)
                        <tr style="border-bottom: 1px solid #eee; transition: background-color 0.2s;">
                            <td style="padding: 15px; color: #666;">{{ $index + 1 }}</td>
                            <td style="padding: 15px; color: #333; font-weight: 500;">{{ $saran->judul }}</td>
                            <td style="padding: 15px;">
                                <span style="display: inline-block; background-color: #e3f2fd; color: #1976d2; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                    {{ $saran->kategori }}
                                </span>
                            </td>
                            <td style="padding: 15px; color: #666;">
                                @if ($saran->is_anonymous)
                                    <em>Anonim</em>
                                @else
                                    {{ $saran->user->name }}
                                @endif
                            </td>
                            <td style="padding: 15px; color: #666; font-size: 13px;">
                                {{ $saran->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                @if ($saran->status == 'Baru')
                                    <span style="display: inline-block; background-color: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                        🆕 Baru
                                    </span>
                                @elseif ($saran->status == 'Dibaca')
                                    <span style="display: inline-block; background-color: #d1ecf1; color: #0c5460; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                        👁️ Dibaca
                                    </span>
                                @elseif ($saran->status == 'Ditindaklanjuti')
                                    <span style="display: inline-block; background-color: #d4edda; color: #155724; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                        ✓ Ditindaklanjuti
                                    </span>
                                @endif
                            </td>
                            @if (Auth::check() && Auth::user()->is_admin)
                                <td style="padding: 15px; text-align: center;">
                                    <form method="POST" action="{{ route('saran.update-status', $saran->id) }}" style="display: inline;">
                                        @csrf
                                        <select name="status" onchange="this.form.submit();" 
                                            style="padding: 8px 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; cursor: pointer;">
                                            <option value="Baru" {{ $saran->status == 'Baru' ? 'selected' : '' }}>Baru</option>
                                            <option value="Dibaca" {{ $saran->status == 'Dibaca' ? 'selected' : '' }}>Dibaca</option>
                                            <option value="Ditindaklanjuti" {{ $saran->status == 'Ditindaklanjuti' ? 'selected' : '' }}>Ditindaklanjuti</option>
                                        </select>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 40px; text-align: center; color: #999;">
                                <p style="margin: 0; font-size: 16px;">Belum ada saran yang dikirim</p>
                            </td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        @else
            <div style="padding: 40px; text-align: center; color: #999;">
                <p style="margin: 0; font-size: 16px;">📭 Belum ada saran yang sesuai dengan filter</p>
            </div>
        @endif
    </div>
</div>

<style>
    table tbody tr:hover {
        background-color: #f9f9f9;
    }
</style>
@endsection

