<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminWebJenisSuratTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $wargaUser;
    protected string $testPassword = 'PasswordPengujian123!';

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'nama' => 'Petugas Admin Pengujian',
            'email' => 'admin.test@kelurahan.test',
            'password' => Hash::make($this->testPassword),
            'role' => 'admin',
        ]);

        $this->wargaUser = User::create([
            'nama' => 'Warga Pengujian',
            'email' => 'warga.test@kelurahan.test',
            'password' => Hash::make($this->testPassword),
            'role' => 'warga',
        ]);
    }

    // =========================================================================
    // A. AKSES & AUTHORIZATION
    // =========================================================================

    /**
     * Admin dapat membuka halaman index jenis surat.
     */
    public function test_admin_dapat_mengakses_halaman_index_jenis_surat(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat');

        $response->assertStatus(200);
        $response->assertViewIs('admin.jenis_surat.index');
        $response->assertSee('Pengelolaan Jenis Surat');
        $response->assertSee('+ Tambah Jenis Surat');
    }

    /**
     * Admin dapat membuka halaman create jenis surat.
     */
    public function test_admin_dapat_mengakses_halaman_create_jenis_surat(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat/create');

        $response->assertStatus(200);
        $response->assertViewIs('admin.jenis_surat.create');
        $response->assertSee('Tambah Jenis Surat Baru');
        $response->assertSee('Nama Jenis Surat');
        $response->assertSee('Persyaratan Dokumen');
    }

    /**
     * Admin dapat membuka halaman edit jenis surat yang tersedia.
     */
    public function test_admin_dapat_mengakses_halaman_edit_jenis_surat(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Usaha',
            'deskripsi' => 'Keterangan izin usaha mikro.',
            'persyaratan' => 'Foto KTP dan tempat usaha',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('admin.jenis_surat.edit');
        $response->assertSee('Ubah Jenis Surat');
        $response->assertSee('Surat Keterangan Usaha');
    }

    /**
     * Warga tidak dapat mengakses halaman pengelolaan jenis surat (Ditolak 403).
     */
    public function test_warga_ditolak_mengakses_halaman_pengelolaan_jenis_surat(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Pengantar Nikah',
            'persyaratan' => 'KTP dan Kartu Keluarga',
            'aktif' => true,
        ]);

        // Coba buka index
        $this->actingAs($this->wargaUser, 'web')
            ->get('/admin/jenis-surat')
            ->assertStatus(403);

        // Coba buka create
        $this->actingAs($this->wargaUser, 'web')
            ->get('/admin/jenis-surat/create')
            ->assertStatus(403);

        // Coba buka edit
        $this->actingAs($this->wargaUser, 'web')
            ->get("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/edit")
            ->assertStatus(403);

        // Coba POST store
        $this->actingAs($this->wargaUser, 'web')
            ->post('/admin/jenis-surat', [
                'nama_surat' => 'Surat Ilegal',
                'persyaratan' => 'KTP',
            ])
            ->assertStatus(403);

        // Coba PATCH toggle
        $this->actingAs($this->wargaUser, 'web')
            ->patch("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/toggle-aktif")
            ->assertStatus(403);
    }

    /**
     * Pengguna yang belum login dialihkan ke halaman login admin.
     */
    public function test_pengguna_belum_login_dialihkan_ke_login_admin(): void
    {
        $this->get('/admin/jenis-surat')
            ->assertStatus(302)
            ->assertRedirect('/admin/login');

        $this->get('/admin/jenis-surat/create')
            ->assertStatus(302)
            ->assertRedirect('/admin/login');
    }

    // =========================================================================
    // B. INDEX & FILTER
    // =========================================================================

    /**
     * Daftar jenis surat berhasil ditampilkan pada index.
     */
    public function test_daftar_jenis_surat_berhasil_ditampilkan_pada_index(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Domisili',
            'deskripsi' => 'Bukti tempat tinggal warga.',
            'persyaratan' => '1. Fotokopi KTP\n2. Surat Pengantar RT/RW',
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Kematian',
            'deskripsi' => 'Bukti akta kematian.',
            'persyaratan' => 'Surat RS/Puskesmas',
            'aktif' => false,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat');

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Domisili');
        $response->assertSee('Bukti tempat tinggal warga.');
        $response->assertSee('Surat Keterangan Kematian');
        $response->assertSee('Aktif');
        $response->assertSee('Nonaktif');
    }

    /**
     * Filter status aktif berfungsi pada daftar jenis surat.
     */
    public function test_filter_status_aktif_menampilkan_hanya_jenis_surat_aktif(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Belum Menikah',
            'persyaratan' => 'KTP & KK',
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Pindah Nonaktif',
            'persyaratan' => 'KTP & KK',
            'aktif' => false,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat?status=aktif');

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Belum Menikah');
        $response->assertDontSee('Surat Keterangan Pindah Nonaktif');
    }

    /**
     * Filter status nonaktif berfungsi pada daftar jenis surat.
     */
    public function test_filter_status_nonaktif_menampilkan_hanya_jenis_surat_nonaktif(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Aktif ABC',
            'persyaratan' => 'KTP',
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Nonaktif XYZ',
            'persyaratan' => 'KTP',
            'aktif' => false,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat?status=nonaktif');

        $response->assertStatus(200);
        $response->assertSee('Surat Nonaktif XYZ');
        $response->assertDontSee('Surat Aktif ABC');
    }

    /**
     * Jumlah pengajuan terkait ditampilkan melalui pengajuan_count.
     */
    public function test_jumlah_pengajuan_terkait_ditampilkan_pada_tabel(): void
    {
        $surat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Catatan Baik',
            'persyaratan' => 'KTP',
            'aktif' => true,
        ]);

        // Buat 2 pengajuan yang menggunakan surat ini
        Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $surat->id_jenis_surat,
            'tanggal_pengajuan' => now()->subDay(),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $surat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Disetujui',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat');

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Catatan Baik');
        $response->assertSee('2 berkas');
    }

    /**
     * Empty state ditampilkan ketika tidak ada data jenis surat.
     */
    public function test_empty_state_ditampilkan_ketika_data_jenis_surat_kosong(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin/jenis-surat?status=nonaktif');

        $response->assertStatus(200);
        $response->assertSee('Tidak ada jenis surat yang ditemukan.');
    }

    // =========================================================================
    // C. CREATE
    // =========================================================================

    /**
     * Admin berhasil menambahkan jenis surat baru.
     */
    public function test_admin_berhasil_menambahkan_jenis_surat_baru(): void
    {
        $payload = [
            'nama_surat' => 'Surat Keterangan Kelakuan Baik',
            'deskripsi' => 'Keterangan tidak tersangkut masalah hukum di RT/RW.',
            'persyaratan' => "1. Foto KTP Asli\n2. Surat Pengantar RT",
            'aktif' => '1',
        ];

        $response = $this->actingAs($this->adminUser, 'web')
            ->post('/admin/jenis-surat', $payload);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_surat', [
            'nama_surat' => 'Surat Keterangan Kelakuan Baik',
            'deskripsi' => 'Keterangan tidak tersangkut masalah hukum di RT/RW.',
            'persyaratan' => "1. Foto KTP Asli\n2. Surat Pengantar RT",
            'aktif' => 1,
        ]);
    }

    /**
     * Validasi gagal jika nama surat kosong.
     */
    public function test_validasi_create_gagal_jika_nama_surat_kosong(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->from('/admin/jenis-surat/create')
            ->post('/admin/jenis-surat', [
                'nama_surat' => '',
                'persyaratan' => 'Fotokopi KTP',
                'aktif' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat/create');
        $response->assertSessionHasErrors('nama_surat');
    }

    /**
     * Validasi gagal jika nama surat melebihi 150 karakter.
     */
    public function test_validasi_create_gagal_jika_nama_surat_melebihi_150_karakter(): void
    {
        $namaPanjang = str_repeat('A', 151);

        $response = $this->actingAs($this->adminUser, 'web')
            ->from('/admin/jenis-surat/create')
            ->post('/admin/jenis-surat', [
                'nama_surat' => $namaPanjang,
                'persyaratan' => 'Fotokopi KTP',
                'aktif' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat/create');
        $response->assertSessionHasErrors('nama_surat');
    }

    /**
     * Validasi gagal jika persyaratan kosong.
     */
    public function test_validasi_create_gagal_jika_persyaratan_kosong(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->from('/admin/jenis-surat/create')
            ->post('/admin/jenis-surat', [
                'nama_surat' => 'Surat Tanpa Syarat',
                'persyaratan' => '',
                'aktif' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat/create');
        $response->assertSessionHasErrors('persyaratan');
    }

    /**
     * Deskripsi boleh kosong saat menambahkan jenis surat.
     */
    public function test_create_berhasil_dengan_deskripsi_kosong(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->post('/admin/jenis-surat', [
                'nama_surat' => 'Surat Tanpa Deskripsi',
                'deskripsi' => null,
                'persyaratan' => 'Fotokopi KTP',
                'aktif' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_surat', [
            'nama_surat' => 'Surat Tanpa Deskripsi',
            'deskripsi' => null,
            'aktif' => 1,
        ]);
    }

    /**
     * Status aktif tersimpan sesuai input (pilihan tidak aktif).
     */
    public function test_create_menyimpan_status_aktif_sesuai_pilihan(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->post('/admin/jenis-surat', [
                'nama_surat' => 'Surat Ditutup Langsung',
                'persyaratan' => 'KTP',
                'aktif' => '0',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');

        $this->assertDatabaseHas('jenis_surat', [
            'nama_surat' => 'Surat Ditutup Langsung',
            'aktif' => 0,
        ]);
    }

    // =========================================================================
    // D. UPDATE
    // =========================================================================

    /**
     * Admin berhasil mengubah jenis surat.
     */
    public function test_admin_berhasil_mengubah_jenis_surat(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Domisili Lama',
            'deskripsi' => 'Deskripsi lama',
            'persyaratan' => 'Syarat lama',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->put("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}", [
                'nama_surat' => 'Surat Domisili Diperbarui',
                'deskripsi' => 'Deskripsi baru',
                'persyaratan' => 'Syarat baru yang disesuaikan',
                'aktif' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'nama_surat' => 'Surat Domisili Diperbarui',
            'deskripsi' => 'Deskripsi baru',
            'persyaratan' => 'Syarat baru yang disesuaikan',
            'aktif' => 1,
        ]);
    }

    /**
     * Data lama tampil pada form edit jenis surat.
     */
    public function test_data_lama_tampil_pada_form_edit(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Penghasilan',
            'deskripsi' => 'Bukti slip gaji bulanan warga.',
            'persyaratan' => 'Slip gaji dan KTP',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/edit");

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Penghasilan');
        $response->assertSee('Bukti slip gaji bulanan warga.');
        $response->assertSee('Slip gaji dan KTP');
    }

    /**
     * Validasi update berfungsi dengan benar jika field wajib dikosongkan.
     */
    public function test_validasi_update_berfungsi_dengan_benar(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Izin Keramaian',
            'persyaratan' => 'Proposal dan KTP',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->from("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/edit")
            ->put("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}", [
                'nama_surat' => '',
                'persyaratan' => '',
                'aktif' => '1',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/edit");
        $response->assertSessionHasErrors(['nama_surat', 'persyaratan']);
    }

    /**
     * Status aktif dapat diubah melalui form edit jenis surat.
     */
    public function test_status_aktif_dapat_diubah_melalui_form_edit(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Usaha Sementara',
            'persyaratan' => 'KTP',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->put("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}", [
                'nama_surat' => 'Surat Usaha Sementara',
                'persyaratan' => 'KTP',
                'aktif' => '0',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'aktif' => 0,
        ]);
    }

    // =========================================================================
    // E. TOGGLE STATUS
    // =========================================================================

    /**
     * Jenis surat aktif dapat dinonaktifkan via toggle status.
     */
    public function test_toggle_status_menonaktifkan_jenis_surat_aktif(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Pindah Domisili',
            'persyaratan' => 'KTP dan Kartu Keluarga',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->patch("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/toggle-aktif");

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'aktif' => 0,
        ]);
    }

    /**
     * Jenis surat nonaktif dapat diaktifkan kembali via toggle status.
     */
    public function test_toggle_status_mengaktifkan_kembali_jenis_surat_nonaktif(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Tidak Mampu',
            'persyaratan' => 'KTP dan SKTM RT',
            'aktif' => false,
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->patch("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/toggle-aktif");

        $response->assertStatus(302);
        $response->assertRedirect('/admin/jenis-surat');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'aktif' => 1,
        ]);
    }

    // =========================================================================
    // F. PERLINDUNGAN DATA & INTEGRITAS
    // =========================================================================

    /**
     * Tidak ada fitur penghapusan permanen jenis surat (Method DELETE ditolak).
     */
    public function test_tidak_ada_route_delete_permanen_jenis_surat(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Terproteksi',
            'persyaratan' => 'KTP',
            'aktif' => true,
        ]);

        // Coba request DELETE ke URL jenis-surat
        $response = $this->actingAs($this->adminUser, 'web')
            ->delete("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}");

        // Harus 405 Method Not Allowed karena DELETE sengaja tidak didaftarkan
        $response->assertStatus(405);

        // Pastikan record tetap ada di database
        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
        ]);
    }

    /**
     * Data pengajuan historis tetap aman ketika jenis surat dinonaktifkan.
     */
    public function test_data_pengajuan_historis_tetap_aman_saat_jenis_surat_dinonaktifkan(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Izin Khusus',
            'persyaratan' => 'KTP',
            'aktif' => true,
        ]);

        $pengajuan = Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Disetujui',
            'catatan' => 'Surat telah diterbitkan.',
        ]);

        // Admin menonaktifkan jenis surat
        $this->actingAs($this->adminUser, 'web')
            ->patch("/admin/jenis-surat/{$jenisSurat->id_jenis_surat}/toggle-aktif");

        // Verifikasi jenis surat nonaktif di database
        $this->assertDatabaseHas('jenis_surat', [
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'aktif' => 0,
        ]);

        // Verifikasi data pengajuan tetap utuh dengan relasi yang valid
        $this->assertDatabaseHas('pengajuan', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'status' => 'Disetujui',
        ]);

        $pengajuanSegar = Pengajuan::with('jenisSurat')->find($pengajuan->id_pengajuan);
        $this->assertNotNull($pengajuanSegar);
        $this->assertEquals('Surat Izin Khusus', $pengajuanSegar->jenisSurat->nama_surat);
    }
}
