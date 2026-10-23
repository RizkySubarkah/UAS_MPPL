<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'dokumen';

    /**
     * Primary key table dokumen sesuai PRD.
     *
     * @var string
     */
    protected $primaryKey = 'id_dokumen';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_pengajuan',
        'nama_dokumen',
        'file',
    ];

    /**
     * Relasi: Setiap Dokumen terkait dengan satu Pengajuan.
     */
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'id_pengajuan', 'id_pengajuan');
    }
}
