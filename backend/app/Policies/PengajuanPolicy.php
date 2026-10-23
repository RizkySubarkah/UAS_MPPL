<?php

namespace App\Policies;

use App\Models\Pengajuan;
use App\Models\User;

class PengajuanPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat detail pengajuan.
     * Hanya pemilik (Warga bersangkutan) atau Admin yang diizinkan.
     */
    public function view(User $user, Pengajuan $pengajuan): bool
    {
        return $user->role === 'admin' || (int) $user->id_user === (int) $pengajuan->id_user;
    }
}
