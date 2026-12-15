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
        final parsedUser = UserModel.fromJson(jsonDecode(savedUserJson));

        // Aplikasi mobile Flutter hanya diperuntukkan bagi warga
        if (parsedUser.isAdmin) {
          await _clearLocalStorage();
          _token = null;
          _user = null;
          apiService.setToken(null);
          _isLoading = false;
          notifyListeners();
          return false;
        }

        _token = savedToken;
        _user = parsedUser;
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

  /// Login pengguna (Khusus Warga)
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
      final tempToken = data['token'] as String;
      final tempUser = UserModel.fromJson(data['user'] as Map<String, dynamic>);

      // Admin/Petugas dilarang login di aplikasi Flutter
      if (tempUser.isAdmin) {
        // Cabut token yang baru di-generate oleh backend agar tidak menggantung
        try {
          apiService.setToken(tempToken);
          await apiService.post('/logout', {});
        } catch (_) {
          // Abaikan bila gagal menghubungi server saat revokasi token darurat
        } finally {
          apiService.setToken(null);
          _token = null;
          _user = null;
          await _clearLocalStorage();
        }

        _errorMessage = 'Akun Admin/Petugas hanya dapat diakses melalui portal Web PC/Laptop.';
        _isLoading = false;
        notifyListeners();
        return false;
      }

      // Sesi Warga
      _token = tempToken;
      _user = tempUser;
      apiService.setToken(_token);

      // Simpan ke SharedPreferences HANYA untuk role warga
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

  /// Fitur Edit Profil (BARU DITAMBAHKAN DI SINI)
  Future<bool> updateProfile({
    required String nama,
    required String email,
    String? password,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.put('/user/profile', {
        'nama': nama.trim(),
        'email': email.trim(),
        if (password != null && password.isNotEmpty) 'password': password,
      });

      final userData = response['data']['user'] as Map<String, dynamic>;
      _user = UserModel.fromJson(userData);

      // Simpan data user baru ke SharedPreferences
      final prefs = await SharedPreferences.getInstance();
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
      _errorMessage = 'Terjadi kesalahan: $e';
      _isLoading = false;
      notifyListeners();
      return false;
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