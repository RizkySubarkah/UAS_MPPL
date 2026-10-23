<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexPengajuanRequest;
use App\Http\Requests\StorePengajuanRequest;
use App\Http\Requests\UpdateStatusPengajuanRequest;
use App\Http\Resources\PengajuanResource;
use App\Models\Pengajuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    /**
     * FR-07: Melihat daftar riwayat pengajuan.
     * Warga: hanya miliknya sendiri.
     * Admin: semua pengajuan dengan opsi filter ?status=.
     */
    public function index(IndexPengajuanRequest $request): JsonResponse
    {
        $user = $request->user();

        $query = Pengajuan::with(['jenisSurat', 'dokumen']);

        if ($user->role === 'warga') {
            $query->where('id_user', $user->id_user);
        } else {
            // Eager load data user/pemohon untuk Admin
            $query->with('user');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuan = $query->orderBy('tanggal_pengajuan', 'desc')
            ->orderBy('id_pengajuan', 'desc')
            ->get();

        return response()->json([
            'message' => 'Daftar pengajuan berhasil diambil.',
            'data' => PengajuanResource::collection($pengajuan),
        ], 200);
    }

    /**
     * FR-04: Pengajuan Surat Digital (Khusus Warga).
     * Admin ditolak (403). Input catatan dari warga diabaikan.
     */
    public function store(StorePengajuanRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'warga') {
            return response()->json([
                'message' => 'Hanya warga yang dapat membuat pengajuan surat.',
            ], 403);
        }

        $pengajuan = Pengajuan::create([
            'id_user' => $user->id_user,
            'id_jenis_surat' => $request->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
            'catatan' => null, // Catatan hanya boleh diisi Admin saat proses review
        ]);

        $pengajuan->load(['jenisSurat', 'dokumen']);

        return response()->json([
            'message' => 'Pengajuan berhasil dibuat.',
            'data' => new PengajuanResource($pengajuan),
        ], 201);
    }

    /**
     * FR-07: Detail Pengajuan Surat.
     * Hanya pemilik (Warga terkait) atau Admin yang berhak melihat.
     */
    public function show(Request $request, string|int $id): JsonResponse
    {
        $pengajuan = Pengajuan::with(['jenisSurat', 'user', 'dokumen'])->find($id);

        if (! $pengajuan) {
            return response()->json([
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        $user = $request->user();

        if ($user->role !== 'admin' && (int) $pengajuan->id_user !== (int) $user->id_user) {
            return response()->json([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat pengajuan ini.',
            ], 403);
        }

        return response()->json([
            'message' => 'Detail pengajuan berhasil diambil.',
            'data' => new PengajuanResource($pengajuan),
        ], 200);
    }

    /**
     * FR-08: Pemeriksaan dan Keputusan Admin (Ubah Status & Catatan).
     * Menegakkan aturan transisi status dan finalitas status (PRD Bagian 7).
     */
    public function updateStatus(UpdateStatusPengajuanRequest $request, string|int $id): JsonResponse
    {
        $pengajuan = Pengajuan::with(['jenisSurat', 'user', 'dokumen'])->find($id);

        if (! $pengajuan) {
            return response()->json([
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        // Aturan 7: Disetujui dan Ditolak bersifat final
        if (in_array($pengajuan->status, ['Disetujui', 'Ditolak'], true)) {
            return response()->json([
                'message' => "Pengajuan dengan status '{$pengajuan->status}' bersifat final dan tidak dapat diubah lagi.",
            ], 422);
        }

        // Aturan 7: Perpindahan yang diizinkan
        $allowedTransitions = [
            'Menunggu' => ['Diproses', 'Disetujui', 'Ditolak'],
            'Diproses' => ['Disetujui', 'Ditolak'],
        ];

        if (! in_array($request->status, $allowedTransitions[$pengajuan->status] ?? [], true)) {
            return response()->json([
                'message' => "Perubahan status dari '{$pengajuan->status}' ke '{$request->status}' tidak diizinkan.",
            ], 422);
        }

        // Aturan 8: Penolakan wajib disertai catatan
        if ($request->status === 'Ditolak' && blank($request->catatan)) {
            return response()->json([
                'message' => 'Catatan penolakan wajib diisi jika status pengajuan Ditolak.',
                'errors' => [
                    'catatan' => ['Catatan penolakan wajib diisi jika status pengajuan Ditolak.'],
                ],
            ], 422);
        }

        // Simpan dalam satu operasi
        DB::transaction(function () use ($pengajuan, $request) {
            $pengajuan->update([
                'status' => $request->status,
                'catatan' => $request->catatan,
            ]);
        });

        return response()->json([
            'message' => 'Status pengajuan berhasil diperbarui.',
            'data' => new PengajuanResource($pengajuan->fresh(['jenisSurat', 'user', 'dokumen'])),
        ], 200);
    }

    /**
     * FR-08 & PRD Bagian 9: Ringkasan jumlah pengajuan per status (Khusus Admin).
     */
    public function ringkasan(): JsonResponse
    {
        $counts = [
            'Menunggu' => Pengajuan::where('status', 'Menunggu')->count(),
            'Diproses' => Pengajuan::where('status', 'Diproses')->count(),
            'Disetujui' => Pengajuan::where('status', 'Disetujui')->count(),
            'Ditolak' => Pengajuan::where('status', 'Ditolak')->count(),
        ];

        $counts['total'] = array_sum($counts);

        return response()->json([
            'message' => 'Ringkasan pengajuan berhasil diambil.',
            'data' => $counts,
        ], 200);
    }
}
