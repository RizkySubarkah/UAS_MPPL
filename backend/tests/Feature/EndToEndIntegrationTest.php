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

/**
 * Pengujian Integrasi End-to-End Lintas Modul (CP-12)
 * Memverifikasi sinkronisasi nyata antara REST API (Mobile Flutter),
 * Web Admin Portal (Session Guard & Blade), Storage Privat, dan Database MySQL.
 */
class EndToEndIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected string $adminPassword = 'AdminE2EPassword123!';
    protected string $wargaPassword = 'WargaE2EPassword123!';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->adminUser = User::create([
            'nama' => 'Petugas Kelurahan E2E',
            'email' => 'admin.e2e@kelurahan.test',
            'password' => Hash::make($this->adminPassword),
            'role' => 'admin',
        ]);
    }

    /**
     * E2E Alur 1: Siklus Lengkap Lintas Kanal (Admin Web buat layanan -> Warga daftar & login API ->
     * Warga ajukan & upload dokumen privat -> Admin Web periksa, buka dokumen, proses & setujui ->
     * Warga relogin & sinkronisasi status terbaru).
     */
    public function test_e2e_siklus_lengkap_layanan_surat_warga_api_dan_admin_web(): void
    {
        // 1. Admin login ke portal Web Admin & membuat jenis surat baru (W-3)
        $this->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => $this->adminPassword,
        ])->assertRedirect('/admin');

        $this->post('/admin/jenis-surat', [
            'nama_surat' => 'Surat Keterangan Domisili Usaha',
            'deskripsi' => 'Layanan domisili usaha mikro di wilayah kelurahan.',
            'persyaratan' => "1. Fotokopi KTP\n2. Surat Pengantar RT/RW",
            'aktif' => '1',
        ])->assertRedirect('/admin/jenis-surat');

        $jenisSurat = JenisSurat::where('nama_surat', 'Surat Keterangan Domisili Usaha')->firstOrFail();

        // Admin logout dari portal web sementara
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest('web');

        // 2. Warga baru registrasi dan login melalui REST API (simulasi Flutter Mobile)
        $registerRes = $this->postJson('/api/register', [
            'nama' => 'Siti Aminah',
            'email' => 'siti.aminah@warga.test',
            'password' => $this->wargaPassword,
            'password_confirmation' => $this->wargaPassword,
        ]);
        $registerRes->assertStatus(201);
        $this->assertEquals('warga', $registerRes->json('data.user.role'));

        $loginRes = $this->postJson('/api/login', [
            'email' => 'siti.aminah@warga.test',
            'password' => $this->wargaPassword,
        ]);
        $loginRes->assertStatus(200);
        $wargaToken = $loginRes->json('data.token');
        $this->assertNotEmpty($wargaToken);

        // 3. Warga melihat katalog aktif & menemukan jenis surat yang dibuat Admin Web
        $katalogRes = $this->getJson('/api/jenis-surat');
        $katalogRes->assertStatus(200);
        $katalogRes->assertJsonFragment([
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'nama_surat' => 'Surat Keterangan Domisili Usaha',
        ]);

        // 4. Warga membuat pengajuan surat & mengunggah dokumen persyaratan privat
        $buatPengajuanRes = $this->withToken($wargaToken)->postJson('/api/pengajuan', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'catatan' => 'Coba sisip catatan dari warga', // Harus diabaikan oleh sistem
        ]);
        $buatPengajuanRes->assertStatus(201);
        $idPengajuan = $buatPengajuanRes->json('data.id_pengajuan');
        $this->assertEquals('Menunggu', $buatPengajuanRes->json('data.status'));
        $this->assertNull($buatPengajuanRes->json('data.catatan'));

        $pdfFile = UploadedFile::fake()->create('ktp_siti.pdf', 300, 'application/pdf');
        $uploadRes = $this->withToken($wargaToken)->post("/api/pengajuan/{$idPengajuan}/dokumen", [
            'nama_dokumen' => 'KTP Pemohon',
            'file' => $pdfFile,
        ], ['Accept' => 'application/json']);

        $uploadRes->assertStatus(201);
        $idDokumen = $uploadRes->json('data.id_dokumen');

        $dokumenRecord = Dokumen::findOrFail($idDokumen);
        Storage::disk('local')->assertExists($dokumenRecord->file);

        // 5. Admin login kembali ke Web Admin -> melihat dashboard, daftar, detail, dan dokumen privat
        $this->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => $this->adminPassword,
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertViewHas('ringkasan', function ($ringkasan) {
                return $ringkasan['Menunggu'] === 1 && $ringkasan['total'] === 1;
            });

        $this->get('/admin/pengajuan')
            ->assertStatus(200)
            ->assertSee('Siti Aminah')
            ->assertSee('Surat Keterangan Domisili Usaha');

        $this->get("/admin/pengajuan/{$idPengajuan}")
            ->assertStatus(200)
            ->assertSee('KTP Pemohon');

        // Admin membuka dokumen privat warga via route aman Web Admin
        $streamRes = $this->get("/admin/dokumen/{$idDokumen}");
        $streamRes->assertStatus(200);

        // 6. Admin Web mengubah status: Menunggu -> Diproses -> Disetujui
        $this->patch("/admin/pengajuan/{$idPengajuan}/status", [
            'status' => 'Diproses',
            'catatan' => 'Berkas sedang diverifikasi petugas.',
        ])->assertRedirect("/admin/pengajuan/{$idPengajuan}");

        $this->patch("/admin/pengajuan/{$idPengajuan}/status", [
            'status' => 'Disetujui',
            'catatan' => 'Surat telah disetujui dan siap diambil di loket kelurahan.',
        ])->assertRedirect("/admin/pengajuan/{$idPengajuan}");

        // Pastikan setelah Disetujui (Final), form status di Web Admin tidak lagi ditampilkan
        $this->get("/admin/pengajuan/{$idPengajuan}")
            ->assertStatus(200)
            ->assertSee('Disetujui')
            ->assertSee('Surat telah disetujui dan siap diambil di loket kelurahan.')
            ->assertDontSee('Simpan keputusan');

        // Admin menutup sesi browser Web Admin agar cookie sesi tidak bercampur dengan sesi API Flutter pada runner test
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->app['auth']->forgetGuards();

        // 7. Simulasi Skenario 16: Warga logout lalu login ulang (reload aplikasi), data tetap utuh & tersinkron
        $this->withToken($wargaToken)->postJson('/api/logout')->assertStatus(200);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->app['auth']->forgetGuards();

        // Pastikan token lama yang sudah logout tidak bisa dipakai lagi (401)
        $this->withToken($wargaToken)->getJson('/api/pengajuan')->assertStatus(401);
        $this->app['auth']->forgetGuards();

        $reloginRes = $this->postJson('/api/login', [
            'email' => 'siti.aminah@warga.test',
            'password' => $this->wargaPassword,
        ]);
        $reloginRes->assertStatus(200);
        $newToken = $reloginRes->json('data.token');

        $riwayatRes = $this->withToken($newToken)->getJson('/api/pengajuan');
        $riwayatRes->assertStatus(200);
        $riwayatRes->assertJsonFragment([
            'id_pengajuan' => $idPengajuan,
            'status' => 'Disetujui',
            'catatan' => 'Surat telah disetujui dan siap diambil di loket kelurahan.',
        ]);

        // Warga mencoba upload dokumen tambahan saat status sudah Disetujui -> harus ditolak 422
        $extraPdf = UploadedFile::fake()->create('tambahan.pdf', 100, 'application/pdf');
        $this->withToken($newToken)->post("/api/pengajuan/{$idPengajuan}/dokumen", [
            'nama_dokumen' => 'Dokumen Tambahan',
            'file' => $extraPdf,
        ], ['Accept' => 'application/json'])->assertStatus(422);
    }

    /**
     * E2E Alur 2: Siklus Penolakan Admin Web dengan Catatan Wajib & Pengajuan Baru oleh Warga.
     */
    public function test_e2e_penolakan_admin_web_memerlukan_catatan_dan_warga_ajukan_ulang(): void
    {
        $warga = User::create([
            'nama' => 'Budi Prasetyo',
            'email' => 'budi.e2e@warga.test',
            'password' => Hash::make($this->wargaPassword),
            'role' => 'warga',
        ]);

        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Tidak Mampu',
            'persyaratan' => 'KTP dan Surat Pengantar RT',
            'aktif' => true,
        ]);

        $wargaToken = $warga->createToken('mobile')->plainTextToken;

        // Warga membuat pengajuan pertama
        $pengajuan1Res = $this->withToken($wargaToken)->postJson('/api/pengajuan', [
            'id_jenis_surat' => $surat->id_jenis_surat,
        ]);
        $pengajuan1Res->assertStatus(201);
        $idPengajuan1 = $pengajuan1Res->json('data.id_pengajuan');

        // Admin login ke Web Admin
        $this->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => $this->adminPassword,
        ])->assertRedirect('/admin');

        // Admin mencoba menolak tanpa catatan -> gagal validasi
        $this->from("/admin/pengajuan/{$idPengajuan1}")
            ->patch("/admin/pengajuan/{$idPengajuan1}/status", [
                'status' => 'Ditolak',
                'catatan' => '',
            ])
            ->assertRedirect("/admin/pengajuan/{$idPengajuan1}")
            ->assertSessionHasErrors('catatan');

        // Admin menolak dengan catatan penolakan jelas
        $this->patch("/admin/pengajuan/{$idPengajuan1}/status", [
            'status' => 'Ditolak',
            'catatan' => 'Scan KTP buram dan surat pengantar RT belum dilampirkan.',
        ])->assertRedirect("/admin/pengajuan/{$idPengajuan1}");

        // Warga melihat status Ditolak & catatan penolakan melalui REST API
        $detailRes = $this->withToken($wargaToken)->getJson("/api/pengajuan/{$idPengajuan1}");
        $detailRes->assertStatus(200);
        $this->assertEquals('Ditolak', $detailRes->json('data.status'));
        $this->assertEquals('Scan KTP buram dan surat pengantar RT belum dilampirkan.', $detailRes->json('data.catatan'));

        // Sesuai aturan bisnis #13, warga membuat pengajuan baru (bukan edit ulang pengajuan ditolak)
        $pengajuan2Res = $this->withToken($wargaToken)->postJson('/api/pengajuan', [
            'id_jenis_surat' => $surat->id_jenis_surat,
        ]);
        $pengajuan2Res->assertStatus(201);
        $idPengajuan2 = $pengajuan2Res->json('data.id_pengajuan');

        $this->assertNotEquals($idPengajuan1, $idPengajuan2);
        $this->assertEquals(2, Pengajuan::where('id_user', $warga->id_user)->count());
    }

    /**
     * E2E Alur 3: Penonaktifan Jenis Surat oleh Admin Web memblokir pengajuan baru warga
     * di API namun tetap mempertahankan data historis di API & Web Admin.
     */
    public function test_e2e_nonaktifkan_jenis_surat_web_admin_sinkron_ke_api_dan_jaga_historis(): void
    {
        $warga = User::create([
            'nama' => 'Dewi Lestari',
            'email' => 'dewi.e2e@warga.test',
            'password' => Hash::make($this->wargaPassword),
            'role' => 'warga',
        ]);

        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Pindah Sementara',
            'persyaratan' => 'KTP & KK',
            'aktif' => true,
        ]);

        $wargaToken = $warga->createToken('mobile')->plainTextToken;

        // Warga sempat mengajukan surat sebelum dinonaktifkan
        $resAjukan = $this->withToken($wargaToken)->postJson('/api/pengajuan', [
            'id_jenis_surat' => $surat->id_jenis_surat,
        ]);
        $resAjukan->assertStatus(201);
        $idPengajuan = $resAjukan->json('data.id_pengajuan');

        // Admin Web menonaktifkan jenis surat via toggle
        $this->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => $this->adminPassword,
        ])->assertRedirect('/admin');

        $this->patch("/admin/jenis-surat/{$surat->id_jenis_surat}/toggle-aktif")
            ->assertRedirect('/admin/jenis-surat');

        // Sinkronisasi API: surat nonaktif hilang dari katalog publik & pengajuan baru ditolak 422
        $katalogRes = $this->getJson('/api/jenis-surat');
        $katalogRes->assertStatus(200);
        $katalogRes->assertJsonMissing(['id_jenis_surat' => $surat->id_jenis_surat]);

        $tolakRes = $this->withToken($wargaToken)->postJson('/api/pengajuan', [
            'id_jenis_surat' => $surat->id_jenis_surat,
        ]);
        $tolakRes->assertStatus(422);

        // Keutuhan Data Historis: pengajuan lama tetap tampil normal baik di API maupun Web Admin
        $this->withToken($wargaToken)->getJson("/api/pengajuan/{$idPengajuan}")
            ->assertStatus(200)
            ->assertJsonFragment(['nama_surat' => 'Surat Keterangan Pindah Sementara']);

        $this->get("/admin/pengajuan/{$idPengajuan}")
            ->assertStatus(200)
            ->assertSee('Dewi Lestari')
            ->assertSee('Surat Keterangan Pindah Sementara');
    }

    /**
     * E2E Alur 4: Isolasi Keamanan Lintas-Kanal (Warga lain & Tamu tidak dapat menembus API maupun Web Admin).
     */
    public function test_e2e_keamanan_isolasi_lintas_kanal_warga_dan_admin_web(): void
    {
        $warga1 = User::create([
            'nama' => 'Warga Satu',
            'email' => 'warga1.sec@warga.test',
            'password' => Hash::make($this->wargaPassword),
            'role' => 'warga',
        ]);
        $warga2 = User::create([
            'nama' => 'Warga Dua',
            'email' => 'warga2.sec@warga.test',
            'password' => Hash::make($this->wargaPassword),
            'role' => 'warga',
        ]);
        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Pengantar SKCK',
            'persyaratan' => 'KTP',
            'aktif' => true,
        ]);

        $token1 = $warga1->createToken('w1')->plainTextToken;
        $token2 = $warga2->createToken('w2')->plainTextToken;

        // Warga 1 membuat pengajuan dan upload dokumen
        $idPengajuan = $this->withToken($token1)->postJson('/api/pengajuan', [
            'id_jenis_surat' => $surat->id_jenis_surat,
        ])->json('data.id_pengajuan');

        $idDokumen = $this->withToken($token1)->post("/api/pengajuan/{$idPengajuan}/dokumen", [
            'nama_dokumen' => 'KTP Rahasia',
            'file' => UploadedFile::fake()->create('rahasia.pdf', 120, 'application/pdf'),
        ], ['Accept' => 'application/json'])->json('data.id_dokumen');

        // Reset guard cache dalam proses PHPUnit saat berganti token user yang berbeda
        $this->app['auth']->forgetGuards();

        // Warga 2 dilarang melihat detail, daftar dokumen, maupun mengunduh dokumen Warga 1 via API
        $this->withToken($token2)->getJson("/api/pengajuan/{$idPengajuan}")->assertStatus(403);
        $this->withToken($token2)->getJson("/api/pengajuan/{$idPengajuan}/dokumen")->assertStatus(403);
        $this->withToken($token2)->getJson("/api/dokumen/{$idDokumen}")->assertStatus(403);
        $this->withToken($token2)->post("/api/pengajuan/{$idPengajuan}/dokumen", [
            'nama_dokumen' => 'Sisipan Ilegal',
            'file' => UploadedFile::fake()->create('ilegal.pdf', 50, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(403);

        // Warga 2 mencoba memakai Bearer token API untuk membuka portal Web Admin -> dialihkan ke login web
        $this->app['auth']->forgetGuards();
        $this->withToken($token2)->get('/admin')->assertRedirect('/admin/login');
        $this->withToken($token2)->get("/admin/pengajuan/{$idPengajuan}")->assertRedirect('/admin/login');
        $this->withToken($token2)->get('/admin/jenis-surat')->assertRedirect('/admin/login');
        $this->withToken($token2)->get("/admin/dokumen/{$idDokumen}")->assertRedirect('/admin/login');

        // Warga 2 mencoba login ke form Web Admin -> ditolak dan tetap guest
        $this->from('/admin/login')->post('/admin/login', [
            'email' => $warga2->email,
            'password' => $this->wargaPassword,
        ])->assertRedirect('/admin/login')
          ->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }
}
