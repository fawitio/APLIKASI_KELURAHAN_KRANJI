<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BendaharaController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'peminjaman_aktif' => Peminjaman::whereIn('status', ['dipinjam', 'disetujui'])->count(),
            'barang_tersedia' => Barang::sum('jumlah_tersedia'),
            'menunggu_persetujuan' => Peminjaman::where('status', 'menunggu')->count()
        ];

        $riwayat_peminjaman = Peminjaman::with(['pegawai', 'barang'])
            ->latest()
            ->take(5)
            ->get();

        return view('bendahara.dashboard', compact('stats', 'riwayat_peminjaman'));
    }

    public function storeBarang(Request $request)
    {
        $request->validate([
            'jenis_barang' => 'required|string',
            'jumlah' => 'required|integer|min:1'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $barang = Barang::where('jenis', $request->jenis_barang)->first();
                
                if ($barang) {
                    $barang->increment('jumlah_tersedia', $request->jumlah);
                    $barang->increment('jumlah_total', $request->jumlah);
                } else {
                    Barang::create([
                        'nama' => ucfirst($request->jenis_barang),
                        'jenis' => $request->jenis_barang,
                        'jumlah_tersedia' => $request->jumlah,
                        'jumlah_total' => $request->jumlah
                    ]);
                }
            });

            return redirect()->route('bendahara.dashboard')
                ->with('success', 'Barang berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return redirect()->route('bendahara.dashboard')
                ->with('error', 'Gagal menambahkan barang: ' . $e->getMessage());
        }
    }

    public function approvePeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->barang->jumlah_tersedia >= $peminjaman->jumlah) {
            $peminjaman->update(['status' => 'disetujui']);
            $peminjaman->barang->decrement('jumlah_tersedia', $peminjaman->jumlah);
            
            return redirect()->route('bendahara.dashboard')
                ->with('success', 'Peminjaman disetujui!');
        }
        
        return redirect()->route('bendahara.dashboard')
            ->with('error', 'Stok barang tidak mencukupi!');
    }

    public function rejectPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);
        
        return redirect()->route('bendahara.dashboard')
            ->with('success', 'Peminjaman ditolak!');
    }

    public function completePeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'selesai']);
        $peminjaman->barang->increment('jumlah_tersedia', $peminjaman->jumlah);
        
        return redirect()->route('bendahara.dashboard')
            ->with('success', 'Peminjaman selesai!');
    }

    public function riwayat()
    {
        $riwayat_peminjaman = Peminjaman::with(['pegawai', 'barang'])
            ->latest()
            ->paginate(10);

        return view('bendahara.riwayat', compact('riwayat_peminjaman'));
    }
}