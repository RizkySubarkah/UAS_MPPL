import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'providers/auth_provider.dart';
import 'providers/jenis_surat_provider.dart';
import 'providers/pengajuan_provider.dart';
import 'screens/login_screen.dart';
import 'screens/splash_screen.dart';
import 'services/api_service.dart';
import 'theme/app_theme.dart';

final GlobalKey<NavigatorState> navigatorKey = GlobalKey<NavigatorState>();

void main() {
  WidgetsFlutterBinding.ensureInitialized();

  final apiService = ApiService();

  // Redirect ke halaman login otomatis jika API merespons 401 Unauthenticated
  apiService.onUnauthorized = () {
    navigatorKey.currentState?.pushAndRemoveUntil(
      MaterialPageRoute(builder: (_) => const LoginScreen()),
      (route) => false,
    );
  };

  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider(
          create: (_) => AuthProvider(apiService: apiService),
        ),
        ChangeNotifierProvider(
          create: (_) => JenisSuratProvider(apiService: apiService),
        ),
        ChangeNotifierProvider(
          create: (_) => PengajuanProvider(apiService: apiService),
        ),
      ],
      child: const KelurahanDigitalApp(),
    ),
  );
}

class KelurahanDigitalApp extends StatelessWidget {
  const KelurahanDigitalApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      navigatorKey: navigatorKey,
      title: 'Kelurahan Digital',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.lightTheme,
      home: const SplashScreen(),
    );
  }
}
