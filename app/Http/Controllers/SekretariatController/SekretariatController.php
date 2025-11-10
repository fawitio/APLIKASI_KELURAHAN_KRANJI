<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class SekretariatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $stats = [
            'total_peminjaman' => Peminjaman::count(),
            'menunggu_persetujuan' => Peminjaman::where('status', 'menunggu')->count(),
            'disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            'ditolak' => Peminjaman::where('status', 'ditolak')->count(),
        ];

        $laporan_masuk = Peminjaman::with(['pegawai', 'barang'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $riwayat_peminjaman = Peminjaman::with(['pegawai', 'barang'])
            ->where('status', '!=', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        return view('sekretariat.dashboard', compact('stats', 'laporan_masuk', 'riwayat_peminjaman'));
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'disetujui']);

        return redirect()->route('sekretariat.dashboard')
            ->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);

        return redirect()->route('sekretariat.dashboard')
            ->with('success', 'Peminjaman berhasil ditolak!');
    }
}