<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Services\PengajuanStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminPengajuanController extends Controller
{
    public function __construct(
        protected PengajuanStatusService $statusService,
    ) {}

    /**
     * Menampilkan daftar semua pengajuan surat diurutkan terbaru dengan paginasi 10 dan filter status.
     */
    public function index(Request $request): View
    {
        $query = Pengajuan::with(['user', 'jenisSurat'])
            ->orderBy('tanggal_pengajuan', 'desc')
            ->orderBy('id_pengajuan', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuanList = $query->paginate(10)->withQueryString();
        $currentStatus = $request->query('status');

        return view('admin.pengajuan.index', compact('pengajuanList', 'currentStatus'));
    }

    /**
     * Menampilkan detail pengajuan surat beserta pemohon, status, catatan, dan daftar dokumen.
     */
    public function show(string|int $id): View
    {
        $pengajuan = Pengajuan::with(['user', 'jenisSurat', 'dokumen'])->findOrFail($id);

        $allowedTransitions = $this->statusService->getAllowedTransitions($pengajuan->status);
        $isFinal = $this->statusService->isFinal($pengajuan->status);

        return view('admin.pengajuan.show', compact('pengajuan', 'allowedTransitions', 'isFinal'));
    }

    /**
     * Memperbarui status dan catatan pengajuan menggunakan PengajuanStatusService.
     */
    public function updateStatus(Request $request, string|int $id): RedirectResponse
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $request->validate([
            'status' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
        ], [
            'status.required' => 'Status keputusan wajib dipilih.',
        ]);

        try {
            $this->statusService->updateStatus($pengajuan, $request->status, $request->catatan);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('admin.pengajuan.show', $id)
            ->with('success', "Status pengajuan berhasil diperbarui menjadi '{$request->status}'.");
    }
}
