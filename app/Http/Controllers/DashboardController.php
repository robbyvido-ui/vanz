<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;
use App\Models\Saran;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (! $user || ! data_get($user, 'is_admin')) {
            abort(403, 'Anda tidak punya hak akses.');
        }

        $pengajuanCount = Pengajuan::count();
        $saranCount = Saran::count();
        $laporanCount = Laporan::count();

        return view('admin.dashboard', compact('pengajuanCount', 'saranCount', 'laporanCount'));
    }

    public function settings()
    {
        $user = Auth::user();
        if (! $user || ! data_get($user, 'is_admin')) {
            abort(403, 'Anda tidak punya hak akses.');
        }

        return view('admin.settings');
    }
}
