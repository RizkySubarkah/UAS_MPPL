<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman root (GET /) menampilkan beranda katalog publik (200) hanya dengan jenis surat aktif.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Domisili Aktif',
            'deskripsi' => 'Layanan keterangan tempat tinggal warga.',
            'persyaratan' => "Foto KTP\nSurat Pengantar RT",
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Nonaktif Contoh',
            'deskripsi' => 'Tidak boleh muncul di halaman beranda publik.',
            'persyaratan' => 'KTP',
            'aktif' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Domisili Aktif');
        $response->assertSee('Foto KTP');
        $response->assertSee('Surat Pengantar RT');
        $response->assertDontSee('Surat Keterangan Nonaktif Contoh');
    }
}
