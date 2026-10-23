<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JenisSuratResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_jenis_surat' => $this->id_jenis_surat,
            'nama_surat' => $this->nama_surat,
            'deskripsi' => $this->deskripsi,
            'persyaratan' => $this->persyaratan,
            'aktif' => (bool) $this->aktif,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
