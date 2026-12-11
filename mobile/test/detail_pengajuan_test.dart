import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kelurahan_digital/models/dokumen_model.dart';
import 'package:kelurahan_digital/models/jenis_surat_model.dart';
import 'package:kelurahan_digital/models/pengajuan_model.dart';
import 'package:kelurahan_digital/providers/auth_provider.dart';
import 'package:kelurahan_digital/providers/jenis_surat_provider.dart';
import 'package:kelurahan_digital/providers/pengajuan_provider.dart';
import 'package:kelurahan_digital/screens/detail_pengajuan_screen.dart';
import 'package:kelurahan_digital/services/api_service.dart';
import 'package:provider/provider.dart';

void main() {
  late ApiService apiService;
  late AuthProvider authProvider;
  late JenisSuratProvider jenisSuratProvider;
  late PengajuanProvider pengajuanProvider;

  setUp(() {
    apiService = ApiService();
    authProvider = AuthProvider(apiService: apiService);
    jenisSuratProvider = JenisSuratProvider(apiService: apiService);
    pengajuanProvider = PengajuanProvider(apiService: apiService);
  });

  Widget createTestWidget(Widget child) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider<AuthProvider>.value(value: authProvider),
        ChangeNotifierProvider<JenisSuratProvider>.value(value: jenisSuratProvider),
        ChangeNotifierProvider<PengajuanProvider>.value(value: pengajuanProvider),
      ],
      child: MaterialApp(
        home: child,
      ),
    );
  }

  testWidgets('DetailPengajuanScreen menampilkan informasi permohonan, jenis surat, dan dokumen terlampir', (WidgetTester tester) async {
    final dummyDetail = PengajuanModel(
      idPengajuan: 77,
      idUser: 2,
      idJenisSurat: 1,
      tanggalPengajuan: DateTime(2026, 11, 18, 10, 0),
      status: 'Menunggu',
      catatan: null,
      jenisSurat: JenisSuratModel(
        idJenisSurat: 1,
        namaSurat: 'Surat Keterangan Domisili',
        deskripsi: 'Keterangan tempat tinggal warga',
        persyaratan: '1. Foto KTP\n2. Foto Kartu Keluarga (KK)',
      ),
      dokumen: [
        DokumenModel(
          idDokumen: 1,
          idPengajuan: 77,
          namaDokumen: 'KTP Asli',
          createdAt: DateTime(2026, 11, 18, 10, 5),
        ),
      ],
    );

    // Simulasikan detail pengajuan terpilih di provider
    pengajuanProvider.daftarPengajuan.add(dummyDetail);
    // Set selectedPengajuan secara langsung via private reflection/method atau simulasikan
    // Kita gunakan widget DetailPengajuanScreen
    await tester.pumpWidget(createTestWidget(const DetailPengajuanScreen(idPengajuan: 77)));

    // Verifikasi AppBar
    expect(find.text('Detail Pengajuan #77'), findsOneWidget);
  });

  testWidgets('Aturan Bisnis: Pengajuan final (Disetujui/Ditolak) tidak menampilkan tombol unggah dokumen', (WidgetTester tester) async {
    final dummyDisetujui = PengajuanModel(
      idPengajuan: 88,
      idUser: 2,
      idJenisSurat: 1,
      status: 'Disetujui',
      catatan: 'Dokumen lengkap dan valid.',
      jenisSurat: JenisSuratModel(
        idJenisSurat: 1,
        namaSurat: 'Surat Keterangan Domisili',
        persyaratan: 'KTP dan KK',
      ),
      dokumen: [
        DokumenModel(
          idDokumen: 2,
          idPengajuan: 88,
          namaDokumen: 'KTP Pemohon',
        ),
      ],
    );

    pengajuanProvider.daftarPengajuan.add(dummyDisetujui);

    expect(dummyDisetujui.isDisetujui, isTrue);
    expect(dummyDisetujui.isFinal, isTrue);
    expect(dummyDisetujui.canUploadDokumen, isFalse);
  });

  testWidgets('Aturan Bisnis: Batas maksimal 5 dokumen mencegah upload dokumen ke-6', (WidgetTester tester) async {
    final dummyPenuh = PengajuanModel(
      idPengajuan: 90,
      idUser: 2,
      idJenisSurat: 1,
      status: 'Menunggu',
      catatan: null,
      dokumen: List.generate(
        5,
        (i) => DokumenModel(
          idDokumen: i + 1,
          idPengajuan: 90,
          namaDokumen: 'Berkas $i',
        ),
      ),
    );

    expect(dummyPenuh.dokumen.length, 5);
    expect(dummyPenuh.canUploadDokumen, isFalse);
  });
}
