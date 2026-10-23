<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suratList = [
            [
                'nama_surat' => 'Surat Keterangan Domisili',
                'deskripsi' => 'Surat keterangan tempat tinggal / domisili warga di wilayah kelurahan.',
                'persyaratan' => "1. Foto KTP atau Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW",
                'aktif' => true,
            ],
            [
                'nama_surat' => 'Surat Keterangan Tidak Mampu',
                'deskripsi' => 'Surat keterangan untuk keperluan bantuan sosial, beasiswa, atau jaminan kesehatan warga prasejahtera.',
                'persyaratan' => "1. Foto KTP dan Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW\n3. Foto rumah / tempat tinggal",
                'aktif' => true,
            ],
            [
                'nama_surat' => 'Surat Pengantar KTP',
                'deskripsi' => 'Surat pengantar untuk penerbitan baru atau perpanjangan KTP elektronik.',
                'persyaratan' => "1. Foto Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW\n3. Surat Kehilangan dari Kepolisian (jika KTP hilang)",
                'aktif' => true,
            ],
        ];

        foreach ($suratList as $surat) {
            JenisSurat::updateOrCreate(
                ['nama_surat' => $surat['nama_surat']],
                $surat
            );
        }
    }
}
