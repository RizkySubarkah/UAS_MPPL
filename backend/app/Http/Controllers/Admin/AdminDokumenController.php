<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDokumenController extends Controller
{
    /**
     * Membuka atau mengunduh berkas dokumen privat untuk admin yang terautentikasi.
     */
    public function show(string|int $id): StreamedResponse
    {
        $dokumen = Dokumen::find($id);

        if (! $dokumen) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        // Verifikasi keberadaan file fisik di storage privat
        if (! Storage::disk('local')->exists($dokumen->file)) {
            abort(404, 'File fisik dokumen tidak ditemukan di penyimpanan server.');
        }

        $extension = pathinfo($dokumen->file, PATHINFO_EXTENSION);
        $downloadName = Str::slug($dokumen->nama_dokumen) . ($extension ? '.' . $extension : '');

        return Storage::disk('local')->response($dokumen->file, $downloadName);
    }
}
