<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'jenis_surat';

    /**
     * Primary key table jenis_surat sesuai PRD.
     *
     * @var string
     */
    protected $primaryKey = 'id_jenis_surat';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_surat',
        'deskripsi',
        'persyaratan',
        'aktif',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    /**
     * Relasi: Satu Jenis Surat dapat dipakai oleh banyak Pengajuan.
     */
    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'id_jenis_surat', 'id_jenis_surat');
    }
}
