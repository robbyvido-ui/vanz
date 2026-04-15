@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="cards">
    <div class="card">
        <h3>Total Pengajuan</h3>
        <p class="num">{{ $pengajuanCount }}</p>
    </div>
    <div class="card">
        <h3>Total Saran</h3>
        <p class="num">{{ $saranCount }}</p>
    </div>
    <div class="card">
        <h3>Total Laporan</h3>
        <p class="num">{{ $laporanCount }}</p>
    </div>
</div>

<div class="panel">
    <h2>Selamat datang, Admin Sekolah</h2>
    <p>Gunakan menu di sisi kiri untuk mengelola pengajuan, saran, dan laporan.</p>
</div>
@endsection
