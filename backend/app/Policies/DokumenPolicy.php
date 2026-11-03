<?php

namespace App\Policies;

use App\Models\Dokumen;
use App\Models\User;

class DokumenPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat/mengunduh file dokumen.
     * Hanya pemilik pengajuan terkait atau Admin yang diizinkan.
     */
    public function view(User $user, Dokumen $dokumen): bool
    {
        return $user->role === 'admin' || (int) $dokumen->pengajuan->id_user === (int) $user->id_user;
    }
}
