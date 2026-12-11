import 'package:flutter/foundation.dart';
import '../models/jenis_surat_model.dart';
import '../services/api_service.dart';

class JenisSuratProvider extends ChangeNotifier {
  final ApiService apiService;

  List<JenisSuratModel> _daftarJenisSurat = [];
  JenisSuratModel? _selectedJenisSurat;
  bool _isLoading = false;
  String? _errorMessage;

  JenisSuratProvider({required this.apiService});

  List<JenisSuratModel> get daftarJenisSurat => _daftarJenisSurat;
  JenisSuratModel? get selectedJenisSurat => _selectedJenisSurat;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  /// Mengambil daftar seluruh jenis surat aktif dari backend
  Future<void> fetchJenisSurat() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.get('/jenis-surat');
      final data = response['data'] as List<dynamic>? ?? [];

      _daftarJenisSurat = data
          .map((item) => JenisSuratModel.fromJson(item as Map<String, dynamic>))
          .toList();
      _isLoading = false;
      notifyListeners();
    } on ApiException catch (e) {
      _errorMessage = e.message;
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _errorMessage = 'Gagal memuat daftar jenis surat: $e';
      _isLoading = false;
      notifyListeners();
    }
  }

  /// Mengambil rincian spesifik satu jenis surat
  Future<JenisSuratModel?> fetchDetailJenisSurat(int id) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.get('/jenis-surat/$id');
      final data = response['data'] as Map<String, dynamic>;
      _selectedJenisSurat = JenisSuratModel.fromJson(data);
      _isLoading = false;
      notifyListeners();
      return _selectedJenisSurat;
    } on ApiException catch (e) {
      _errorMessage = e.message;
      _isLoading = false;
      notifyListeners();
      return null;
    } catch (e) {
      _errorMessage = 'Gagal memuat detail jenis surat: $e';
      _isLoading = false;
      notifyListeners();
      return null;
    }
  }

  void selectJenisSurat(JenisSuratModel? jenisSurat) {
    _selectedJenisSurat = jenisSurat;
    notifyListeners();
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }

  void clearData() {
    _daftarJenisSurat = [];
    _selectedJenisSurat = null;
    _errorMessage = null;
    _isLoading = false;
    notifyListeners();
  }
}
