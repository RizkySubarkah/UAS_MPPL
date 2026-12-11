import 'package:flutter_test/flutter_test.dart';
import 'package:kelurahan_digital/models/dokumen_model.dart';
import 'package:kelurahan_digital/models/jenis_surat_model.dart';
import 'package:kelurahan_digital/models/pengajuan_model.dart';
import 'package:kelurahan_digital/providers/jenis_surat_provider.dart';
import 'package:kelurahan_digital/providers/pengajuan_provider.dart';
import 'package:kelurahan_digital/services/api_service.dart';

void main() {
  group('JenisSuratModel Unit Tests', () {
    test('Berhasil deserialisasi dari format JSON API backend', () {
      final json = {
        'id_jenis_surat': 1,
        'nama_surat': 'Surat Keterangan Domisili',
        'deskripsi': 'Surat keterangan domisili tempat tinggal',
        'persyaratan': '1. KTP\n2. KK',
        'aktif': true,
        'created_at': '2026-11-03T10:00:00.000000Z',
        'updated_at': '2026-11-03T10:00:00.000000Z',
      };

      final model = JenisSuratModel.fromJson(json);

      expect(model.idJenisSurat, 1);
      expect(model.namaSurat, 'Surat Keterangan Domisili');
      expect(model.deskripsi, 'Surat keterangan domisili tempat tinggal');
      expect(model.persyaratan, '1. KTP\n2. KK');
      expect(model.aktif, isTrue);
      expect(model.createdAt, isNotNull);
      expect(model.updatedAt, isNotNull);

      final outputJson = model.toJson();
      expect(outputJson['id_jenis_surat'], 1);
      expect(outputJson['nama_surat'], 'Surat Keterangan Domisili');
      expect(outputJson['aktif'], isTrue);
    });

    test('Menangani nilai deskripsi nullable dan aktif boolean dengan benar', () {
      final json = {
        'id_jenis_surat': '2',
        'nama_surat': 'Surat Keterangan Usaha',
        'deskripsi': null,
        'persyaratan': 'Foto Tempat Usaha',
        'aktif': 0,
      };

      final model = JenisSuratModel.fromJson(json);

      expect(model.idJenisSurat, 2);
      expect(model.namaSurat, 'Surat Keterangan Usaha');
      expect(model.deskripsi, isNull);
      expect(model.aktif, isFalse);
    });
  });

  group('DokumenModel Unit Tests', () {
    test('Berhasil deserialisasi dari format JSON API backend', () {
      final json = {
        'id_dokumen': 10,
        'id_pengajuan': 5,
        'nama_dokumen': 'KTP Pemohon',
        'url_unduh': 'http://127.0.0.1:8000/api/dokumen/10',
        'created_at': '2026-11-03T10:05:00.000000Z',
      };

      final model = DokumenModel.fromJson(json);

      expect(model.idDokumen, 10);
      expect(model.idPengajuan, 5);
      expect(model.namaDokumen, 'KTP Pemohon');
      expect(model.urlUnduh, 'http://127.0.0.1:8000/api/dokumen/10');
      expect(model.createdAt, isNotNull);

      final outputJson = model.toJson();
      expect(outputJson['id_dokumen'], 10);
      expect(outputJson['nama_dokumen'], 'KTP Pemohon');
    });
  });

  group('PengajuanModel Unit Tests', () {
    test('Berhasil deserialisasi lengkap dengan relasi jenis_surat dan dokumen', () {
      final json = {
        'id_pengajuan': 100,
        'id_user': 2,
        'id_jenis_surat': 1,
        'tanggal_pengajuan': '2026-11-03T10:00:00.000000Z',
        'status': 'Menunggu',
        'catatan': null,
        'created_at': '2026-11-03T10:00:00.000000Z',
        'updated_at': '2026-11-03T10:00:00.000000Z',
        'jenis_surat': {
          'id_jenis_surat': 1,
          'nama_surat': 'Surat Keterangan Domisili',
          'deskripsi': null,
          'persyaratan': 'KTP dan KK',
          'aktif': true,
        },
        'dokumen': [
          {
            'id_dokumen': 1,
            'id_pengajuan': 100,
            'nama_dokumen': 'KTP Asli',
            'url_unduh': 'http://127.0.0.1:8000/api/dokumen/1',
          }
        ],
      };

      final model = PengajuanModel.fromJson(json);

      expect(model.idPengajuan, 100);
      expect(model.idUser, 2);
      expect(model.idJenisSurat, 1);
      expect(model.status, 'Menunggu');
      expect(model.isMenunggu, isTrue);
      expect(model.isDiproses, isFalse);
      expect(model.isDisetujui, isFalse);
      expect(model.isDitolak, isFalse);
      expect(model.isFinal, isFalse);
      expect(model.canUploadDokumen, isTrue);
      expect(model.jenisSurat?.namaSurat, 'Surat Keterangan Domisili');
      expect(model.dokumen.length, 1);
      expect(model.dokumen.first.namaDokumen, 'KTP Asli');
    });

    test('Helper canUploadDokumen mematuhi aturan bisnis kuota dan status final', () {
      // 1. Status Disetujui (Final) -> Tidak bisa upload
      final pengajuanDisetujui = PengajuanModel(
        idPengajuan: 1,
        idUser: 2,
        idJenisSurat: 1,
        status: 'Disetujui',
        catatan: 'Permohonan lengkap',
        dokumen: [],
      );
      expect(pengajuanDisetujui.isDisetujui, isTrue);
      expect(pengajuanDisetujui.isFinal, isTrue);
      expect(pengajuanDisetujui.canUploadDokumen, isFalse);

      // 2. Status Ditolak (Final) -> Tidak bisa upload
      final pengajuanDitolak = PengajuanModel(
        idPengajuan: 2,
        idUser: 2,
        idJenisSurat: 1,
        status: 'Ditolak',
        catatan: 'Berkas tidak valid',
        dokumen: [],
      );
      expect(pengajuanDitolak.isDitolak, isTrue);
      expect(pengajuanDitolak.isFinal, isTrue);
      expect(pengajuanDitolak.canUploadDokumen, isFalse);

      // 3. Status Diproses tapi sudah ada 5 dokumen -> Tidak bisa upload (kuota terpenuhi)
      final pengajuanPenuh = PengajuanModel(
        idPengajuan: 3,
        idUser: 2,
        idJenisSurat: 1,
        status: 'Diproses',
        dokumen: List.generate(
          5,
          (i) => DokumenModel(
            idDokumen: i + 1,
            idPengajuan: 3,
            namaDokumen: 'Dokumen $i',
          ),
        ),
      );
      expect(pengajuanPenuh.isDiproses, isTrue);
      expect(pengajuanPenuh.isFinal, isFalse);
      expect(pengajuanPenuh.canUploadDokumen, isFalse);

      // 4. Status Menunggu dengan 4 dokumen -> Masih bisa upload
      final pengajuanBisaUpload = PengajuanModel(
        idPengajuan: 4,
        idUser: 2,
        idJenisSurat: 1,
        status: 'Menunggu',
        dokumen: List.generate(
          4,
          (i) => DokumenModel(
            idDokumen: i + 1,
            idPengajuan: 4,
            namaDokumen: 'Dokumen $i',
          ),
        ),
      );
      expect(pengajuanBisaUpload.canUploadDokumen, isTrue);
    });
  });

  group('Provider State Management Tests', () {
    test('JenisSuratProvider inisialisasi dan manipulasi state lokal', () {
      final apiService = ApiService();
      final provider = JenisSuratProvider(apiService: apiService);

      expect(provider.daftarJenisSurat, isEmpty);
      expect(provider.selectedJenisSurat, isNull);
      expect(provider.isLoading, isFalse);
      expect(provider.errorMessage, isNull);

      final dummySurat = JenisSuratModel(
        idJenisSurat: 1,
        namaSurat: 'Surat Domisili',
        persyaratan: 'KTP',
      );

      provider.selectJenisSurat(dummySurat);
      expect(provider.selectedJenisSurat?.idJenisSurat, 1);

      provider.clearData();
      expect(provider.daftarJenisSurat, isEmpty);
      expect(provider.selectedJenisSurat, isNull);
    });

    test('PengajuanProvider inisialisasi, filter status, dan pembersihan state', () {
      final apiService = ApiService();
      final provider = PengajuanProvider(apiService: apiService);

      expect(provider.daftarPengajuan, isEmpty);
      expect(provider.selectedPengajuan, isNull);
      expect(provider.selectedStatusFilter, 'Semua');
      expect(provider.isLoading, isFalse);
      expect(provider.isSubmitting, isFalse);
      expect(provider.isUploadingDokumen, isFalse);

      provider.clearData();
      expect(provider.daftarPengajuan, isEmpty);
      expect(provider.selectedStatusFilter, 'Semua');
    });
  });
}
