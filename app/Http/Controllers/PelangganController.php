<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TBarang;
use App\Models\TTransactionTab;
use App\Models\MCategoryTab;
use App\Models\Tarif;
use Barryvdh\DomPDF\Facade\Pdf;

class PelangganController extends Controller
{
public function index()
{
    $userId = Auth::id();

    // Total barang pelanggan
    $totalBarang = TBarang::where('users_tab_id', $userId)->count();

    // Ambil semua ID barang pelanggan
    $barangIds = TBarang::where('users_tab_id', $userId)->pluck('id');

    // Ambil transaksi terbaru untuk setiap barang
    $latestTransactions = TTransactionTab::with('status')
        ->whereIn('t_barang_tab_id', $barangIds)
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('t_barang_tab_id')
        ->map(fn($group) => $group->first());

    $pengirimanDiproses = $latestTransactions->filter(fn($trx) => in_array($trx->status->title, ['Diproses','Dalam Pengiriman']))->count();
    $pengirimanSelesai  = $latestTransactions->filter(fn($trx) => $trx->status->title === 'Selesai')->count();
    $pengirimanDitolak  = $latestTransactions->filter(fn($trx) => $trx->status->title === 'Dibatalkan')->count();

    return view('pelanggan.dashboard', [
        'totalBarang' => $totalBarang,
        'pengirimanDiproses' => $pengirimanDiproses,
        'pengirimanSelesai' => $pengirimanSelesai,
        'pengirimanDitolak' => $pengirimanDitolak,
    ]);
} // <-- pastikan ini ada untuk menutup function index()

   public function myBarang()
    {
    $userId = Auth::id();
    $barangIds = TBarang::where('users_tab_id', $userId)->pluck('id');

    // Ambil hanya barang yang BELUM selesai
    $barangsAktifIds = TTransactionTab::whereIn('t_barang_tab_id', $barangIds)
        ->where('status_active', 1)
        ->whereNotIn('status_ref', [4]) // TIDAK menampilkan status "Selesai"
        ->pluck('t_barang_tab_id');

    $barangs = TBarang::with(['category', 'transactions.tarif'])
        ->whereIn('id', $barangsAktifIds)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('pelanggan.barang.index', compact('barangs'));
}

    public function create()
    {
    $categories = MCategoryTab::all();

    // AUTO CODE BARANG
    $lastBarang = TBarang::orderBy('id', 'desc')->first();
    $lastCode = $lastBarang ? intval(substr($lastBarang->code_barang, 3)) : 0;
    $newCode = 'BRG' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);

    // Ambil data asal & tujuan unik dari tabel tarif
    $asalList = Tarif::select('asal')->distinct()->pluck('asal');
    $tujuanList = Tarif::select('tujuan')->distinct()->pluck('tujuan');

