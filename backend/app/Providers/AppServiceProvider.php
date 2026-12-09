<?php

namespace App\Providers;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Menyediakan jumlah pengajuan berstatus Menunggu untuk badge menu Pengajuan di sidebar
        View::composer('partials.admin-sidebar', function ($view) {
            $view->with('menungguCount', Pengajuan::where('status', 'Menunggu')->count());
        });

        // Menyediakan 5 pengajuan terbaru untuk tabel pada halaman Dashboard tanpa mengubah logika controller
        View::composer('admin.dashboard', function ($view) {
            $pengajuanTerbaru = Pengajuan::with(['user', 'jenisSurat'])
                ->orderBy('tanggal_pengajuan', 'desc')
                ->orderBy('id_pengajuan', 'desc')
                ->limit(5)
                ->get();

            $view->with('pengajuanTerbaru', $pengajuanTerbaru);
        });
    }
}
