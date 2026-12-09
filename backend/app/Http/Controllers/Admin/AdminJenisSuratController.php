<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisSuratRequest;
use App\Http\Requests\UpdateJenisSuratRequest;
use App\Models\JenisSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminJenisSuratController extends Controller
{
    /**
     * Menampilkan daftar semua jenis surat dengan paginasi, pencarian/filter, dan jumlah pengajuan.
     */
    public function index(Request $request): View
    {
        $query = JenisSurat::withCount('pengajuan')
            ->orderBy('id_jenis_surat', 'asc');

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('aktif', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('aktif', false);
            }
        }

        $jenisSuratList = $query->paginate(10)->withQueryString();
        $currentStatus = $request->query('status');

        $totalSemua = JenisSurat::count();
        $totalAktif = JenisSurat::where('aktif', true)->count();
        $totalNonaktif = JenisSurat::where('aktif', false)->count();

        return view('admin.jenis_surat.index', compact(
            'jenisSuratList',
            'currentStatus',
            'totalSemua',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Menampilkan formulir penambahan jenis surat baru.
     */
    public function create(): View
    {
        return view('admin.jenis_surat.create');
    }

    /**
     * Menyimpan jenis surat baru ke basis data.
     */
    public function store(StoreJenisSuratRequest $request): RedirectResponse
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => $request->nama_surat,
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('admin.jenis-surat.index')
            ->with('success', "Jenis surat '{$jenisSurat->nama_surat}' berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit untuk jenis surat tertentu.
     */
    public function edit(string|int $id): View
    {
        $jenisSurat = JenisSurat::withCount('pengajuan')->findOrFail($id);

        return view('admin.jenis_surat.edit', compact('jenisSurat'));
    }

    /**
     * Memperbarui data jenis surat yang sudah ada di basis data.
     */
    public function update(UpdateJenisSuratRequest $request, string|int $id): RedirectResponse
    {
        $jenisSurat = JenisSurat::findOrFail($id);

        $jenisSurat->update([
            'nama_surat' => $request->nama_surat,
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('admin.jenis-surat.index')
            ->with('success', "Jenis surat '{$jenisSurat->nama_surat}' berhasil diperbarui.");
    }

    /**
     * Mengaktifkan atau menonaktifkan status jenis surat (Toggle status).
     * Tidak menghapus data fisik untuk menjaga integritas pengajuan warga.
     */
    public function toggleAktif(string|int $id): RedirectResponse
    {
        $jenisSurat = JenisSurat::findOrFail($id);

        $statusSebelumnya = $jenisSurat->aktif;
        $jenisSurat->update([
            'aktif' => ! $statusSebelumnya,
        ]);

        $statusTeks = $jenisSurat->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.jenis-surat.index')
            ->with('success', "Status jenis surat '{$jenisSurat->nama_surat}' berhasil {$statusTeks}.");
    }
}