    return view('pelanggan.barang.create', compact('categories', 'newCode', 'asalList', 'tujuanList'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'code_barang' => 'required|string|unique:t_barang_tab,code_barang',
        'title' => 'required|string',
        'm_category_tab_id' => 'required|integer',
        'jumlah' => 'required|integer|min:1',
        'berat' => 'required|numeric|min:0.01',
        'asal' => 'required|string',
        'tujuan' => 'required|string',
        'estimasi_tarif' => 'required|numeric|min:0',
        'asal_latitude' => 'nullable|numeric',
        'asal_longitude' => 'nullable|numeric',
        'tujuan_latitude' => 'nullable|numeric',
        'tujuan_longitude' => 'nullable|numeric',
        'notes' => 'nullable|string',
        'file_barang' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    DB::beginTransaction();
    try {
        $filename = null;
        if ($request->hasFile('file_barang')) {
            $file = $request->file('file_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/barang', $filename);
        }

        $barang = TBarang::create([
            'code_barang' => $request->code_barang,
            'title' => $request->title,
            'users_tab_id' => Auth::id(),
            'm_category_tab_id' => $request->m_category_tab_id,
            'jumlah' => $request->jumlah,
            'berat' => $request->berat,
            'asal' => $request->asal,
            'tujuan' => $request->tujuan,
            'estimasi_tarif' => $request->estimasi_tarif,
            'asal_latitude' => $request->asal_latitude,
            'asal_longitude' => $request->asal_longitude,
            'tujuan_latitude' => $request->tujuan_latitude,
            'tujuan_longitude' => $request->tujuan_longitude,
            'notes' => $request->notes,
            'file_barang' => $filename,
        ]);

        TTransactionTab::create([
            't_barang_tab_id' => $barang->id,
            'users_tab_id' => Auth::id(),
            'status_ref' => 1,
            'm_status_tab_id' => 1,
            'status_active' => 1,
            'status_pelanggan' => true,
            'status_pembayaran' => 'Belum Dibayar',
            'status_verifikasi' => 'Belum Diverifikasi',
            'notes' => 'Pengiriman baru dibuat',
        ]);

        DB::commit();
        return redirect()->route('pelanggan.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal menambahkan barang: ' . $e->getMessage());
    }
}

    public function cekTarif(Request $request)
{
    $request->validate([
        'asal' => 'required|string',
        'tujuan' => 'required|string',
        'berat' => 'required|numeric|min:0.01',
        'jumlah' => 'required|integer|min:1',
    ]);

    $asal = strtolower($request->asal);
    $tujuan = strtolower($request->tujuan);

    $tarif = Tarif::whereRaw('LOWER(asal) = ?', [$asal])
        ->whereRaw('LOWER(tujuan) = ?', [$tujuan])
        ->first();

    if (!$tarif) {
        return response()->json([
            'total' => 0,
            'debug' => 'Tarif tidak ditemukan untuk ' . $asal . ' ke ' . $tujuan,
        ]);
    }

    $total = ($tarif->harga_per_kg * $request->berat) + ($tarif->harga_per_item * $request->jumlah);

    return response()->json([
        'total' => number_format($total, 0, ',', '.'),
        'debug' => 'Tarif ditemukan',
    ]);
}

    public function destroy($id)
    {
        $userId = Auth::id();

        $barang = TBarang::where('id', $id)
            ->where('users_tab_id', $userId)
            ->first();

        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan atau bukan milik Anda.');
        }

        // Cek apakah barang ini masih memiliki transaksi aktif dan statusnya sedang berjalan
        $adaTransaksi = $barang->transactions()
            ->where('status_active', 1)
            ->whereIn('status_ref', [2, 3]) // Diproses atau Dalam Perjalanan
            ->exists();

        if ($adaTransaksi) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sedang dalam proses pengiriman.');
        }

        $barang->delete();

        return back()->with('success', 'Barang berhasil dihapus.');
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $userId = Auth::id();

        $transaksi = TTransactionTab::where('id', $id)
            ->where('users_tab_id', $userId)
            ->where('status_active', 1)
            ->firstOrFail();

        if ($transaksi->status_pembayaran !== 'Belum Dibayar') {
            return back()->with('error', 'Transaksi ini sudah diproses atau dibayar.');
        }

        // Hapus bukti lama jika ada
        if ($transaksi->bukti_pembayaran && Storage::exists('public/bukti_pembayaran/' . $transaksi->bukti_pembayaran)) {
            Storage::delete('public/bukti_pembayaran/' . $transaksi->bukti_pembayaran);
        }

