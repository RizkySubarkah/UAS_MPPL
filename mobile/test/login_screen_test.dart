import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kelurahan_digital/providers/auth_provider.dart';
import 'package:kelurahan_digital/screens/login_screen.dart';
import 'package:kelurahan_digital/services/api_service.dart';
import 'package:provider/provider.dart';

void main() {
  Widget createTestWidget() {
    final apiService = ApiService();
    return ChangeNotifierProvider(
      create: (_) => AuthProvider(apiService: apiService),
      child: const MaterialApp(
        home: LoginScreen(),
      ),
    );
  }

  testWidgets('Form Login menampilkan elemen UI utama dan tanda wajib *', (WidgetTester tester) async {
    await tester.pumpWidget(createTestWidget());

    // Memverifikasi judul aplikasi dan deskripsi
    expect(find.text('Kelurahan Digital'), findsOneWidget);
    expect(find.text('Masuk untuk mengakses layanan administrasi surat'), findsOneWidget);

    // Memverifikasi label field dengan tanda bintang wajib (*)
    expect(find.text('Email'), findsOneWidget);
    expect(find.text('Kata Sandi'), findsOneWidget);
    expect(find.text(' *'), findsNWidgets(2));

    // Memverifikasi tombol Masuk dan link Daftar
    expect(find.text('Masuk'), findsOneWidget);
    expect(find.text('Daftar Sekarang'), findsOneWidget);
  });

  testWidgets('Validasi form Login muncul ketika tombol Masuk ditekan dengan input kosong', (WidgetTester tester) async {
    await tester.pumpWidget(createTestWidget());

    // Tekan tombol Masuk tanpa mengisi form
    await tester.tap(find.text('Masuk'));
    await tester.pumpAndSettle();

    // Verifikasi pesan validasi bahasa Indonesia muncul
    expect(find.text('Email wajib diisi'), findsOneWidget);
    expect(find.text('Kata sandi wajib diisi'), findsOneWidget);
  });
}
