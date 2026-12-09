<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWebPengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $wargaUser;
    protected JenisSurat $jenisSurat;
    protected string $testPassword = 'PasswordPengujian123!';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->adminUser = User::create([
            'nama' => 'Petugas Admin Kelurahan',
            'email' => 'admin.kelurahan@test.local',
            'password' => Hash::make($this->testPassword),
            'role' => 'admin',
        ]);

        $this->wargaUser = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi.santoso@warga.test',
            'password' => Hash::make($this->testPassword),
            'role' => 'warga',
        ]);

        $this->jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Domisili',
            'persyaratan' => 'KTP dan Kartu Keluarga',
            'aktif' => true,
        ]);
    }

    /**
     * Skenario 27: Daftar Pengajuan Web Admin (Urutan terbaru, kolom pemohon, jenis surat, tanggal ID, lencana).
     */
    public function test_skenario_27_admin_melihat_daftar_pengajuan_terbaru_dan_format(): void
    {
        $p1 = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now()->subDay(),
            'status' => 'Menunggu',
        ]);

        $p2 = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Diproses',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/pengajuan');

        $response->assertStatus(200);
        $response->assertViewIs('admin.pengajuan.index');

        // Pastikan kolom pemohon, jenis surat, dan badge status tampil
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi.santoso@warga.test');
        $response->assertSee('Surat Keterangan Domisili');
        $response->assertSee('Menunggu');
        $response->assertSee('Diproses');
        $response->assertSee('kd-badge--menunggu');
        $response->assertSee('kd-badge--diproses');

        // Verifikasi urutan: pengajuan terbaru ($p2) muncul sebelum $p1
        $response->assertViewHas('pengajuanList', function ($list) use ($p1, $p2) {
            return $list->first()->id_pengajuan === $p2->id_pengajuan
                && $list->last()->id_pengajuan === $p1->id_pengajuan;
        });
    }

    /**
     * Skenario 27: Filter status pada daftar pengajuan web admin.
     */
    public function test_skenario_27_filter_status_pengajuan_web_admin(): void
    {
        Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now()->subDays(2),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now()->subDay(),
            'status' => 'Diproses',
        ]);

        $responseDiproses = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/pengajuan?status=Diproses');

        $responseDiproses->assertStatus(200);
        $responseDiproses->assertViewHas('pengajuanList', function ($list) {
            return $list->count() === 1 && $list->first()->status === 'Diproses';
        });

        $responseMenunggu = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/pengajuan?status=Menunggu');

        $responseMenunggu->assertStatus(200);
        $responseMenunggu->assertViewHas('pengajuanList', function ($list) {
            return $list->count() === 1 && $list->first()->status === 'Menunggu';
        });
    }

    /**
     * Skenario 27: Paginasi 10 item per halaman pada web admin.
     */
    public function test_skenario_27_paginasi_sepuluh_item_pada_daftar_pengajuan(): void
    {
        for ($i = 0; $i < 15; $i++) {
            Pengajuan::create([
                'id_user' => $this->wargaUser->id_user,
                'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
                'tanggal_pengajuan' => now()->subMinutes(15 - $i),
                'status' => 'Menunggu',
            ]);
        }

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/pengajuan');

        $response->assertStatus(200);
        $response->assertViewHas('pengajuanList', function ($list) {
            return $list->count() === 10 && $list->total() === 15 && $list->hasMorePages();
        });
    }

    /**
     * Skenario 28: Detail Pengajuan Web Admin (Pemohon, Jenis Surat, Status, Catatan, Berkas Dokumen).
     */
    public function test_skenario_28_admin_melihat_detail_pengajuan_dan_dokumen(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
            'catatan' => 'Menunggu verifikasi awal berkas.',
        ]);

        $fileDummy = UploadedFile::fake()->create('ktp_warga.pdf', 300, 'application/pdf');
        $path = $fileDummy->store('dokumen/' . $pengajuan->id_pengajuan, 'local');

        $dokumen = Dokumen::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'nama_dokumen' => 'Kartu Tanda Penduduk',
            'file' => $path,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get("/admin/pengajuan/{$pengajuan->id_pengajuan}");

        $response->assertStatus(200);
        $response->assertViewIs('admin.pengajuan.show');

        // Memastikan data tampil
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi.santoso@warga.test');
        $response->assertSee('Surat Keterangan Domisili');
        $response->assertSee('Menunggu verifikasi awal berkas.');
        $response->assertSee('Kartu Tanda Penduduk');
        $response->assertSee("/admin/dokumen/{$dokumen->id_dokumen}");
    }

    /**
     * Skenario 29: Admin memperbarui status pengajuan menggunakan service terpusat.
     */
    public function test_skenario_29_admin_memperbarui_status_pengajuan_sukses(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->patch("/admin/pengajuan/{$pengajuan->id_pengajuan}/status", [
                'status' => 'Diproses',
                'catatan' => 'Berkas sedang diverifikasi petugas.',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.pengajuan.show', $pengajuan->id_pengajuan));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status' => 'Diproses',
            'catatan' => 'Berkas sedang diverifikasi petugas.',
        ]);
    }

    /**
     * Skenario 29: Penolakan pengajuan wajib menyertakan catatan; input lama terjaga.
     */
    public function test_skenario_29_penolakan_tanpa_catatan_menghasilkan_error_validasi(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->from("/admin/pengajuan/{$pengajuan->id_pengajuan}")
            ->patch("/admin/pengajuan/{$pengajuan->id_pengajuan}/status", [
                'status' => 'Ditolak',
                'catatan' => '',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect("/admin/pengajuan/{$pengajuan->id_pengajuan}");
        $response->assertSessionHasErrors('catatan');

        $this->assertDatabaseHas('pengajuan', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status' => 'Menunggu',
        ]);
    }

    /**
     * Skenario 29: Form pembaruan status disembunyikan jika status sudah final.
     */
    public function test_skenario_29_form_status_disembunyikan_bila_sudah_final(): void
    {
        $pengajuanDisetujui = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Disetujui',
            'catatan' => 'Surat selesai ditandatangani.',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get("/admin/pengajuan/{$pengajuanDisetujui->id_pengajuan}");

        $response->assertStatus(200);
        $response->assertSee('Keputusan Telah Final');
        $response->assertDontSee('Simpan keputusan');
        $response->assertDontSee('name="status"', false);

        // Percobaan PATCH pada status final ditolak
        $responsePatch = $this->actingAs($this->adminUser, 'web')
            ->patch("/admin/pengajuan/{$pengajuanDisetujui->id_pengajuan}/status", [
                'status' => 'Diproses',
            ]);

        $responsePatch->assertStatus(302);
        $responsePatch->assertSessionHasErrors('status');
    }

    /**
     * Skenario 30: Membuka dokumen dari disk privat untuk admin yang login.
     */
    public function test_skenario_30_admin_dapat_membuka_dokumen_privat(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $fileDummy = UploadedFile::fake()->create('ktp_resmi.pdf', 200, 'application/pdf');
        $path = $fileDummy->store('dokumen/' . $pengajuan->id_pengajuan, 'local');

        $dokumen = Dokumen::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'nama_dokumen' => 'KTP Resmi',
            'file' => $path,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get("/admin/dokumen/{$dokumen->id_dokumen}");

        $response->assertStatus(200);

        // Path internal storage/app/private/ tidak boleh bocor
        $response->assertDontSee('storage/app/private');
    }

    /**
     * Skenario 30: Tamu yang mengakses dokumen dialihkan ke login, Warga ditolak 403.
     */
    public function test_skenario_30_akses_dokumen_privat_tamu_dan_warga_ditolak(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $fileDummy = UploadedFile::fake()->create('dokumen_rahasia.pdf', 100, 'application/pdf');
        $path = $fileDummy->store('dokumen/' . $pengajuan->id_pengajuan, 'local');

        $dokumen = Dokumen::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'nama_dokumen' => 'Dokumen Rahasia',
            'file' => $path,
        ]);

        // 1. Tamu tanpa sesi dialihkan ke /admin/login
        $responseGuest = $this->get("/admin/dokumen/{$dokumen->id_dokumen}");
        $responseGuest->assertStatus(302);
        $responseGuest->assertRedirect('/admin/login');

        // 2. Warga yang login di web ditolak 403
        $responseWarga = $this->actingAs($this->wargaUser, 'web')
            ->get("/admin/dokumen/{$dokumen->id_dokumen}");
        $responseWarga->assertStatus(403);
    }

    /**
     * Skenario 30: Dokumen tercatat di basis data tetapi file fisik hilang mengembalikan 404.
     */
    public function test_skenario_30_file_fisik_hilang_mengembalikan_404(): void
    {
        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        $dokumenHilang = Dokumen::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'nama_dokumen' => 'File Hilang',
            'file' => 'dokumen/' . $pengajuan->id_pengajuan . '/file_fiktif.pdf',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get("/admin/dokumen/{$dokumenHilang->id_dokumen}");

        $response->assertStatus(404);
    }

    /**
     * Verifikasi bahwa Warga yang login lewat API (Bearer token) tidak bisa membuka route web admin.
     */
    public function test_warga_login_api_token_tidak_bisa_membuka_route_web_admin(): void
    {
        // Generate Sanctum token untuk warga
        $token = $this->wargaUser->createToken('warga-api-token')->plainTextToken;

        // Mencoba akses daftar pengajuan web admin dengan Bearer token (tanpa session web)
        $responsePengajuan = $this->withHeader('Authorization', "Bearer {$token}")
            ->get('/admin/pengajuan');

        // Harus dialihkan ke /admin/login karena auth:web tidak membaca Bearer token
        $responsePengajuan->assertStatus(302);
        $responsePengajuan->assertRedirect('/admin/login');

        // Mencoba akses dokumen web admin dengan Bearer token
        $responseDokumen = $this->withHeader('Authorization', "Bearer {$token}")
            ->get('/admin/dokumen/1');

        $responseDokumen->assertStatus(302);
        $responseDokumen->assertRedirect('/admin/login');
    }
}
