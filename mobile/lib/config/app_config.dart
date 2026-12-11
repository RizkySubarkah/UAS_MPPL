/// Konfigurasi Aplikasi Mobile Kelurahan Digital
class AppConfig {
  /// Base URL REST API Backend Laravel
  /// Catatan lingkungan:
  /// - Android Emulator: gunakan 'http://10.0.2.2:8000/api'
  /// - Perangkat Fisik (HP): ganti dengan IP lokal Wi-Fi laptop (contoh: 'http://192.168.1.10:8000/api')
  /// - Web / Windows Desktop: gunakan 'http://127.0.0.1:8000/api'
  static String baseUrl = 'http://127.0.0.1:8000/api';

  /// Nama Aplikasi
  static const String appName = 'Kelurahan Digital';
}
