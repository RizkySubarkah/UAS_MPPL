<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexPengajuanRequest;
use App\Http\Requests\StorePengajuanRequest;
use App\Http\Requests\UpdateStatusPengajuanRequest;
use App\Http\Resources\PengajuanResource;
use App\Models\Pengajuan;
use App\Services\PengajuanStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PengajuanController extends Controller
{
    public function __construct(
        protected PengajuanStatusService $statusService,
    ) {}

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

        if ($request->user()->cannot('view', $pengajuan)) {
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
     * Menegakkan aturan transisi status dan finalitas status melalui PengajuanStatusService.
     */
    public function updateStatus(UpdateStatusPengajuanRequest $request, string|int $id): JsonResponse
    {
        $pengajuan = Pengajuan::with(['jenisSurat', 'user', 'dokumen'])->find($id);

        if (! $pengajuan) {
            return response()->json([
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        try {
            $this->statusService->updateStatus($pengajuan, $request->status, $request->catatan);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $firstMessage = collect($errors)->flatten()->first() ?? 'Data yang diberikan tidak valid.';

            return response()->json([
                'message' => $firstMessage,
                'errors' => $errors,
            ], 422);
        }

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
        $counts = $this->statusService->getRingkasan();

        return response()->json([
            'message' => 'Ringkasan pengajuan berhasil diambil.',
            'data' => $counts,
        ], 200);
    }
}
