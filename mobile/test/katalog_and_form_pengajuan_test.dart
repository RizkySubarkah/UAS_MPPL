import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kelurahan_digital/models/jenis_surat_model.dart';
import 'package:kelurahan_digital/providers/auth_provider.dart';
import 'package:kelurahan_digital/providers/jenis_surat_provider.dart';
import 'package:kelurahan_digital/providers/pengajuan_provider.dart';
import 'package:kelurahan_digital/screens/form_pengajuan_screen.dart';
import 'package:kelurahan_digital/screens/katalog_surat_screen.dart';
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

  testWidgets('WargaHomeScreen menampilkan menu Katalog Surat dan Buat Pengajuan', (WidgetTester tester) async {
    await tester.pumpWidget(createTestWidget(const WargaHomeScreen()));

    expect(find.text('Beranda Warga'), findsOneWidget);
    expect(find.text('Layanan Administrasi Surat'), findsOneWidget);
    expect(find.text('Katalog Layanan Surat'), findsOneWidget);
    expect(find.text('Buat Pengajuan Baru'), findsOneWidget);
    expect(find.text('Keluar (Logout)'), findsOneWidget);
  });

  testWidgets('KatalogSuratScreen menampilkan judul dan komponen layar', (WidgetTester tester) async {
    await tester.pumpWidget(createTestWidget(const KatalogSuratScreen()));

    expect(find.text('Katalog Layanan Surat'), findsOneWidget);
  });

  testWidgets('FormPengajuanScreen menampilkan persyaratan saat jenis surat dipilih', (WidgetTester tester) async {
    final initialSurat = JenisSuratModel(
      idJenisSurat: 1,
      namaSurat: 'Surat Keterangan Domisili',
      deskripsi: 'Keterangan tempat tinggal',
      persyaratan: '1. Foto KTP atau Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW',
      aktif: true,
    );

    await tester.pumpWidget(createTestWidget(FormPengajuanScreen(initialJenisSurat: initialSurat)));

    // Verifikasi judul dan form
    expect(find.text('Pengajuan Surat Digital'), findsOneWidget);
    expect(find.text('Formulir Permohonan Surat'), findsOneWidget);
    expect(find.text('Surat Keterangan Domisili'), findsWidgets);
    expect(find.text('Persyaratan yang Harus Dipersiapkan:'), findsOneWidget);
    expect(find.text('1. Foto KTP atau Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW'), findsOneWidget);
    expect(find.text('Kirim Pengajuan Surat'), findsOneWidget);
  });
}
