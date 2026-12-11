import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kelurahan_digital/models/jenis_surat_model.dart';
import 'package:kelurahan_digital/models/pengajuan_model.dart';
import 'package:kelurahan_digital/providers/auth_provider.dart';
import 'package:kelurahan_digital/providers/jenis_surat_provider.dart';
import 'package:kelurahan_digital/providers/pengajuan_provider.dart';
import 'package:kelurahan_digital/screens/riwayat_pengajuan_screen.dart';
import 'package:kelurahan_digital/screens/warga_home_screen.dart';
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

  testWidgets('WargaHomeScreen menampilkan menu Riwayat Pengajuan Surat', (WidgetTester tester) async {
    await tester.pumpWidget(createTestWidget(const WargaHomeScreen()));

    expect(find.text('Riwayat Pengajuan Surat'), findsOneWidget);
    expect(find.text('Pantau status permohonan surat administrasi yang telah diajukan.'), findsOneWidget);
  });

  testWidgets('RiwayatPengajuanScreen menampilkan judul dan seluruh filter chip status', (WidgetTester tester) async {
    await tester.pumpWidget(createTestWidget(const RiwayatPengajuanScreen()));

    // Verifikasi judul layar
    expect(find.text('Riwayat Pengajuan Surat'), findsOneWidget);

    // Verifikasi 5 filter chip
    expect(find.text('Semua'), findsOneWidget);
    expect(find.text('Menunggu'), findsOneWidget);
    expect(find.text('Diproses'), findsOneWidget);
    expect(find.text('Disetujui'), findsOneWidget);
    expect(find.text('Ditolak'), findsOneWidget);
  });

  testWidgets('RiwayatPengajuanScreen menampilkan kartu pengajuan dan tombol Lihat Detail', (WidgetTester tester) async {
    // Inisialisasi data pengajuan
    final dummyPengajuan = PengajuanModel(
      idPengajuan: 99,
      idUser: 2,
      idJenisSurat: 1,
      tanggalPengajuan: DateTime(2026, 11, 18, 14, 30),
      status: 'Menunggu',
      catatan: null,
      jenisSurat: JenisSuratModel(
        idJenisSurat: 1,
        namaSurat: 'Surat Keterangan Domisili',
        persyaratan: 'KTP dan KK',
      ),
      dokumen: [],
    );

    // Suntikkan data ke provider
    pengajuanProvider.daftarPengajuan.add(dummyPengajuan);

    await tester.pumpWidget(createTestWidget(const RiwayatPengajuanScreen()));

    // Verifikasi elemen kartu
    expect(find.text('#99'), findsOneWidget);
    expect(find.text('Surat Keterangan Domisili'), findsOneWidget);
    expect(find.text('Menunggu'), findsWidgets); // di chip dan di lencana status
    expect(find.text('Lihat Detail'), findsOneWidget);

    // Tekan tombol Lihat Detail dan verifikasi navigasi ke DetailPengajuanScreen
    await tester.tap(find.text('Lihat Detail'));
    await tester.pumpAndSettle();

    expect(find.text('Detail Pengajuan #99'), findsOneWidget);
  });
}
