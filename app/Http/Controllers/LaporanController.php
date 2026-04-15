<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->is_admin) {
            $laporans = Laporan::with('user')->orderBy('created_at', 'desc')->get();
        } else {
            $laporans = Laporan::where('user_id', $user->id ?? null)->orderBy('created_at', 'desc')->get();
        }

        return view('laporan.index', compact('laporans'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'jenis' => 'required|in:Kehilangan,Kerusakan,Pelanggaran,Insiden,Lainnya',
            'lokasi' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('laporans', 'public');
        }

        Laporan::create([
            'user_id' => $user->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'jenis' => $validated['jenis'],
            'lokasi' => $validated['lokasi'],
            'file_path' => $filePath,
            'status' => 'Diterima',
        ]);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dikirim.');
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => $request->status]);

        return back()->with('success', 'Status laporan diperbarui.');
    }

    public function show($id)
    {
        $laporan = Laporan::with('user')->findOrFail($id);

        if (Auth::user() && (Auth::user()->id === $laporan->user_id || Auth::user()->is_admin)) {
            return view('laporan.show', compact('laporan'));
        }

        return back()->with('error', 'Anda tidak memiliki akses.');
    }
}
