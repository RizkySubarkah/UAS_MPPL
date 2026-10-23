<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $warga1;
    private User $warga2;
    private string $adminToken;
    private string $warga1Token;
    private string $warga2Token;
    private JenisSurat $suratAktif;
    private JenisSurat $suratNonaktif;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Pengajuan',
            'email' => 'admin.pengajuan@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->warga1 = User::create([
            'nama' => 'Warga Satu',
            'email' => 'warga1@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $this->warga2 = User::create([
            'nama' => 'Warga Dua',
            'email' => 'warga2@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $this->adminToken = $this->admin->createToken('admin_token')->plainTextToken;
        $this->warga1Token = $this->warga1->createToken('warga1_token')->plainTextToken;
        $this->warga2Token = $this->warga2->createToken('warga2_token')->plainTextToken;

        $this->suratAktif = JenisSurat::create([
            'nama_surat' => 'Surat Domisili',
            'deskripsi' => 'Keterangan domisili',
            'persyaratan' => 'KTP dan KK',
            'aktif' => true,
        ]);

        $this->suratNonaktif = JenisSurat::create([
            'nama_surat' => 'Surat Lama Nonaktif',
            'deskripsi' => 'Sudah tidak berlaku',
            'persyaratan' => 'Tidak ada',
            'aktif' => false,
        ]);
    }

    /**
     * Skenario 5: Warga membuat pengajuan surat valid
     * Hasil yang diharapkan: Tersimpan, status Menunggu, catatan null
     */
    public function test_warga_dapat_membuat_pengajuan_valid(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson('/api/pengajuan', [
                'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Pengajuan berhasil dibuat.',
                'data' => [
                    'id_user' => $this->warga1->id_user,
                    'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
                    'status' => 'Menunggu',
                    'catatan' => null,
                ],
            ]);

        $this->assertDatabaseHas('pengajuan', [
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'status' => 'Menunggu',
            'catatan' => null,
        ]);
    }

    /**
     * Uji Catatan Warga Diabaikan saat membuat pengajuan
     */
    public function test_catatan_dari_warga_diabaikan_saat_membuat_pengajuan(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson('/api/pengajuan', [
                'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
                'catatan' => 'Catatan ini harus diabaikan oleh sistem',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.catatan', null);

        $this->assertDatabaseHas('pengajuan', [
            'id_user' => $this->warga1->id_user,
            'catatan' => null,
        ]);
    }

    /**
     * Skenario 15: Pengajuan dengan jenis surat nonaktif ditolak 422
     */
    public function test_pengajuan_dengan_jenis_surat_nonaktif_ditolak_422(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson('/api/pengajuan', [
                'id_jenis_surat' => $this->suratNonaktif->id_jenis_surat,
            ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['id_jenis_surat'],
            ]);
    }

    /**
     * Admin membuat pengajuan ditolak 403
     */
    public function test_admin_membuat_pengajuan_ditolak_403(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson('/api/pengajuan', [
                'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Hanya warga yang dapat membuat pengajuan surat.',
            ]);
    }

    /**
     * Skenario 8: Warga melihat status pengajuannya sendiri
     */
    public function test_warga_melihat_detail_pengajuannya_sendiri(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
            'catatan' => null,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson("/api/pengajuan/{$pengajuan->id_pengajuan}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Detail pengajuan berhasil diambil.',
                'data' => [
                    'id_pengajuan' => $pengajuan->id_pengajuan,
                    'status' => 'Menunggu',
                ],
            ]);
    }

    /**
     * Skenario 9: Warga membuka pengajuan milik Warga lain ditolak 403
     */
    public function test_warga_membuka_pengajuan_milik_warga_lain_ditolak_403(): void
    {
        $pengajuanWarga1 = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
            'catatan' => null,
        ]);

        // Warga 2 mencoba membuka pengajuan Warga 1
        $response = $this->withHeader('Authorization', "Bearer {$this->warga2Token}")
            ->getJson("/api/pengajuan/{$pengajuanWarga1->id_pengajuan}");

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat pengajuan ini.',
            ]);
    }

    /**
     * Skenario 10: Admin melihat daftar dan detail semua pengajuan
     */
    public function test_admin_melihat_daftar_dan_detail_semua_pengajuan(): void
    {
        $p1 = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $p2 = Pengajuan::create([
            'id_user' => $this->warga2->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Diproses',
        ]);

        // Admin lihat daftar semua pengajuan
        $responseList = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson('/api/pengajuan');

        $responseList->assertStatus(200)
            ->assertJsonCount(2, 'data');

        // Admin buka detail pengajuan warga 1
        $responseDetail = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson("/api/pengajuan/{$p1->id_pengajuan}");

        $responseDetail->assertStatus(200)
            ->assertJsonPath('data.pemohon.nama', 'Warga Satu');
    }

    /**
     * Uji Warga hanya melihat pengajuannya sendiri di daftar pengajuan
     */
    public function test_warga_hanya_melihat_pengajuan_miliknya_sendiri(): void
    {
        Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->warga2->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson('/api/pengajuan');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id_user', $this->warga1->id_user);
    }

    /**
     * Skenario 11: Admin mengubah status dan catatan pengajuan
     */
    public function test_admin_mengubah_status_dan_catatan_pengajuan(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/pengajuan/{$pengajuan->id_pengajuan}/status", [
                'status' => 'Diproses',
                'catatan' => 'Berkas sedang diverifikasi petugas.',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Status pengajuan berhasil diperbarui.',
                'data' => [
                    'status' => 'Diproses',
                    'catatan' => 'Berkas sedang diverifikasi petugas.',
                ],
            ]);

        $this->assertDatabaseHas('pengajuan', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status' => 'Diproses',
            'catatan' => 'Berkas sedang diverifikasi petugas.',
        ]);
    }

    /**
     * Skenario 12: Admin menolak tanpa catatan ditolak 422
     */
    public function test_admin_menolak_tanpa_catatan_ditolak_422(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/pengajuan/{$pengajuan->id_pengajuan}/status", [
                'status' => 'Ditolak',
                // Catatan sengaja tidak diisi
            ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['catatan'],
            ]);
    }

    /**
     * Skenario 13: Warga melihat status terbaru setelah diperbarui Admin
     */
    public function test_warga_melihat_status_terbaru_setelah_diperbarui_admin(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        // Admin setujui pengajuan
        $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/pengajuan/{$pengajuan->id_pengajuan}/status", [
                'status' => 'Disetujui',
                'catatan' => 'Surat selesai dan siap diambil.',
            ]);

        // Warga membaca detail status terbaru
        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson("/api/pengajuan/{$pengajuan->id_pengajuan}");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'Disetujui')
            ->assertJsonPath('data.catatan', 'Surat selesai dan siap diambil.');
    }

    /**
     * Skenario 20: Mengubah status pengajuan yang sudah final ditolak 422
     */
    public function test_mengubah_status_pengajuan_yang_sudah_final_ditolak_422(): void
    {
        $pengajuanDisetujui = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Disetujui',
        ]);

        $responseDisetujui = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/pengajuan/{$pengajuanDisetujui->id_pengajuan}/status", [
                'status' => 'Diproses',
            ]);

        $responseDisetujui->assertStatus(422);

        $pengajuanDitolak = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Ditolak',
            'catatan' => 'Dokumen tidak lengkap',
        ]);

        $responseDitolak = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/pengajuan/{$pengajuanDitolak->id_pengajuan}/status", [
                'status' => 'Diproses',
            ]);

        $responseDitolak->assertStatus(422);
    }

    /**
     * Uji transisi status yang tidak diizinkan ditolak 422 (contoh: Diproses ke Menunggu)
     */
    public function test_transisi_status_tidak_diizinkan_ditolak_422(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Diproses',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->patchJson("/api/admin/pengajuan/{$pengajuan->id_pengajuan}/status", [
                'status' => 'Menunggu',
            ]);

        $response->assertStatus(422);
    }

    /**
     * Uji Filter status pada daftar pengajuan
     */
    public function test_filter_status_pengajuan_berfungsi(): void
    {
        Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Diproses',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson('/api/pengajuan?status=Diproses');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'Diproses');

        // Filter status tidak valid menghasilkan 422
        $responseInvalid = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson('/api/pengajuan?status=Sembarang');

        $responseInvalid->assertStatus(422);
    }

    /**
     * Uji Warga mengakses endpoint admin pengajuan ditolak 403
     */
    public function test_warga_mengakses_endpoint_admin_pengajuan_ditolak_403(): void
    {
        $responseRingkasan = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson('/api/admin/ringkasan');

        $responseRingkasan->assertStatus(403);
    }

    /**
     * Uji Admin Ringkasan Pengajuan menghitung dengan benar
     */
    public function test_admin_ringkasan_menghitung_jumlah_pengajuan_per_status(): void
    {
        // 2 Menunggu, 1 Diproses, 1 Disetujui, 0 Ditolak
        Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->warga2->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Diproses',
        ]);

        Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->suratAktif->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Disetujui',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->getJson('/api/admin/ringkasan');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Ringkasan pengajuan berhasil diambil.',
                'data' => [
                    'Menunggu' => 2,
                    'Diproses' => 1,
                    'Disetujui' => 1,
                    'Ditolak' => 0,
                    'total' => 4,
                ],
            ]);
    }

    /**
     * Akses endpoint pengajuan tanpa token ditolak 401
     */
    public function test_akses_pengajuan_tanpa_token_ditolak_401(): void
    {
        $response = $this->getJson('/api/pengajuan');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
            ]);
    }
}
