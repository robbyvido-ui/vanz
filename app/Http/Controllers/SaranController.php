<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Saran;
use Illuminate\Support\Facades\Auth;

class SaranController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $query = Saran::with('user')->orderBy('created_at', 'desc');

            // Filter untuk admin: semua saran
            // Filter untuk user biasa: hanya saran milik mereka
            if (!$user || !$user->is_admin) {
                $query->where('user_id', $user->id ?? null);
            }

            // Filter berdasarkan kategori
            if ($request->has('kategori') && $request->kategori) {
                $query->where('kategori', $request->kategori);
            }

            // Filter berdasarkan status
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            $sarans = $query->get();
            $kategoris = ['Fasilitas', 'Guru', 'Sistem', 'Lainnya'];
            $statuses = ['Baru', 'Dibaca', 'Ditindaklanjuti'];

            return view('saran.index', compact('sarans', 'kategoris', 'statuses'));
        } catch (\Exception $e) {
            return back()->with('error', 'Tabel saran belum dibuat. Jalankan: php artisan migrate');
        }
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:Fasilitas,Guru,Sistem,Lainnya',
            'is_anonymous' => 'nullable|boolean',
        ]);

        Saran::create([
            'user_id' => $user->id,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori' => $validated['kategori'],
            'is_anonymous' => $validated['is_anonymous'] ?? false,
            'status' => 'Baru',
        ]);

        return redirect()->route('saran.index')->with('success', 'Saran berhasil dikirim.');
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Baru,Dibaca,Ditindaklanjuti',
        ]);

        $saran = Saran::findOrFail($id);
        $saran->update(['status' => $validated['status']]);

        return redirect()->route('saran.index')->with('success', 'Status saran berhasil diperbarui.');
    }
}
