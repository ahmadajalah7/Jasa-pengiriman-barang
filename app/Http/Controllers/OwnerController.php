<?php

namespace App\Http\Controllers;

use App\Models\TTransactionTab;
use App\Models\TBarang;
use App\Models\User;
use App\Models\MStatusTab;

use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        // Total user & barang
        $totalUsers  = User::count();
        $totalBarang = TBarang::count();

        // Ambil status
        $statusSelesai  = MStatusTab::where('title', 'Selesai')->first()->id ?? 4;
        $statusDitolak  = MStatusTab::where('title', 'Dibatalkan')->first()->id ?? 5;

        // Hitung pengiriman
        $pengirimanSelesai  = TTransactionTab::where('m_status_tab_id', $statusSelesai)->count();
        $pengirimanDitolak  = TTransactionTab::where('m_status_tab_id', $statusDitolak)->count();

        // Hitung total pendapatan (ambil dari barang.estimasi_tarif)
        $totalPendapatan = TTransactionTab::where('m_status_tab_id', $statusSelesai)
            ->with('barang')
            ->get()
            ->sum(fn($trx) => $trx->barang->estimasi_tarif ?? 0);

        return view('owner.dashboard', compact(
            'totalUsers',
            'totalBarang',
            'pengirimanSelesai',
            'pengirimanDitolak',
            'totalPendapatan'
        ));
    }


    public function laporan(Request $request)
    {
        $query = TTransactionTab::with(['barang.user', 'driver', 'status'])
            ->whereHas('status', fn($q) => $q->where('title', 'Selesai'))
            ->where('status_active', 1);

        // Filter per tanggal (jika dipilih)
        if ($request->filled('tanggal')) {
            $query->whereDate('updated_at', $request->tanggal);
        }

        // Filter per bulan (jika dipilih)
        if ($request->filled('bulan')) {
            $query->whereMonth('updated_at', date('m', strtotime($request->bulan)))
                ->whereYear('updated_at', date('Y', strtotime($request->bulan)));
        }

        $laporan = $query->latest()->get();

        // Hitung total harga
        $totalPendapatan = $laporan->sum(fn($trx) => $trx->barang->estimasi_tarif ?? 0);

        return view('owner.laporan', compact('laporan', 'totalPendapatan'));
    }


    public function profile()
    {
        return view('owner.profile');
    }

    // Update Profil Owner
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('owner.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
