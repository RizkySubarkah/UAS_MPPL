<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Skenario 1: Warga mendaftar dengan data valid
     * Hasil yang diharapkan: Akun dibuat, role 'warga', status 201
     */
    public function test_warga_dapat_mendaftar_dengan_data_valid(): void
    {
        $payload = [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'user' => ['id_user', 'nama', 'email', 'role'],
                ],
            ])
            ->assertJson([
                'message' => 'Registrasi warga berhasil.',
                'data' => [
                    'user' => [
                        'nama' => 'Budi Santoso',
                        'email' => 'budi@example.com',
                        'role' => 'warga',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'warga',
        ]);
    }

    /**
     * Skenario 2: Daftar dengan email duplikat
     * Hasil yang diharapkan: Ditolak dengan status 422 dan pesan error
     */
    public function test_daftar_dengan_email_duplikat_ditolak(): void
    {
        User::create([
            'nama' => 'User Lama',
            'email' => 'duplikat@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $payload = [
            'nama' => 'User Baru',
            'email' => 'duplikat@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['email'],
            ]);
    }

    /**
     * Tes Tambahan: Input role=admin saat registrasi tetap menghasilkan role warga
     */
    public function test_input_role_admin_saat_register_tetap_menghasilkan_role_warga(): void
    {
        $payload = [
            'nama' => 'Hacker Coba Admin',
            'email' => 'hacker@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // Percobaan manipulasi role
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.user.role', 'warga');

        $this->assertDatabaseHas('users', [
            'email' => 'hacker@example.com',
            'role' => 'warga',
        ]);
    }

    /**
     * Skenario 3a: Login dengan kredensial benar
     * Hasil yang diharapkan: Berhasil (200), mengembalikan token dan data user (termasuk role)
     */
    public function test_login_dengan_kredensial_benar_berhasil(): void
    {
        $user = User::create([
            'nama' => 'Warga Asli',
            'email' => 'warga.asli@example.com',
            'password' => Hash::make('secret12345'),
            'role' => 'warga',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'warga.asli@example.com',
            'password' => 'secret12345',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'token',
                    'user' => ['id_user', 'nama', 'email', 'role'],
                ],
            ])
            ->assertJsonPath('data.user.email', 'warga.asli@example.com')
            ->assertJsonPath('data.user.role', 'warga');
    }

    /**
     * Skenario 3b: Login dengan password salah
     * Hasil yang diharapkan: Ditolak dengan status 401 dan pesan Bahasa Indonesia
     */
    public function test_login_dengan_password_salah_ditolak_401(): void
    {
        User::create([
            'nama' => 'Warga Asli',
            'email' => 'warga.salah@example.com',
            'password' => Hash::make('secret12345'),
            'role' => 'warga',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'warga.salah@example.com',
            'password' => 'passwordSalah',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Email atau password salah.',
            ]);
    }

    /**
     * Uji Logout: Menghapus token yang sedang digunakan
     */
    public function test_logout_berhasil_menghapus_token(): void
    {
        $user = User::create([
            'nama' => 'Warga Logout',
            'email' => 'logout@example.com',
            'password' => Hash::make('secret12345'),
            'role' => 'warga',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Berhasil logout.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /**
     * Skenario 19: Warga mengakses endpoint admin (/api/admin/ping)
     * Hasil yang diharapkan: Ditolak dengan status 403 Forbidden
     */
    public function test_warga_mengakses_endpoint_admin_ditolak_403(): void
    {
        $warga = User::create([
            'nama' => 'Warga Biasa',
            'email' => 'warga.biasa@example.com',
            'password' => Hash::make('secret12345'),
            'role' => 'warga',
        ]);

        $token = $warga->createToken('warga_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/admin/ping');

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengakses resource ini.',
            ]);
    }

    /**
     * Uji Admin mengakses endpoint /api/admin/ping
     * Hasil yang diharapkan: 200 OK
     */
    public function test_admin_dapat_mengakses_endpoint_admin(): void
    {
        $admin = User::create([
            'nama' => 'Admin Utama',
            'email' => 'admin.utama@example.com',
            'password' => Hash::make('secret12345'),
            'role' => 'admin',
        ]);

        $token = $admin->createToken('admin_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/admin/ping');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Admin ping berhasil.',
                'data' => [
                    'admin' => 'Admin Utama',
                ],
            ]);
    }

    /**
     * Skenario 21: Mengakses API tanpa token
     * Hasil yang diharapkan: Ditolak dengan status 401 Unauthenticated
     * Juga menguji bahwa tanpa header 'Accept: application/json', respons tetap berupa JSON.
     */
    public function test_mengakses_api_tanpa_token_ditolak_401_dan_berformat_json(): void
    {
        // Panggilan tanpa header Accept: application/json
        $response = $this->get('/api/admin/ping');

        $response->assertStatus(401)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson([
                'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
            ]);
    }
}
