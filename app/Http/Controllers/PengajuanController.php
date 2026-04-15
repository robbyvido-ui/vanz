<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Notifications\PengajuanStatusChanged;

class PengajuanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && data_get($user, 'is_admin')) {
            // admin sees all
            $pengajuans = Pengajuan::orderBy('created_at', 'desc')->get();
        } elseif ($user) {
            // regular user sees only their submissions
            $pengajuans = Pengajuan::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        } else {
            // unauthenticated/demo users see recent submissions (or all)
            $pengajuans = Pengajuan::orderBy('created_at', 'desc')->get();
        }

        return view('pengajuan.index', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan login untuk mengajukan.');
        }

        $validated = $request->validate([
            'jenis' => 'required|in:Izin,Peminjaman,Beasiswa,Kegiatan,Lainnya',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('pengajuans', 'public');
        }

        $userId = $user->id;

        $pengajuan = Pengajuan::create([
            'user_id' => $userId,
            'jenis' => $validated['jenis'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'file_path' => $filePath,
            'status' => 'Menunggu',
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::with('user')->findOrFail($id);
        return view('pengajuan.show', compact('pengajuan'));
    }

    public function approve($id)
    {
        if (! Auth::check() || ! data_get(Auth::user(), 'is_admin')) {
            abort(403, 'Only admin can perform this action.');
        }

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status = 'Disetujui';
        $pengajuan->save();

        if ($pengajuan->user) {
            $pengajuan->user->notify(new PengajuanStatusChanged($pengajuan));
        }

        return redirect()->back()->with('success', 'Pengajuan disetujui.');
    }

    public function reject($id)
    {
        if (! Auth::check() || ! data_get(Auth::user(), 'is_admin')) {
            abort(403, 'Only admin can perform this action.');
        }

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status = 'Ditolak';
        $pengajuan->save();

        if ($pengajuan->user) {
            $pengajuan->user->notify(new PengajuanStatusChanged($pengajuan));
        }

        return redirect()->back()->with('success', 'Pengajuan ditolak.');
    }

    public function handleLogin(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:admin,user',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($data['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $credentials = [
            $loginField => $data['username'],
            'password' => $data['password'],
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if ($data['role'] === 'admin' && ! data_get(Auth::user(), 'is_admin')) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Hanya admin yang dapat masuk dengan role Admin.',
                ])->onlyInput('username');
            }

            if ($data['role'] === 'admin') {
                return redirect()->route('dashboard')->with('success', 'Login berhasil.');
            }

            return redirect()->intended('/pengajuan')->with('success', 'Login berhasil.');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function handleRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'is_admin' => false,
            ]);

            return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login terlebih dahulu.');
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat mendaftar. Coba lagi.',
            ])->onlyInput('name', 'email');
        }
    }
}
