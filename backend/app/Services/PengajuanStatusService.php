<?php

namespace App\Services;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengajuanStatusService
{
    /**
     * Matriks aturan transisi status yang sah sesuai PRD Bagian 7.
     */
    public const ALLOWED_TRANSITIONS = [
        'Menunggu' => ['Diproses', 'Disetujui', 'Ditolak'],
        'Diproses' => ['Disetujui', 'Ditolak'],
    ];

    /**
     * Daftar status yang bersifat final (tidak dapat diubah kembali).
     */
    public const FINAL_STATUSES = ['Disetujui', 'Ditolak'];

    /**
     * Memeriksa apakah status bersifat final.
     */
    public function isFinal(string $status): bool
    {
        return in_array($status, self::FINAL_STATUSES, true);
    }

    /**
     * Mendapatkan daftar status berikutnya yang diizinkan dari status saat ini.
     *
     * @return array<int, string>
     */
    public function getAllowedTransitions(string $currentStatus): array
    {
        return self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];
    }

    /**
     * Memeriksa apakah transisi dari status lama ke status baru diizinkan.
     */
    public function canTransition(string $currentStatus, string $newStatus): bool
    {
        return in_array($newStatus, $this->getAllowedTransitions($currentStatus), true);
    }

    /**
     * Memvalidasi dan memperbarui status serta catatan pengajuan dalam satu transaksi basis data.
     *
     * @throws ValidationException
     */
    public function updateStatus(Pengajuan $pengajuan, string $newStatus, ?string $catatan = null): Pengajuan
    {
        // Aturan 7: Disetujui dan Ditolak bersifat final
        if ($this->isFinal($pengajuan->status)) {
            throw ValidationException::withMessages([
                'status' => "Pengajuan dengan status '{$pengajuan->status}' bersifat final dan tidak dapat diubah lagi.",
            ]);
        }

        // Aturan 7: Perpindahan yang diizinkan
        if (! $this->canTransition($pengajuan->status, $newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Perubahan status dari '{$pengajuan->status}' ke '{$newStatus}' tidak diizinkan.",
            ]);
        }

        // Aturan 8: Penolakan wajib disertai catatan
        if ($newStatus === 'Ditolak' && blank($catatan)) {
            throw ValidationException::withMessages([
                'catatan' => 'Catatan penolakan wajib diisi jika status pengajuan Ditolak.',
            ]);
        }

        return DB::transaction(function () use ($pengajuan, $newStatus, $catatan) {
            $pengajuan->update([
                'status' => $newStatus,
                'catatan' => $catatan,
            ]);

            return $pengajuan;
        });
    }

    /**
     * Menghitung ringkasan jumlah pengajuan per status dan total keseluruhan.
     *
     * @return array{Menunggu: int, Diproses: int, Disetujui: int, Ditolak: int, total: int}
     */
    public function getRingkasan(): array
    {
        $counts = [
            'Menunggu' => Pengajuan::where('status', 'Menunggu')->count(),
            'Diproses' => Pengajuan::where('status', 'Diproses')->count(),
            'Disetujui' => Pengajuan::where('status', 'Disetujui')->count(),
            'Ditolak' => Pengajuan::where('status', 'Ditolak')->count(),
        ];

        $counts['total'] = array_sum($counts);

        return $counts;
    }
}
