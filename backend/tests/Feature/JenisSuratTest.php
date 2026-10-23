<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JenisSuratTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $warga;
    private string $adminToken;
    private string $wargaToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Test',
            'email' => 'admin.test@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->warga = User::create([
            'nama' => 'Warga Test',
            'email' => 'warga.test@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $this->adminToken = $this->admin->createToken('admin_token')->plainTextToken;
        $this->wargaToken = $this->warga->createToken('warga_token')->plainTextToken;
    }

    /**
     * Skenario 4: Publik / Warga melihat daftar jenis surat aktif
     * Hanya jenis surat aktif yang tampil; yang nonaktif tidak tampil.
     */
    public function test_publik_hanya_melihat_jenis_surat_aktif(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Aktif Satu',
            'deskripsi' => 'Deskripsi satu',
            'persyaratan' => 'Syarat satu',
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Nonaktif',
            'deskripsi' => 'Deskripsi nonaktif',
            'persyaratan' => 'Syarat nonaktif',
            'aktif' => false,
        ]);

        $response = $this->getJson('/api/jenis-surat');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => ['id_jenis_surat', 'nama_surat', 'deskripsi', 'persyaratan', 'aktif'],
                ],
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_surat', 'Surat Aktif Satu');
    }

    /**
     * Detail jenis surat aktif berhasil diambil
     */
    public function test_publik_dapat_melihat_detail_jenis_surat_aktif(): void
    {
        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Usaha',
            'deskripsi' => 'Keterangan izin usaha',
            'persyaratan' => 'Foto KTP dan Foto Tempat Usaha',
            'aktif' => true,
        ]);

        $response = $this->getJson("/api/jenis-surat/{$surat->id_jenis_surat}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Detail jenis surat berhasil diambil.',
                'data' => [
                    'id_jenis_surat' => $surat->id_jenis_surat,
                    'nama_surat' => 'Surat Keterangan Usaha',
                    'aktif' => true,
                ],
            ]);
    }

    /**
     * Detail jenis surat nonaktif mengembalikan 404
     */
    public function test_detail_jenis_surat_nonaktif_mengembalikan_404(): void
    {
        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Lama Tidak Dipakai',
            'deskripsi' => 'Arsip lama',
            'persyaratan' => 'Tidak ada',
            'aktif' => false,
        ]);

        $response = $this->getJson("/api/jenis-surat/{$surat->id_jenis_surat}");

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Jenis surat tidak ditemukan atau berstatus nonaktif.',
            ]);
    }

    /**
     * Detail jenis surat dengan ID tidak ditemukan mengembalikan 404
     */
    public function test_detail_jenis_surat_tidak_ditemukan_mengembalikan_404(): void
    {
        $response = $this->getJson('/api/jenis-surat/99999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Jenis surat tidak ditemukan atau berstatus nonaktif.',
            ]);
    }

    /**
     * Skenario 14a: Admin menambah jenis surat baru
     */
    public function test_admin_dapat_menambah_jenis_surat_baru(): void
    {
        $payload = [
            'nama_surat' => 'Surat Keterangan Kematian',
            'deskripsi' => 'Surat keterangan meninggal dunia',
            'persyaratan' => '1. Surat RS / Puskesmas\n2. KTP dan KK',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson('/api/admin/jenis-surat', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Jenis surat berhasil ditambahkan.',
                'data' => [
                    'nama_surat' => 'Surat Keterangan Kematian',
                    'aktif' => true, // default true
                ],
            ]);

        $this->assertDatabaseHas('jenis_surat', [
            'nama_surat' => 'Surat Keterangan Kematian',
            'aktif' => 1,
        ]);
    }

    /**
     * Skenario 14b: Admin mengubah jenis surat
     */
    public function test_admin_dapat_mengubah_jenis_surat(): void
    {
        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Pengantar Nikah',
            'deskripsi' => 'Deskripsi lama',
            'persyaratan' => 'Syarat lama',
            'aktif' => true,
        ]);

        $payload = [
            'nama_surat' => 'Surat Pengantar Nikah (N1-N4)',
            'deskripsi' => 'Deskripsi diperbarui',
            'persyaratan' => '1. KTP Calon Pengantin\n2. Pengantar RT/RW',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->putJson("/api/admin/jenis-surat/{$surat->id_jenis_surat}", $payload);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Jenis surat berhasil diperbarui.',
                'data' => [
                    'nama_surat' => 'Surat Pengantar Nikah (N1-N4)',
                    'deskripsi' => 'Deskripsi diperbarui',
                ],
            ]);

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $surat->id_jenis_surat,
            'nama_surat' => 'Surat Pengantar Nikah (N1-N4)',
        ]);
    }

    /**
     * Admin mengubah status aktif/nonaktif via PATCH /api/admin/jenis-surat/{id}/aktif
     */
    public function test_admin_dapat_mengubah_status_aktif_nonaktif_jenis_surat(): void
    {
        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Status Test',
            'deskripsi' => 'Deskripsi',
            'persyaratan' => 'Persyaratan',
            'aktif' => true,
        ]);

        // Nonaktifkan
        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/jenis-surat/{$surat->id_jenis_surat}/aktif", [
                'aktif' => false,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.aktif', false);

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $surat->id_jenis_surat,
            'aktif' => 0,
        ]);

        // Aktifkan kembali
        $responseAktif = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/jenis-surat/{$surat->id_jenis_surat}/aktif", [
                'aktif' => true,
            ]);

        $responseAktif->assertStatus(200)
            ->assertJsonPath('data.aktif', true);

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $surat->id_jenis_surat,
            'aktif' => 1,
        ]);
    }

    /**
     * Admin melihat semua jenis surat termasuk nonaktif di /api/admin/jenis-surat
     */
    public function test_admin_melihat_semua_jenis_surat_termasuk_nonaktif(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Aktif A',
            'deskripsi' => 'Deskripsi',
            'persyaratan' => 'Syarat',
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Nonaktif B',
            'deskripsi' => 'Deskripsi',
            'persyaratan' => 'Syarat',
            'aktif' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson('/api/admin/jenis-surat');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    /**
     * Warga ditolak 403 saat mengakses endpoint admin jenis surat
     */
    public function test_warga_ditolak_403_saat_mengakses_endpoint_admin_jenis_surat(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->wargaToken}")
            ->getJson('/api/admin/jenis-surat');

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengakses resource ini.',
            ]);
    }

    /**
     * Akses tanpa token ditolak 401 saat membuka endpoint admin jenis surat
     */
    public function test_akses_tanpa_token_ditolak_401_saat_membuka_endpoint_admin_jenis_surat(): void
    {
        $response = $this->getJson('/api/admin/jenis-surat');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
            ]);
    }

    /**
     * Validasi gagal (422) saat menambah jenis surat tanpa kolom wajib
     */
    public function test_validasi_gagal_422_saat_menambah_jenis_surat(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson('/api/admin/jenis-surat', [
                // nama_surat dan persyaratan sengaja dikosongkan
                'deskripsi' => 'Hanya deskripsi',
            ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['nama_surat', 'persyaratan'],
            ]);
    }
}
