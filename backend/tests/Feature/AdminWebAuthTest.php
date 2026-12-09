<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminWebAuthTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $wargaUser;
    protected string $testPassword = 'PasswordPengujian123!';

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('admin_test_key');

        $this->adminUser = User::create([
            'nama' => 'Admin Pengujian Web',
            'email' => 'admin.web@kelurahan.test',
            'password' => Hash::make($this->testPassword),
            'role' => 'admin',
        ]);

        $this->wargaUser = User::create([
            'nama' => 'Warga Pengujian Web',
            'email' => 'warga.web@kelurahan.test',
            'password' => Hash::make($this->testPassword),
            'role' => 'warga',
        ]);
    }

    /**
     * Skenario 23: Login Web Admin Berhasil.
     * Admin login via POST /admin/login dengan kredensial valid, sesi dibuat, dialihkan ke /admin.
     */
    public function test_skenario_23_login_web_admin_berhasil(): void
    {
        $response = $this->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => $this->testPassword,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->adminUser, 'web');
    }

    /**
     * Skenario 24: Login Web Admin Gagal (Password salah & Throttle 5x).
     */
    public function test_skenario_24_login_web_admin_gagal_kredensial_salah(): void
    {
        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => 'PasswordSalahTotal999!',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }

    /**
     * Skenario 24: Throttle 5 percobaan per menit.
     */
    public function test_skenario_24_throttle_login_lima_kali_percobaan(): void
    {
        // 5 percobaan gagal
        for ($i = 0; $i < 5; $i++) {
            $response = $this->from('/admin/login')->post('/admin/login', [
                'email' => $this->adminUser->email,
                'password' => 'SalahKe' . $i,
            ]);
            $response->assertStatus(302);
            $response->assertSessionHasErrors('email');
        }

        // Percobaan ke-6 harus diblokir oleh rate limiter
        $responseBlocked = $this->from('/admin/login')->post('/admin/login', [
            'email' => $this->adminUser->email,
            'password' => 'SalahKe6',
        ]);

        $responseBlocked->assertStatus(302);
        $responseBlocked->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $errors[0]);
    }

    /**
     * Skenario 25: Warga login Web Admin ditolak dengan pesan jelas dan tanpa sesi.
     */
    public function test_skenario_25_warga_login_web_admin_ditolak(): void
    {
        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => $this->wargaUser->email,
            'password' => $this->testPassword,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Akses ditolak', $errors[0]);

        // Verifikasi tidak ada sesi yang tersimpan untuk Warga
        $this->assertGuest('web');
    }

    /**
     * Skenario 26: Logout Web Admin.
     * Admin melakukan POST /admin/logout, session diinvalidasi, dialihkan ke /admin/login.
     */
    public function test_skenario_26_logout_web_admin(): void
    {
        $response = $this->actingAs($this->adminUser, 'web')
            ->post('/admin/logout');

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.login'));
        $this->assertGuest('web');
    }

    /**
     * Skenario 32: Proteksi route Web Admin.
     * Tamu / pengunjung yang belum login dialihkan ke /admin/login saat membuka /admin.
     */
    public function test_skenario_32_tamu_mengakses_admin_dialihkan_ke_login(): void
    {
        $response = $this->get('/admin');

        $response->assertStatus(302);
        $response->assertRedirect('/admin/login');
    }

    /**
     * Halaman root (GET /) menampilkan beranda katalog publik (200) dengan tautan menuju login petugas.
     */
    public function test_halaman_root_menampilkan_beranda_katalog_publik(): void
    {
        JenisSurat::create([
            'nama_surat' => 'Surat Keterangan Usaha Aktif',
            'persyaratan' => 'KTP dan SKU',
            'aktif' => true,
        ]);

        JenisSurat::create([
            'nama_surat' => 'Surat Arsip Nonaktif',
            'persyaratan' => 'KTP',
            'aktif' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Surat Keterangan Usaha Aktif');
        $response->assertDontSee('Surat Arsip Nonaktif');
        $response->assertSee('/admin/login');
    }

    /**
     * Dashboard Admin menampilkan data ringkasan dengan benar.
     */
    public function test_dashboard_admin_menampilkan_ringkasan_pengajuan(): void
    {
        $jenisSurat = JenisSurat::create([
            'nama_surat' => 'Surat Pengantar RT',
            'persyaratan' => 'KTP dan KK',
            'aktif' => true,
        ]);

        Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Menunggu',
        ]);

        Pengajuan::create([
            'id_user' => $this->wargaUser->id_user,
            'id_jenis_surat' => $jenisSurat->id_jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'Diproses',
        ]);

        $response = $this->actingAs($this->adminUser, 'web')
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('ringkasan', function ($ringkasan) {
            return $ringkasan['Menunggu'] === 1
                && $ringkasan['Diproses'] === 1
                && $ringkasan['Disetujui'] === 0
                && $ringkasan['Ditolak'] === 0
                && $ringkasan['total'] === 2;
        });
        $response->assertSee('Selamat datang, Admin Pengujian Web');
        $response->assertSee('Alur pengajuan');
        $response->assertDontSee('Data contoh');
    }

    /**
     * Halaman login menampilkan teks sesuai panduan desain dan dashboard aman saat total 0.
     */
    public function test_tampilan_login_dan_dashboard_kosong_aman(): void
    {
        $loginRes = $this->get('/admin/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('Masuk');
        $loginRes->assertSee('Khusus petugas kelurahan.');
        $loginRes->assertSee('Warga? Gunakan aplikasi Kelurahan Digital di HP.');
        $loginRes->assertDontSee('panel admin', false);
        $loginRes->assertDontSee('Panel Admin', false);

        $dashRes = $this->actingAs($this->adminUser, 'web')->get('/admin');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Total 0 pengajuan');
        $dashRes->assertSee('Belum ada pengajuan surat dari warga.');
    }
}
