@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="panel">
    <h2>Pengaturan Administrasi</h2>
    <p>Halaman pengaturan ini akan menampilkan konfigurasi akun, hak akses, dan opsi sistem.</p>
    <div style="margin-top:24px;display:grid;gap:16px">
        <div style="padding:18px;background:#fff;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.05)">
            <h3>Informasi Akun</h3>
            <p>Nama: {{ auth()->user()->name }}</p>
            <p>Email: {{ auth()->user()->email }}</p>
            <p>Role: Admin</p>
        </div>
        <div style="padding:18px;background:#fff;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.05)">
            <h3>Pengaturan Sistem</h3>
            <p>Tidak ada pengaturan khusus yang tersedia saat ini.</p>
        </div>
    </div>
</div>
@endsection
