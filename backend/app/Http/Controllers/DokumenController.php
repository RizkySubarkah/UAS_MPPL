<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadDokumenRequest;
use App\Http\Resources\DokumenResource;
use App\Models\Dokumen;
use App\Models\Pengajuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    /**
     * FR-05: Upload Dokumen Persyaratan (Multipart/form-data).
     * Hanya Warga PEMILIK pengajuan.
     */
    public function store(UploadDokumenRequest $request, string|int $id): JsonResponse
    {
        $pengajuan = Pengajuan::find($id);

        if (! $pengajuan) {
            return response()->json([
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        $user = $request->user();

        // Hanya warga pemilik yang diizinkan (Admin atau warga lain ditolak 403)
        if ($user->role !== 'warga' || (int) $pengajuan->id_user !== (int) $user->id_user) {
            return response()->json([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengunggah dokumen ke pengajuan ini.',
            ], 403);
        }

        // Upload hanya boleh saat status Menunggu atau Diproses
        if (! in_array($pengajuan->status, ['Menunggu', 'Diproses'], true)) {
            return response()->json([
                'message' => "Dokumen hanya dapat diunggah saat status pengajuan 'Menunggu' atau 'Diproses'.",
            ], 422);
        }

        // Maksimal 5 dokumen per pengajuan
        if ($pengajuan->dokumen()->count() >= 5) {
            return response()->json([
                'message' => 'Maksimal 5 dokumen per pengajuan. Kuota dokumen telah terpenuhi.',
            ], 422);
        }

        // Simpan file ke storage privat Laravel (disk local -> storage/app/private)
        // Nama acak di subfolder per pengajuan
        $file = $request->file('file');
        $storedPath = $file->store("dokumen/{$pengajuan->id_pengajuan}", 'local');

        try {
            $dokumen = DB::transaction(function () use ($pengajuan, $request, $storedPath) {
                return Dokumen::create([
                    'id_pengajuan' => $pengajuan->id_pengajuan,
                    'nama_dokumen' => $request->nama_dokumen,
                    'file' => $storedPath,
                ]);
            });
        } catch (\Throwable $e) {
            // Jika record DB gagal tersimpan, hapus kembali file fisik (cegah file yatim)
            if ($storedPath && Storage::disk('local')->exists($storedPath)) {
                Storage::disk('local')->delete($storedPath);
            }
            throw $e;
        }

        return response()->json([
            'message' => 'Dokumen berhasil diunggah.',
            'data' => new DokumenResource($dokumen),
        ], 201);
    }

    /**
     * FR-05 & FR-07: Melihat daftar dokumen suatu pengajuan.
     * Hanya pemilik atau Admin yang berhak melihat.
     */
    public function index(Request $request, string|int $id): JsonResponse
    {
        $pengajuan = Pengajuan::with('dokumen')->find($id);

        if (! $pengajuan) {
            return response()->json([
                'message' => 'Pengajuan tidak ditemukan.',
            ], 404);
        }

        $user = $request->user();

        if ($request->user()->cannot('view', $pengajuan)) {
            return response()->json([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat dokumen pengajuan ini.',
            ], 403);
        }

        return response()->json([
            'message' => 'Daftar dokumen berhasil diambil.',
            'data' => DokumenResource::collection($pengajuan->dokumen),
        ], 200);
    }

    /**
     * FR-06: Mengunduh / membuka file dokumen secara terotorisasi.
     * Hanya pemilik pengajuan atau Admin yang berhak mengakses file.
     */
    public function show(Request $request, string|int $id): JsonResponse|StreamedResponse
    {
        $dokumen = Dokumen::with('pengajuan')->find($id);

        if (! $dokumen) {
            return response()->json([
                'message' => 'Dokumen tidak ditemukan.',
            ], 404);
        }

        $user = $request->user();

        // Otorisasi via DokumenPolicy: pemilik pengajuan atau Admin
        if ($request->user()->cannot('view', $dokumen)) {
            return response()->json([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengunduh dokumen ini.',
            ], 403);
        }

        // Verifikasi keberadaan file fisik di storage privat
        if (! Storage::disk('local')->exists($dokumen->file)) {
            return response()->json([
                'message' => 'File fisik dokumen tidak ditemukan di penyimpanan server.',
            ], 404);
        }

        $extension = pathinfo($dokumen->file, PATHINFO_EXTENSION);
        $downloadName = Str::slug($dokumen->nama_dokumen) . ($extension ? '.' . $extension : '');

        return Storage::disk('local')->response($dokumen->file, $downloadName);
    }
}
