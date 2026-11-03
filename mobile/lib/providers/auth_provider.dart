import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';

class AuthProvider extends ChangeNotifier {
  final ApiService apiService;

  String? _token;
  UserModel? _user;
  bool _isLoading = false;
  String? _errorMessage;

  AuthProvider({required this.apiService}) {
    apiService.onUnauthorized = _handleUnauthorized;
  }

  String? get token => _token;
  UserModel? get user => _user;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  bool get isAuthenticated => _token != null && _user != null;

  void _handleUnauthorized() {
    _token = null;
    _user = null;
    apiService.setToken(null);
    _clearLocalStorage();
    notifyListeners();
  }

  /// Memeriksa sesi tersimpan saat aplikasi dibuka
  Future<bool> checkAuth() async {
    _isLoading = true;
    notifyListeners();

    try {
      final prefs = await SharedPreferences.getInstance();
      final savedToken = prefs.getString('auth_token');
      final savedUserJson = prefs.getString('auth_user');

      if (savedToken != null && savedUserJson != null) {
        _token = savedToken;
        _user = UserModel.fromJson(jsonDecode(savedUserJson));
        apiService.setToken(_token);
        _isLoading = false;
        notifyListeners();
        return true;
      }
    } catch (e) {
      debugPrint('Gagal memuat sesi lokal: $e');
    }

    _isLoading = false;
    notifyListeners();
    return false;
  }

  /// Login pengguna (Warga / Admin)
  Future<bool> login(String email, String password) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.post('/login', {
        'email': email.trim(),
        'password': password,
      });

      final data = response['data'] as Map<String, dynamic>;
      _token = data['token'] as String;
      _user = UserModel.fromJson(data['user'] as Map<String, dynamic>);

      apiService.setToken(_token);

      // Simpan ke SharedPreferences
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('auth_token', _token!);
      await prefs.setString('auth_user', jsonEncode(_user!.toJson()));

      _isLoading = false;
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _errorMessage = e.message;
      _isLoading = false;
      notifyListeners();
      return false;
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan tidak terduga: $e';
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  /// Registrasi akun warga baru
  Future<bool> register({
    required String nama,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      await apiService.post('/register', {
        'nama': nama.trim(),
        'email': email.trim(),
        'password': password,
        'password_confirmation': passwordConfirmation,
      });

      _isLoading = false;
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      if (e.errors != null && e.errors!.isNotEmpty) {
        // Ambil pesan error pertama dari validasi backend
        final firstError = e.errors!.values.first;
        if (firstError is List && firstError.isNotEmpty) {
          _errorMessage = firstError.first.toString();
        } else {
          _errorMessage = e.message;
        }
      } else {
        _errorMessage = e.message;
      }
      _isLoading = false;
      notifyListeners();
      return false;
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan tidak terduga: $e';
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  /// Logout pengguna
  Future<void> logout() async {
    _isLoading = true;
    notifyListeners();

    try {
      // Hubungi backend untuk mencabut token
      if (_token != null) {
        await apiService.post('/logout', {});
      }
    } catch (_) {
      // Abaikan error koneksi saat logout agar sesi lokal tetap dibersihkan
    } finally {
      _token = null;
      _user = null;
      apiService.setToken(null);
      await _clearLocalStorage();
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> _clearLocalStorage() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
    await prefs.remove('auth_user');
  }

  void clearErrorMessage() {
    _errorMessage = null;
    notifyListeners();
  }
}
