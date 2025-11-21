<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\TTransactionTab;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Share data notifikasi ke semua view
        View::composer('*', function ($view) {
            if (!Auth::check()) return;

            $user = Auth::user();
            $role = $user->role->title ?? null;

            // ========== ADMIN ==========
            if ($role === 'admin') {
                // Barang baru menunggu persetujuan admin (status_ref = 1)
                $notifBaru = TTransactionTab::where('status_active', 1)
                    ->where('status_ref', 1)
                    ->count();

                $view->with('notifBaru', $notifBaru);
            }

            // ========== DRIVER ==========
            if ($role === 'driver') {
                // Barang yang ditugaskan ke driver (status_ref = 2)
                $notifTugasBaru = TTransactionTab::where('status_active', 1)
                    ->where('status_ref', 2)
                    ->where('users_tab_id', $user->id)
                    ->count();

                $view->with('notifTugasBaru', $notifTugasBaru);
            }

            // ========== PELANGGAN ==========
                    if ($role === 'pelanggan') {
                $userId = Auth::id();

                $barangIds = \App\Models\TBarang::where('users_tab_id', $userId)->pluck('id');

                // Hitung transaksi yang belum dibaca & status diproses atau selesai
                $notifPelanggan = \App\Models\TTransactionTab::where('status_active', 1)
                    ->whereIn('status_ref', [2, 4])
                    // pake kolom di DB
                    ->whereIn('t_barang_tab_id', $barangIds)
                    ->count();

                $view->with('notifPelanggan', $notifPelanggan);
            }

        });
    }
}
