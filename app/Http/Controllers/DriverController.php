<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\MStatusTab;
use App\Models\TTransactionTab;
use Barryvdh\DomPDF\Facade\Pdf;

class DriverController extends Controller
{
public function index()
{
    $driverId = Auth::id();

    // Barang yang sedang diproses / ditugaskan
    $barangsDiproses = TTransactionTab::with(['barang', 'status'])
        ->whereIn('status_ref', [2, 3])
        ->where('status_active', 1)
        ->where('driver_id', $driverId)
        ->get();

    // Hitung pengiriman aktif (Diproses)
    $pengirimanAktif = TTransactionTab::where('driver_id', $driverId)
        ->whereHas('status', fn($q) => $q->where('title', 'Diproses'))
        ->where('status_active', 1)
        ->count();

    // Hitung pengiriman selesai
    $pengirimanSelesai = TTransactionTab::where('driver_id', $driverId)
        ->whereHas('status', fn($q) => $q->where('title', 'Selesai'))
        ->where('status_active', 1)
        ->count();

    // Total barang yang ditugaskan (unik)
    $totalBarangDitugaskan = TTransactionTab::whereIn('status_ref', [2, 3])
        ->where('status_active', 1)
        ->where('driver_id', $driverId)
        ->distinct('t_barang_tab_id')
        ->count('t_barang_tab_id');

    return view('driver.dashboard', compact(
        'barangsDiproses',
        'pengirimanAktif',
        'pengirimanSelesai',
        'totalBarangDitugaskan'
    ));
}

public function approve(Request $request, $barangId)
{
    DB::transaction(function () use ($barangId, $request) {
        $lastTrx = TTransactionTab::where('t_barang_tab_id', $barangId)
            ->where('status_active', 1)
            ->first();

        // Nonaktifkan transaksi lama
        $lastTrx->update(['status_active' => 0]);

        $user = auth()->user();

TTransactionTab::create([
    't_barang_tab_id'   => $barangId,
    'users_tab_id'      => $user->id,
    'driver_id'         => $user->id,
     'no_polisi'         => $lastTrx->no_polisi,      // 🔑 inilah yang dicari pelanggan
    'status_ref'        => 3,              // Dalam Pengiriman
    'status_active'     => 1,
    'm_status_tab_id'   => 5,
    'notes'             => 'Barang sedang dalam perjalanan',
    'status_pembayaran' => $lastTrx->status_pembayaran,
    'metode_pembayaran' => $lastTrx->metode_pembayaran,
    'status_verifikasi' => $lastTrx->status_verifikasi,
    // simpan lokasi asal (posisi driver pertama kali)
    'latitude'          => $request->latitude,
    'longitude'         => $request->longitude,
    'status_pelanggan'  => true,
]);

        // ✅ Simpan lokasi jika tersedia
        if ($request->has(['latitude', 'longitude'])) {
            $user = auth()->user();
            $user->latitude = $request->latitude;
            $user->longitude = $request->longitude;
            $user->save();
        }
    });

    return redirect()->route('driver.dashboard')->with('success', 'Barang dalam perjalanan.');
}

    public function selesaikanForm($barangId)
    {
        return view('driver.selesaikan', compact('barangId'));
    }

public function selesai(Request $request, $barangId)
{
    $request->validate([
        'catatan'           => 'nullable|string',
        'bukti_pengiriman'  => 'required|image|mimes:jpeg,jpg,png|max:2048',
    ]);

    DB::transaction(function () use ($request, $barangId) {
        // Ambil transaksi terakhir yang aktif untuk barang ini
        $lastTrx = TTransactionTab::where('t_barang_tab_id', $barangId)
            ->where('status_active', 1)
            ->first();

        if (!$lastTrx) {
            return; // jika tidak ada transaksi aktif, hentikan
        }

        // Upload bukti pengiriman
        $filename = null;
        if ($request->hasFile('bukti_pengiriman')) {
            $file = $request->file('bukti_pengiriman');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/bukti', $filename);
        }

        // 1️⃣ Nonaktifkan transaksi lama
        $lastTrx->update(['status_active' => 0]);

        // 2️⃣ Buat transaksi baru untuk driver/pelanggan dengan status Selesai
        TTransactionTab::create([
            't_barang_tab_id' => $barangId,
            'users_tab_id'    => $lastTrx->users_tab_id, // pelanggan
            'driver_id'       =>  Auth::id(), 
            'no_polisi'       => $lastTrx->no_polisi,
            'status_ref'      => 6, // Selesai
            'status_active'   => 1,
            'm_status_tab_id' => MStatusTab::where('title', 'Selesai')->first()->id,
            'notes'           => $request->catatan ?? 'Barang berhasil dikirim ke tujuan',
            'bukti_pengiriman' => $filename,
            'status_pembayaran' => $lastTrx->status_pembayaran,
            'metode_pembayaran' => $lastTrx->metode_pembayaran,
            'status_verifikasi' => $lastTrx->status_verifikasi,
        ]);

        // 3️⃣ Update status di tabel barang
        $barang = $lastTrx->barang;
        $barang->status_pengiriman = 'Selesai';
        $barang->save();
    });

    return redirect()->route('driver.dashboard')->with('success', 'Barang berhasil dikirim dan bukti tersimpan.');
}



    public function updateLocation(Request $request)
    {
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $user = auth()->user();
    $user->latitude = $request->latitude;
    $user->longitude = $request->longitude;
    $user->save();

    return response()->json(['status' => 'success']);
}
    public function barangDiproses()
    {
    $driverId = Auth::id();

    $barangsDiproses = TTransactionTab::with(['barang', 'status'])
        ->whereIn('status_ref', [2, 3])
        ->where('status_active', 1)
        ->where('users_tab_id', $driverId)
        ->get();

    return view('driver.barang_diproses', compact('barangsDiproses'));
}


    public function riwayatTransaksi()
    {
        $driverId = auth()->id();

    $riwayat = TTransactionTab::with(['barang.user', 'status'])
        ->where('driver_id', $driverId)
        ->whereHas('status', fn($q) => $q->where('title', 'Selesai'))
        ->where('status_active', 1)
        ->get();


        return view('driver.riwayat.index', compact('riwayat'));
    }

    public function downloadRiwayatSinglePDF($id)
    {
        $trx = TTransactionTab::with(['barang.user', 'status'])->findOrFail($id);
        $pdf = Pdf::loadView('driver.riwayat.single_pdf', compact('trx'));
        return $pdf->download('transaksi_' . $trx->id . '.pdf');
    }

    public function profil()
    {
    return view('driver.profile');
}

    public function updateProfil(Request $request)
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
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return back()->with('success', 'Profil berhasil diperbarui.');
}


}
