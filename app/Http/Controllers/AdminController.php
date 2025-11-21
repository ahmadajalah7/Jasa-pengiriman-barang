<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TBarang;
use App\Models\TTransactionTab;
use App\Models\MStatusTab;
use App\Models\MCategoryTab;
use App\Models\Tarif;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class AdminController extends Controller
{
public function index()
{
    // Total users & barang
    $totalUsers = User::count();
    $totalBarang = TBarang::count();

    // Ambil ID status
    $statusDiproses = MStatusTab::where('title', 'Diproses')->first()->id;
    $statusSelesai  = MStatusTab::where('title', 'Selesai')->first()->id;
    $statusDitolak  = MStatusTab::where('title', 'Dibatalkan')->first()->id;

            // Hitung Pengiriman Diproses (hanya transaksi yang benar-benar masih aktif)
    $pengirimanDiproses = TTransactionTab::where('status_active', 1)
    ->whereHas('status', fn($q) => $q->whereIn('title', ['Diproses', 'Dalam Pengiriman']))
    ->count();

    // Hitung Pengiriman Selesai
    $pengirimanSelesai = TTransactionTab::where('m_status_tab_id', $statusSelesai)
        ->count();

    // Hitung Pengiriman Ditolak
    $pengirimanDitolak = TTransactionTab::where('m_status_tab_id', $statusDitolak)
        ->count();

    // Ambil 10 transaksi terbaru
    $recentTransactions = TTransactionTab::with(['user', 'status'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

    // Statistik user dan driver
    $pelangganCount = User::whereHas('role', fn($q) => $q->where('title', 'pelanggan'))->count();
    $driverCount    = User::whereHas('role', fn($q) => $q->where('title', 'driver'))->count();
    $barangCount    = TBarang::count();
    $pengirimanCount = TTransactionTab::count();

    // Driver online
    $driverOnline = User::whereHas('role', fn($q) => $q->where('title', 'driver'))
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->count();

    // Kirim data ke blade
    return view('admin.dashboard', compact(
        'pengirimanSelesai',
        'pengirimanDiproses',
        'pengirimanDitolak',
        'totalUsers',
        'totalBarang',
        'recentTransactions',
        'pelangganCount',
        'driverCount',
        'barangCount',
        'pengirimanCount',
        'driverOnline'
    ));
}

    public function status()
    {
    $statuses = MStatusTab::with('transactions')->get();
    return view('admin.status', compact('statuses'));
}

    public function user()
    {
    $users = User::all();
    return view('admin.user', compact('users'));
}

    public function kelola()
    {
    $categories = MCategoryTab::all();
    return view('admin.kelola-category', compact('categories'));
}

    public function tarif()
    {
    $tarifs = Tarif::all();
    return view('admin.tarif', compact('tarifs'));
}

    public function barang()
{
    $barangs = TBarang::with(['category', 'user', 'transactions' => function ($q) {
            $q->where('status_active', 1)
              ->latest()
              ->limit(1);
        }])
        ->whereHas('transactions', function ($q) {
            $q->where('status_active', 1)
              ->whereNotIn('status_ref', [4]); // Tidak tampilkan jika sudah selesai
        })
        ->get()
        ->map(function ($barang) {
            $trx = $barang->transactions->first();
            $barang->status_pengiriman = match ($trx->status_ref ?? null) {
                1 => 'Dipesan',
                2 => 'Diproses',
                3 => 'Dikirim',
                4 => 'Selesai',
                5 => 'Dibatalkan',
                default => 'Tidak Diketahui',
            };
            return $barang;
        });

    return view('admin.barang', compact('barangs'));
}


    // ... semua fungsi lain tidak diubah, tetap seperti sebelumnya

    public function transaction(Request $request) {
        $query = TTransactionTab::with(['barang.pelanggan', 'status'])
            ->where('status_active', 1)
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->whereHas('status', fn($q) => $q->where('title', $request->status));
        }

        $transactions = $query->get();

        return view('admin.transaction', compact('transactions'));
    }


    public function showTransaction($id) {
        $transaction = TTransactionTab::with(['barang.pelanggan', 'status'])->findOrFail($id);
        $drivers = User::whereHas('role', fn ($q) => $q->where('title', 'driver'))->get();

        return view('admin.transaction.show', compact('transaction', 'drivers'));
    }

public function approveTransaction($id, Request $request) {
    $request->validate([
        'driver_id' => 'required|exists:users,id',
        'no_polisi' => 'required|string|max:20',
    ]);

    try {
        DB::beginTransaction();

        // Ambil transaksi lama
        $old = TTransactionTab::where('id', $id)->where('status_active', 1)->firstOrFail();

        // Cek apakah driver masih punya transaksi aktif
        $driver = User::findOrFail($request->driver_id);
        $cekDriverAktif = TTransactionTab::where('driver_id', $driver->id)
            ->where('status_active', 1)
            ->exists();

        if ($cekDriverAktif) {
            return back()->with('error', 'Driver ini masih memiliki pengiriman aktif, pilih driver lain.');
        }

        // Nonaktifkan transaksi lama
        $old->update(['status_active' => 0]);
        $barang = $old->barang;

        // Buat transaksi baru untuk driver
        TTransactionTab::create([
            't_barang_tab_id'   => $old->t_barang_tab_id,
            'users_tab_id'      => $request->driver_id,
            'driver_id'         => $request->driver_id,
            'no_polisi'         => $request->no_polisi,
            'status_ref'        => 2, // Diproses
            'status_active'     => 1,
            'm_status_tab_id'   => 2,
            'status_pembayaran' => $old->status_pembayaran,
            'metode_pembayaran' => $old->metode_pembayaran,
            'bukti_pengiriman'  => $old->bukti_pengiriman,
            'status_verifikasi' => $old->status_verifikasi,
            'notes'             => 'Barang ditugaskan ke driver untuk dikirim',

            // Lokasi asal & tujuan
            'asal_latitude'     => $barang->asal_latitude,
            'asal_longitude'    => $barang->asal_longitude,
            'tujuan_latitude'   => $barang->tujuan_latitude,
            'tujuan_longitude'  => $barang->tujuan_longitude,
        ]);

        // Update posisi driver ke lokasi asal
        $driver->latitude  = $barang->asal_latitude;
        $driver->longitude = $barang->asal_longitude;
        $driver->save();

        DB::commit();
        return redirect()->route('admin.transaction')->with('success', 'Transaksi di-approve dan driver ditugaskan.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal approve transaksi: ' . $e->getMessage());
    }
}


public function cancelTransaction($id) {
    try {
        DB::beginTransaction();

        $old = TTransactionTab::where('id', $id)->where('status_active', 1)->firstOrFail();
        $old->update(['status_active' => 0]);

        // Ambil barang lama biar konsisten
        $barang = $old->barang;

        // Buat transaksi baru dengan status Dibatalkan
        TTransactionTab::create([
            't_barang_tab_id'   => $old->t_barang_tab_id,
            'users_tab_id'      => $old->users_tab_id,
            'driver_id'         => $old->driver_id,
            'no_polisi'         => $old->no_polisi,
            'status_ref'        => 5,  // ✅ Wajib dibatalkan
            'status_active'     => 1,
            'm_status_tab_id'   => MStatusTab::where('title', 'Dibatalkan')->first()->id ?? 5,
            'status_pembayaran' => $old->status_pembayaran,
            'metode_pembayaran' => $old->metode_pembayaran,
            'bukti_pengiriman'  => $old->bukti_pengiriman,
            'status_verifikasi' => $old->status_verifikasi,
            'notes'             => 'Transaksi dibatalkan oleh admin.',

            'asal_latitude'     => $barang->asal_latitude,
            'asal_longitude'    => $barang->asal_longitude,
            'tujuan_latitude'   => $barang->tujuan_latitude,
            'tujuan_longitude'  => $barang->tujuan_longitude,
        ]);

        DB::commit();
        return redirect()->route('admin.transaction')->with('success', 'Transaksi dibatalkan.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
    }
}

public function finishTransaction($id) {
    try {
        DB::beginTransaction();

        $old = TTransactionTab::where('id', $id)
            ->where('status_active', 1)
            ->firstOrFail();

        // Nonaktifkan transaksi lama
        $old->update(['status_active' => 0]);

        // Buat transaksi baru status selesai
        TTransactionTab::create([
            't_barang_tab_id'   => $old->t_barang_tab_id,
            'users_tab_id'      => $old->users_tab_id,
            'driver_id'         => $old->driver_id,
            'no_polisi'         => $old->no_polisi, // ✅ bawa no_polisi lama
            'status_ref'        => 4, // selesai
            'status_active'     => 1,
            'm_status_tab_id'   => 4,
            'status_pembayaran' => $old->status_pembayaran,
            'metode_pembayaran' => $old->metode_pembayaran,
            'bukti_pengiriman'  => $old->bukti_pengiriman,
            'status_verifikasi' => $old->status_verifikasi,
            'notes'             => 'Pengiriman selesai.',

            'asal_latitude'     => $barang->asal_latitude,
            'asal_longitude'    => $barang->asal_longitude,
            'tujuan_latitude'   => $barang->tujuan_latitude,
            'tujuan_longitude'  => $barang->tujuan_longitude,
        ]);

        DB::commit();
        return back()->with('success', 'Pengiriman selesai dan disimpan.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal menyelesaikan pengiriman: ' . $e->getMessage());
    }
}


    public function verifikasiPembayaran($id) {
        $transaction = TTransactionTab::findOrFail($id);

        if ($transaction->status_verifikasi === 'Terverifikasi') {
            return back()->with('info', 'Pembayaran sudah diverifikasi sebelumnya.');
        }

        if (!$transaction->bukti_pembayaran) {
            return back()->with('error', 'Bukti pembayaran belum diunggah oleh pelanggan.');
        }

        $transaction->update([
            'status_verifikasi' => 'Terverifikasi',
            'status_pembayaran' => 'Sudah Dibayar',
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function trackingPage() {
    $trackings = TTransactionTab::with(['barang', 'status', 'user'])
        ->where('status_active', 1)
        ->whereHas('status', fn($q) => $q->whereIn('title', ['Diproses', 'Dalam Pengiriman']))
        ->latest()
        ->get();


    return view('admin.tracking.index', compact('trackings'));
}

   public function getDriverTrackingData()
{
    $drivers = TTransactionTab::with(['barang', 'user', 'status'])
        ->where('status_active', 1)
        ->whereHas('user', fn($q) => $q->whereNotNull('latitude')->whereNotNull('longitude'))
        ->get()
        ->map(function ($trx) {
            return [
                'id' => $trx->user->id,
                'name' => $trx->user->name,
                'latitude' => $trx->user->latitude,
                'longitude' => $trx->user->longitude,
                'asal' => $trx->barang->asal ?? '-',
                'tujuan' => $trx->barang->tujuan ?? '-',
                'tujuan_latitude' => $trx->barang->tujuan_latitude ?? 0,
                'tujuan_longitude' => $trx->barang->tujuan_longitude ?? 0,
                'barang_title' => $trx->barang->title ?? '-',
                'status' => $trx->status->title ?? '-',
            ];
        });

    return response()->json($drivers);
}

    public function laporanIndex() {
        return view('admin.laporan.index');
    }

public function laporanFilter(Request $request) {
    $request->validate([
        'filter' => 'required|in:harian,mingguan,bulanan,tahunan',
    ]);

    $filter = $request->filter;
    $tanggal = $request->tanggal; // <- ambil tanggal dari form

    $query = TTransactionTab::with(['barang.user', 'status'])
        ->where('status_ref', 4) // status selesai
        ->where('status_pembayaran', 'Sudah Dibayar');

    switch ($filter) {
        case 'harian':
            $query->whereDate('created_at', $tanggal ?? now());
            break;
        case 'mingguan':
            $baseDate = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
            $query->whereBetween('created_at', [$baseDate->startOfWeek(), $baseDate->endOfWeek()]);
            break;
        case 'bulanan':
            $baseDate = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
            $query->whereMonth('created_at', $baseDate->month)
                  ->whereYear('created_at', $baseDate->year);
            break;
        case 'tahunan':
            $baseDate = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
            $query->whereYear('created_at', $baseDate->year);
            break;
    }

    $transaksi = $query->get();
    $totalPendapatan = $transaksi->sum(fn ($trx) => $trx->barang->estimasi_tarif);

    return view('admin.laporan.result', [
        'transaksi' => $transaksi,
        'filter' => $filter,
        'tanggal' => $tanggal, // <-- kirim ke blade
        'totalPendapatan' => $totalPendapatan,
    ]);
}



public function laporanExportPDF(Request $request, $filter) {
    $tanggal = $request->query('tanggal'); // ambil dari query string

    $query = TTransactionTab::with(['barang.user', 'status'])
        ->where('status_ref', 4)
        ->where('status_pembayaran', 'Sudah Dibayar');

    switch ($filter) {
        case 'harian':
            $query->whereDate('created_at', $tanggal ?? now());
            break;
        case 'mingguan':
            $date = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
            $query->whereBetween('created_at', [$date->startOfWeek(), $date->endOfWeek()]);
            break;
        case 'bulanan':
            $date = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
            $query->whereMonth('created_at', $date->month)
                  ->whereYear('created_at', $date->year);
            break;
        case 'tahunan':
            $date = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
            $query->whereYear('created_at', $date->year);
            break;
        default:
            abort(404);
    }

    $transaksi = $query->get();
    $totalPendapatan = $transaksi->sum(fn ($trx) => $trx->barang->estimasi_tarif);

    $pdf = Pdf::loadView('admin.laporan.pdf', [
        'transaksi' => $transaksi,
        'filter' => $filter,
        'tanggal' => $tanggal,
        'totalPendapatan' => $totalPendapatan,
    ])->setPaper('A4', 'landscape');

    return $pdf->stream('Laporan-Pengiriman-' . ucfirst($filter) . '.pdf');
}

    public function profile()
    {

        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        try {
            $user->name    = $request->name;
            $user->phone   = $request->phone;
            $user->address = $request->address;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage());
        }
    }
}
