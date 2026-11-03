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

class DokumenTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $warga1;
    private User $warga2;
    private string $adminToken;
    private string $warga1Token;
    private string $warga2Token;
    private JenisSurat $jenisSurat;
    private Pengajuan $pengajuanWarga1;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->admin = User::create([
            'nama' => 'Admin Dokumen',
            'email' => 'admin.dok@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->warga1 = User::create([
            'nama' => 'Warga Dokumen 1',
            'email' => 'warga1.dok@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $this->warga2 = User::create([
            'nama' => 'Warga Dokumen 2',
            'email' => 'warga2.dok@kelurahan.test',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $this->adminToken = $this->admin->createToken('admin_token')->plainTextToken;
        $this->warga1Token = $this->warga1->createToken('warga1_token')->plainTextToken;
        $this->warga2Token = $this->warga2->createToken('warga2_token')->plainTextToken;

        $this->jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Pengantar Nikah',
            'deskripsi' => 'Syarat nikah',
            'persyaratan' => 'KTP dan Akta',
            'aktif' => true,
        ]);

        $this->pengajuanWarga1 = Pengajuan::create([
            'id_user' => $this->warga1->id_user,
            'id_jenis_surat' => $this->jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
            'catatan' => null,
        ]);
    }

    /**
     * Skenario 6: Warga upload dokumen valid
     * Hasil yang diharapkan: Tersimpan di storage privat dan tercatat di database dokumen
     */
    public function test_warga_dapat_mengunggah_dokumen_valid(): void
    {
        $file = UploadedFile::fake()->create('ktp_asli.pdf', 500, 'application/pdf');

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'Foto KTP Pemohon',
                'file' => $file,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id_dokumen',
                    'id_pengajuan',
                    'nama_dokumen',
                    'url_unduh',
                    'created_at',
                ],
            ])
            ->assertJson([
                'message' => 'Dokumen berhasil diunggah.',
                'data' => [
                    'nama_dokumen' => 'Foto KTP Pemohon',
                ],
            ]);

        // Verifikasi tidak membocorkan path internal di respons
        $this->assertArrayNotHasKey('file', $response->json('data'));

        // Verifikasi tersimpan di database
        $this->assertDatabaseHas('dokumen', [
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'Foto KTP Pemohon',
        ]);

        // Verifikasi file fisik tersimpan di disk local (storage privat)
        $dokumen = Dokumen::first();
        Storage::disk('local')->assertExists($dokumen->file);

        // Verifikasi nama file fisik acak (bukan 'ktp_asli.pdf')
        $this->assertStringNotContainsString('ktp_asli.pdf', $dokumen->file);
    }

    /**
     * Skenario 7a: Upload file bertipe tidak valid (.txt, .exe) ditolak 422
     */
    public function test_upload_file_tipe_tidak_valid_ditolak_422(): void
    {
        $fileTxt = UploadedFile::fake()->create('catatan.txt', 10, 'text/plain');
        $fileExe = UploadedFile::fake()->create('script.exe', 100, 'application/x-msdownload');

        $responseTxt = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'Catatan Text',
                'file' => $fileTxt,
            ]);

        $responseTxt->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['file'],
            ]);

        $responseExe = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'Script Exe',
                'file' => $fileExe,
            ]);

        $responseExe->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['file'],
            ]);
    }

    /**
     * Skenario 7b: Upload file lebih dari 2 MB ditolak 422
     */
    public function test_upload_file_lebih_dari_2mb_ditolak_422(): void
    {
        // 2049 KB (> 2048 KB / 2 MB)
        $fileBesar = UploadedFile::fake()->create('besar.pdf', 2049, 'application/pdf');

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'File Terlalu Besar',
                'file' => $fileBesar,
            ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['file'],
            ]);
    }

    /**
     * Upload dengan nama_dokumen kosong ditolak 422
     */
    public function test_upload_dengan_nama_dokumen_kosong_ditolak_422(): void
    {
        $file = UploadedFile::fake()->create('ktp.png', 100, 'image/png');

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'file' => $file,
            ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['nama_dokumen'],
            ]);
    }

    /**
     * Upload ke pengajuan milik Warga lain ditolak 403
     */
    public function test_warga_upload_ke_pengajuan_warga_lain_ditolak_403(): void
    {
        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');

        // Warga 2 mencoba upload ke pengajuan Warga 1
        $response = $this->withHeader('Authorization', "Bearer {$this->warga2Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'KTP Palsu',
                'file' => $file,
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengunggah dokumen ke pengajuan ini.',
            ]);
    }

    /**
     * Admin mencoba upload dokumen ditolak 403
     */
    public function test_admin_mencoba_upload_dokumen_ditolak_403(): void
    {
        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');

        $response = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'Dokumen Admin',
                'file' => $file,
            ]);

        $response->assertStatus(403);
    }

    /**
     * Upload saat status pengajuan sudah final (Disetujui/Ditolak) ditolak 422
     */
    public function test_upload_saat_status_final_ditolak_422(): void
    {
        $this->pengajuanWarga1->update(['status' => 'Disetujui']);

        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'KTP Tambahan',
                'file' => $file,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => "Dokumen hanya dapat diunggah saat status pengajuan 'Menunggu' atau 'Diproses'.",
            ]);
    }

    /**
     * Upload dokumen ke-6 (melebihi batas 5 dokumen) ditolak 422
     */
    public function test_upload_dokumen_ke_enam_ditolak_422(): void
    {
        // Siapkan 5 dokumen awal
        for ($i = 1; $i <= 5; $i++) {
            Dokumen::create([
                'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
                'nama_dokumen' => "Dokumen {$i}",
                'file' => "dokumen/{$this->pengajuanWarga1->id_pengajuan}/file{$i}.pdf",
            ]);
        }

        $fileKe6 = UploadedFile::fake()->create('ke6.pdf', 100, 'application/pdf');

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->postJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen", [
                'nama_dokumen' => 'Dokumen Ke-6',
                'file' => $fileKe6,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Maksimal 5 dokumen per pengajuan. Kuota dokumen telah terpenuhi.',
            ]);
    }

    /**
     * Skenario 22a: Mengunduh/membuka file dokumen tanpa token ditolak 401
     */
    public function test_mengunduh_dokumen_tanpa_token_ditolak_401(): void
    {
        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');
        $path = $file->store("dokumen/{$this->pengajuanWarga1->id_pengajuan}", 'local');

        $dokumen = Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP',
            'file' => $path,
        ]);

        $response = $this->getJson("/api/dokumen/{$dokumen->id_dokumen}");

        $response->assertStatus(401);
    }

    /**
     * Skenario 22b: Warga lain mengunduh dokumen ditolak 403
     */
    public function test_warga_lain_mengunduh_dokumen_ditolak_403(): void
    {
        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');
        $path = $file->store("dokumen/{$this->pengajuanWarga1->id_pengajuan}", 'local');

        $dokumen = Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP',
            'file' => $path,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga2Token}")
            ->getJson("/api/dokumen/{$dokumen->id_dokumen}");

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengunduh dokumen ini.',
            ]);
    }

    /**
     * Pemilik dan Admin dapat mengunduh dokumen
     */
    public function test_pemilik_dan_admin_dapat_mengunduh_dokumen(): void
    {
        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');
        $path = $file->store("dokumen/{$this->pengajuanWarga1->id_pengajuan}", 'local');

        $dokumen = Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP Pemohon',
            'file' => $path,
        ]);

        // Pemilik mengunduh
        $responsePemilik = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->get("/api/dokumen/{$dokumen->id_dokumen}");

        $responsePemilik->assertStatus(200);

        // Admin mengunduh
        $responseAdmin = $this->withHeader('Authorization', "Bearer {$this->adminToken}")
            ->get("/api/dokumen/{$dokumen->id_dokumen}");

        $responseAdmin->assertStatus(200);
    }

    /**
     * Mengunduh dokumen dengan file fisik hilang mengembalikan 404 JSON
     */
    public function test_mengunduh_dokumen_dengan_file_fisik_hilang_mengembalikan_404(): void
    {
        $dokumen = Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP Hilang Fisik',
            'file' => 'dokumen/999/non_existent.pdf',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson("/api/dokumen/{$dokumen->id_dokumen}");

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'File fisik dokumen tidak ditemukan di penyimpanan server.',
            ]);
    }

    /**
     * GET /api/pengajuan/{id} menampilkan dokumen tanpa membocorkan path internal
     */
    public function test_detail_pengajuan_menampilkan_dokumen_tanpa_bocor_path(): void
    {
        $file = UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf');
        $path = $file->store("dokumen/{$this->pengajuanWarga1->id_pengajuan}", 'local');

        Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP Saya',
            'file' => $path,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data.dokumen')
            ->assertJsonPath('data.dokumen.0.nama_dokumen', 'KTP Saya');

        // Pastikan atribut 'file' tidak ada di dalam dokumen objek
        $dokumenArray = $response->json('data.dokumen.0');
        $this->assertArrayNotHasKey('file', $dokumenArray);
        $this->assertArrayHasKey('url_unduh', $dokumenArray);
    }

    /**
     * GET /api/pengajuan/{id}/dokumen mengembalikan daftar dokumen untuk pemilik
     */
    public function test_daftar_dokumen_pengajuan_dapat_diambil_oleh_pemilik(): void
    {
        Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP',
            'file' => 'dokumen/test.pdf',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga1Token}")
            ->getJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_dokumen', 'KTP');
    }

    /**
     * Warga 2 ditolak 403 saat melihat daftar dokumen milik pengajuan Warga 1
     */
    public function test_warga_lain_ditolak_403_melihat_daftar_dokumen_pengajuan(): void
    {
        Dokumen::create([
            'id_pengajuan' => $this->pengajuanWarga1->id_pengajuan,
            'nama_dokumen' => 'KTP',
            'file' => 'dokumen/test.pdf',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->warga2Token}")
            ->getJson("/api/pengajuan/{$this->pengajuanWarga1->id_pengajuan}/dokumen");

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat dokumen pengajuan ini.',
            ]);
    }
}
