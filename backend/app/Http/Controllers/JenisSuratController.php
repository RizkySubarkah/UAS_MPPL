<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJenisSuratRequest;
use App\Http\Requests\UpdateJenisSuratRequest;
use App\Http\Requests\UpdateStatusJenisSuratRequest;
use App\Http\Resources\JenisSuratResource;
use App\Models\JenisSurat;
use Illuminate\Http\JsonResponse;

class JenisSuratController extends Controller
{
    /**
     * FR-03: Menampilkan daftar jenis surat aktif saja (Endpoint Publik)
     */
    public function index(): JsonResponse
    {
        $jenisSurat = JenisSurat::where('aktif', true)->get();

        return response()->json([
            'message' => 'Daftar jenis surat aktif berhasil diambil.',
            'data' => JenisSuratResource::collection($jenisSurat),
        ], 200);
    }

    /**
     * FR-03: Menampilkan detail jenis surat aktif (Endpoint Publik)
     * Mengembalikan 404 jika tidak ditemukan atau berstatus nonaktif.
     */
    public function show(string|int $id): JsonResponse
    {
        $jenisSurat = JenisSurat::where('id_jenis_surat', $id)
            ->where('aktif', true)
            ->first();

        if (! $jenisSurat) {
            return response()->json([
                'message' => 'Jenis surat tidak ditemukan atau berstatus nonaktif.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail jenis surat berhasil diambil.',
            'data' => new JenisSuratResource($jenisSurat),
        ], 200);
    }

    /**
     * FR-09: Menampilkan semua jenis surat termasuk nonaktif (Khusus Admin)
     */
    public function adminIndex(): JsonResponse
    {
        $jenisSurat = JenisSurat::all();

        return response()->json([
            'message' => 'Semua data jenis surat berhasil diambil.',
            'data' => JenisSuratResource::collection($jenisSurat),
        ], 200);
    }

    /**
     * FR-09: Menambah jenis surat baru (Khusus Admin)
     * Default aktif = true jika tidak diberikan.
     */
    public function store(StoreJenisSuratRequest $request): JsonResponse
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => $request->nama_surat,
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
            'aktif' => $request->has('aktif') ? (bool) $request->aktif : true,
        ]);

        return response()->json([
            'message' => 'Jenis surat berhasil ditambahkan.',
            'data' => new JenisSuratResource($jenisSurat),
        ], 201);
    }

    /**
     * FR-09: Mengubah jenis surat (Khusus Admin)
     */
    public function update(UpdateJenisSuratRequest $request, string|int $id): JsonResponse
    {
        $jenisSurat = JenisSurat::find($id);

        if (! $jenisSurat) {
            return response()->json([
                'message' => 'Jenis surat tidak ditemukan.',
            ], 404);
        }

        $payload = [
            'nama_surat' => $request->nama_surat,
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
        ];

        if ($request->has('aktif')) {
            $payload['aktif'] = (bool) $request->aktif;
        }

        $jenisSurat->update($payload);

        return response()->json([
            'message' => 'Jenis surat berhasil diperbarui.',
            'data' => new JenisSuratResource($jenisSurat),
        ], 200);
    }

    /**
     * FR-09: Mengaktifkan atau menonaktifkan status jenis surat (Khusus Admin)
     */
    public function updateStatus(UpdateStatusJenisSuratRequest $request, string|int $id): JsonResponse
    {
        $jenisSurat = JenisSurat::find($id);

        if (! $jenisSurat) {
            return response()->json([
                'message' => 'Jenis surat tidak ditemukan.',
            ], 404);
        }

        $jenisSurat->update([
            'aktif' => (bool) $request->aktif,
        ]);

        return response()->json([
            'message' => 'Status jenis surat berhasil diperbarui.',
            'data' => new JenisSuratResource($jenisSurat),
        ], 200);
    }
}