        $filename = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/bukti_pembayaran', $filename);
        }

        $transaksi->update([
            'metode_pembayaran'   => $request->metode_pembayaran,
            'bukti_pembayaran'    => $filename,
            'status_pembayaran'   => 'Menunggu Verifikasi',
            'status_verifikasi'   => 'Belum Diverifikasi',
        ]);

        return redirect()->route('pelanggan.transaction.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function myTransaction()
{
    $barangIds = TBarang::where('users_tab_id', Auth::id())->pluck('id');

    $transactions = TTransactionTab::with(['barang.user', 'status'])
        ->whereIn('t_barang_tab_id', $barangIds)
        ->where('status_active', 1)
        ->where('status_pelanggan', true)
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // Tandai transaksi status_ref 2 dan 4 sebagai telah dibaca di DB

    // Tetap simpan di session untuk kompatibilitas jika kamu pakai notif dari session juga
    return view('pelanggan.transaction.index', compact('transactions'));
}

    public function destroyTransaction($id)
{
    try {
        $transaksi = TTransactionTab::find($id);

        if (!$transaksi) {
            return back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        // Pastikan transaksi milik pelanggan yang sedang login lewat relasi barang
        if ($transaksi->barang->users_tab_id != Auth::id()) {
            return back()->with('error', 'Transaksi ini bukan milik Anda.');
        }

        // Cek status transaksi agar hanya transaksi selesai/batal/belum diproses yang bisa diarsipkan
        if (in_array($transaksi->status_ref, [1, 4, 5, 99])) {
            $transaksi->status_pelanggan = false;
            $transaksi->save();

            return back()->with('success', 'Transaksi berhasil diarsipkan dari tampilan Anda.');
        } else {
            return back()->with('error', 'Transaksi sedang diproses dan tidak bisa dihapus.');
        }
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
    }
}

    public function show($id)
    {
        $barang = TBarang::with('category')
            ->where('id', $id)
            ->where('users_tab_id', Auth::id())
            ->firstOrFail();

        return view('pelanggan.barang.show', compact('barang'));
    }

    public function edit($id)
    {
        $barang = TBarang::where('id', $id)
            ->where('users_tab_id', Auth::id())
            ->firstOrFail();

        $categories = MCategoryTab::all();
        return view('pelanggan.barang.edit', compact('barang', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'm_category_tab_id' => 'required|integer',
            'jumlah' => 'required|integer',
            'berat' => 'required|numeric',
            'asal' => 'required|string',
            'tujuan' => 'required|string',
            'estimasi_tarif' => 'required|numeric',
            'notes' => 'nullable|string',
            'file_barang' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $barang = TBarang::where('id', $id)
            ->where('users_tab_id', Auth::id())
            ->firstOrFail();

        if ($request->hasFile('file_barang')) {
            $file = $request->file('file_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/barang', $filename);
            $barang->file_barang = $filename;
        }

        $barang->update([
            'title' => $request->title,
            'm_category_tab_id' => $request->m_category_tab_id,
            'jumlah' => $request->jumlah,
            'berat' => $request->berat,
            'asal' => $request->asal,
            'tujuan' => $request->tujuan,
            'estimasi_tarif' => $request->estimasi_tarif,
            'notes' => $request->notes,
        ]);

        return redirect()->route('pelanggan.barang.index')->with('success', 'Barang berhasil diperbarui.');
    }


public function tracking(Request $request)
{
$userId = auth()->id();
$search = $request->input('search');

$pengirimanAktif = TTransactionTab::with(['barang', 'driver', 'status'])
    ->whereHas('barang', fn($q) => $q->where('users_tab_id', auth()->id()))
    ->where('status_active', 1)
    ->whereHas('status', fn($q) => $q->whereIn('title', ['Diproses','Dalam Pengiriman']))
    ->get();


    return view('pelanggan.tracking', compact('pengirimanAktif'));
}

    public function profil()
    {
    return view('pelanggan.profile');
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

    public function downloadPDF($id)
    {
        $transaction = TTransactionTab::with(['barang.user', 'status'])
            ->where('id', $id)
            ->where('status_active', 1)
            ->where('status_pelanggan', true)
            ->whereHas('barang', function ($q) {
                $q->where('users_tab_id', Auth::id());
            })
            ->firstOrFail();

        $pdf = Pdf::loadView('pelanggan.transaction.pdf', compact('transaction'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('Transaksi-' . $transaction->barang->title . '.pdf');
    }

public function getDriverLocation($id)
{
    $transaksi = TTransactionTab::with('user')->findOrFail($id);
    $driver = $transaksi->user;

    if ($driver && $driver->latitude && $driver->longitude) {
        return response()->json([
            'success' => true,
            'latitude' => $driver->latitude,
            'longitude' => $driver->longitude
        ]);
    }

    return response()->json(['success' => false]);
}

    public function showTrackingMap($id)
{
    $transaksi = TTransactionTab::with(['driver', 'barang'])->findOrFail($id);

    return view('pelanggan.tracking-map', [
    'driver' => $transaksi->driver,
    'trx' => $transaksi,
    'asal_lat' => $transaksi->barang->asal_latitude,
    'asal_lng' => $transaksi->barang->asal_longitude,
    'tujuan_lat' => $transaksi->barang->tujuan_latitude,
    'tujuan_lng' => $transaksi->barang->tujuan_longitude,
    ]);
    }

}
