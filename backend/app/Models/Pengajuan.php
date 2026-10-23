<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'pengajuan';

    /**
     * Primary key table pengajuan sesuai PRD.
     *
     * @var string
     */
    protected $primaryKey = 'id_pengajuan';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_user',
        'id_jenis_surat',
        'tanggal_pengajuan',
        'status',
        'catatan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'datetime',
        ];
    }

    /**
     * Relasi: Setiap Pengajuan dimiliki oleh satu User (Warga).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi: Setiap Pengajuan merujuk ke satu Jenis Surat.
     */
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'id_jenis_surat', 'id_jenis_surat');
    }

    /**
     * Relasi: Satu Pengajuan dapat memiliki banyak Dokumen.
     */
    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_pengajuan', 'id_pengajuan');
    }
}
