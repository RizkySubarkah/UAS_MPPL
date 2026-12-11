import 'dart:convert';
import 'package:flutter_test/flutter_test.dart';
import 'package:http/http.dart' as http;
import 'package:http/testing.dart';
import 'package:kelurahan_digital/providers/auth_provider.dart';
import 'package:kelurahan_digital/providers/jenis_surat_provider.dart';
import 'package:kelurahan_digital/providers/pengajuan_provider.dart';
import 'package:kelurahan_digital/services/api_service.dart';
import 'package:shared_preferences/shared_preferences.dart';

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();

  group('CP-12 Flutter E2E Provider & Keamanan Sesi', () {
    test('Login Warga menyimpan token di SharedPreferences dan checkAuth memulihkan sesi (Skenario 16)', () async {
      SharedPreferences.setMockInitialValues({});

      final mockClient = MockClient((request) async {
        if (request.url.path.endsWith('/login')) {
          return http.Response(
            jsonEncode({
              'message': 'Login berhasil.',
              'data': {
                'token': '1|warga_token_e2e',
                'user': {
                  'id_user': 10,
                  'nama': 'Warga E2E',
                  'email': 'warga@kelurahan.test',
                  'role': 'warga',
                },
              },
            }),
            200,
          );
        }
        return http.Response(jsonEncode({'message': 'Not Found'}), 404);
      });

      await http.runWithClient(() async {
        final apiService = ApiService();
        final authProvider = AuthProvider(apiService: apiService);

        final success = await authProvider.login('warga@kelurahan.test', 'password123');
        expect(success, isTrue);
        expect(authProvider.isAuthenticated, isTrue);
        expect(authProvider.user?.role, 'warga');

        final prefs = await SharedPreferences.getInstance();
        expect(prefs.getString('auth_token'), '1|warga_token_e2e');

        // Simulasi aplikasi dimuat ulang (instance provider baru membaca SharedPreferences)
        final reloadedApiService = ApiService();
        final reloadedAuth = AuthProvider(apiService: reloadedApiService);
        final restored = await reloadedAuth.checkAuth();

        expect(restored, isTrue);
        expect(reloadedAuth.isAuthenticated, isTrue);
        expect(reloadedAuth.user?.email, 'warga@kelurahan.test');
      }, () => mockClient);
    });

    test('Login Admin di Flutter ditolak, token dicabut, dan tidak tersimpan di SharedPreferences', () async {
      SharedPreferences.setMockInitialValues({});
      bool logoutCalled = false;

      final mockClient = MockClient((request) async {
        if (request.url.path.endsWith('/login')) {
          return http.Response(
            jsonEncode({
              'message': 'Login berhasil.',
              'data': {
                'token': '2|admin_token_sementara',
                'user': {
                  'id_user': 1,
                  'nama': 'Admin Kelurahan',
                  'email': 'admin@kelurahan.test',
                  'role': 'admin',
                },
              },
            }),
            200,
          );
        }
        if (request.url.path.endsWith('/logout')) {
          logoutCalled = true;
          expect(request.headers['Authorization'], 'Bearer 2|admin_token_sementara');
          return http.Response(jsonEncode({'message': 'Berhasil logout.', 'data': null}), 200);
        }
        return http.Response(jsonEncode({'message': 'Not Found'}), 404);
      });

      await http.runWithClient(() async {
        final apiService = ApiService();
        final authProvider = AuthProvider(apiService: apiService);

        final success = await authProvider.login('admin@kelurahan.test', 'password123');
        expect(success, isFalse);
        expect(logoutCalled, isTrue);
        expect(authProvider.isAuthenticated, isFalse);
        expect(
          authProvider.errorMessage,
          'Akun Admin/Petugas hanya dapat diakses melalui portal Web PC/Laptop.',
        );

        final prefs = await SharedPreferences.getInstance();
        expect(prefs.getString('auth_token'), isNull);
        expect(prefs.getString('auth_user'), isNull);
      }, () => mockClient);
    });

    test('Sinkronisasi Katalog -> Pengajuan -> Status Terbaru & Penanganan 401 Token Kedaluwarsa', () async {
      SharedPreferences.setMockInitialValues({});
      String currentStatus = 'Menunggu';
      String? currentCatatan;

      final mockClient = MockClient((request) async {
        if (request.url.path.endsWith('/jenis-surat')) {
          return http.Response(
            jsonEncode({
              'message': 'Daftar jenis surat aktif berhasil diambil.',
              'data': [
                {
                  'id_jenis_surat': 1,
                  'nama_surat': 'Surat Keterangan Domisili',
                  'deskripsi': 'Domisili warga',
                  'persyaratan': '1. KTP\n2. KK',
                  'aktif': true,
                },
              ],
            }),
            200,
          );
        }
        if (request.url.path.endsWith('/pengajuan') && request.method == 'POST') {
          expect(request.headers['Authorization'], 'Bearer token_warga_aktif');
          return http.Response(
            jsonEncode({
              'message': 'Pengajuan berhasil dibuat.',
              'data': {
                'id_pengajuan': 55,
                'id_user': 10,
                'id_jenis_surat': 1,
                'tanggal_pengajuan': '2026-12-04T14:00:00.000000Z',
                'status': 'Menunggu',
                'catatan': null,
                'jenis_surat': {
                  'id_jenis_surat': 1,
                  'nama_surat': 'Surat Keterangan Domisili',
                  'persyaratan': '1. KTP\n2. KK',
                  'aktif': true,
                },
                'dokumen': [],
              },
            }),
            201,
          );
        }
        if (request.url.path.endsWith('/pengajuan/55') && request.method == 'GET') {
          if (request.headers['Authorization'] == 'Bearer token_kadaluarsa') {
            return http.Response(jsonEncode({'message': 'Unauthenticated.'}), 401);
          }
          return http.Response(
            jsonEncode({
              'message': 'Detail pengajuan berhasil diambil.',
              'data': {
                'id_pengajuan': 55,
                'id_user': 10,
                'id_jenis_surat': 1,
                'tanggal_pengajuan': '2026-12-04T14:00:00.000000Z',
                'status': currentStatus,
                'catatan': currentCatatan,
                'jenis_surat': {
                  'id_jenis_surat': 1,
                  'nama_surat': 'Surat Keterangan Domisili',
                  'persyaratan': '1. KTP\n2. KK',
                  'aktif': true,
                },
                'dokumen': [],
              },
            }),
            200,
          );
        }
        return http.Response(jsonEncode({'message': 'Not Found'}), 404);
      });

      await http.runWithClient(() async {
        final apiService = ApiService();
        final authProvider = AuthProvider(apiService: apiService);
        final jenisSuratProvider = JenisSuratProvider(apiService: apiService);
        final pengajuanProvider = PengajuanProvider(apiService: apiService);

        apiService.setToken('token_warga_aktif');

        // 1. Fetch katalog surat aktif
        await jenisSuratProvider.fetchJenisSurat();
        expect(jenisSuratProvider.daftarJenisSurat.length, 1);

        // 2. Submit pengajuan
        final created = await pengajuanProvider.submitPengajuan(1);
        expect(created, isNotNull);
        expect(created!.status, 'Menunggu');

        // 3. Simulasi Admin Web menyetujui pengajuan di backend
        currentStatus = 'Disetujui';
        currentCatatan = 'Berkas disetujui Admin Web.';

        // 4. Warga refresh detail pengajuan dan melihat status terbaru
        final updated = await pengajuanProvider.fetchDetailPengajuan(55);
        expect(updated?.status, 'Disetujui');
        expect(updated?.catatan, 'Berkas disetujui Admin Web.');

        // 5. Simulasi token kedaluwarsa (401) -> memicu onUnauthorized di AuthProvider
        apiService.setToken('token_kadaluarsa');
        await pengajuanProvider.fetchDetailPengajuan(55);
        expect(authProvider.isAuthenticated, isFalse);
      }, () => mockClient);
    });
  });
}
