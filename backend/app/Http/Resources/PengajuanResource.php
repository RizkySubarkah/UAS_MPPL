<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengajuanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_pengajuan' => $this->id_pengajuan,
            'id_user' => $this->id_user,
            'id_jenis_surat' => $this->id_jenis_surat,
            'tanggal_pengajuan' => $this->tanggal_pengajuan?->toISOString() ?? $this->tanggal_pengajuan,
            'status' => $this->status,
            'catatan' => $this->catatan,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'jenis_surat' => new JenisSuratResource($this->whenLoaded('jenisSurat')),
            'pemohon' => $this->whenLoaded('user', function () {
                return [
                    'id_user' => $this->user->id_user,
                    'nama' => $this->user->nama,
                    'email' => $this->user->email,
                ];
            }),
            'dokumen' => DokumenResource::collection($this->whenLoaded('dokumen')),
        ];
    }
}
