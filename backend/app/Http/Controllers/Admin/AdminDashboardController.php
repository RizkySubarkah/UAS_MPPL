<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PengajuanStatusService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected PengajuanStatusService $statusService,
    ) {}

    /**
     * Menampilkan dashboard admin dengan ringkasan status pengajuan.
     */
    public function index(): View
    {
        $ringkasan = $this->statusService->getRingkasan();

        return view('admin.dashboard', compact('ringkasan'));
    }
}
