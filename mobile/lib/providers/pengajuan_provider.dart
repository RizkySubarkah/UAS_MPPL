import 'package:flutter/foundation.dart';
import '../models/dokumen_model.dart';
import '../models/pengajuan_model.dart';
import '../services/api_service.dart';

class PengajuanProvider extends ChangeNotifier {
  final ApiService apiService;

  List<PengajuanModel> _daftarPengajuan = [];
  PengajuanModel? _selectedPengajuan;
  String _selectedStatusFilter = 'Semua';
  bool _isLoading = false;
  bool _isSubmitting = false;
  bool _isUploadingDokumen = false;
  String? _errorMessage;

  PengajuanProvider({required this.apiService});

  List<PengajuanModel> get daftarPengajuan => _daftarPengajuan;
  PengajuanModel? get selectedPengajuan => _selectedPengajuan;
  String get selectedStatusFilter => _selectedStatusFilter;
  bool get isLoading => _isLoading;
  bool get isSubmitting => _isSubmitting;
  bool get isUploadingDokumen => _isUploadingDokumen;
  String? get errorMessage => _errorMessage;

  /// Memuat daftar pengajuan milik warga login (dengan filter status opsional)
  Future<void> fetchDaftarPengajuan({String? statusFilter}) async {
    _isLoading = true;
    _errorMessage = null;
    if (statusFilter != null) {
      _selectedStatusFilter = statusFilter;
    }
    notifyListeners();

    try {
      String endpoint = '/pengajuan';
      if (_selectedStatusFilter != 'Semua') {
        endpoint = '/pengajuan?status=$_selectedStatusFilter';
      }

      final response = await apiService.get(endpoint);
      final data = response['data'] as List<dynamic>? ?? [];

      _daftarPengajuan = data
          .map((item) => PengajuanModel.fromJson(item as Map<String, dynamic>))
          .toList();
      _isLoading = false;
      notifyListeners();
    } on ApiException catch (e) {
      _errorMessage = e.message;
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _errorMessage = 'Gagal memuat daftar pengajuan: $e';
      _isLoading = false;
      notifyListeners();
    }
  }

  /// Memuat rincian satu pengajuan
  Future<PengajuanModel?> fetchDetailPengajuan(int id) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.get('/pengajuan/$id');
      final data = response['data'] as Map<String, dynamic>;
      final pengajuan = PengajuanModel.fromJson(data);

      _selectedPengajuan = pengajuan;

      // Perbarui juga data dalam list jika sudah ada
      final index = _daftarPengajuan.indexWhere((p) => p.idPengajuan == id);
      if (index != -1) {
        _daftarPengajuan[index] = pengajuan;
      }

      _isLoading = false;
      notifyListeners();
      return pengajuan;
    } on ApiException catch (e) {
      _errorMessage = e.message;
      _isLoading = false;
      notifyListeners();
      return null;
    } catch (e) {
      _errorMessage = 'Gagal memuat detail pengajuan: $e';
      _isLoading = false;
      notifyListeners();
      return null;
    }
  }

  /// Membuat pengajuan permohonan surat baru (POST /api/pengajuan)
  Future<PengajuanModel?> submitPengajuan(int idJenisSurat) async {
    _isSubmitting = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.post('/pengajuan', {
        'id_jenis_surat': idJenisSurat,
      });

      final data = response['data'] as Map<String, dynamic>;
      final newPengajuan = PengajuanModel.fromJson(data);

      // Sisipkan di paling depan list riwayat
      _daftarPengajuan.insert(0, newPengajuan);
      _selectedPengajuan = newPengajuan;

      _isSubmitting = false;
      notifyListeners();
      return newPengajuan;
    } on ApiException catch (e) {
      if (e.errors != null && e.errors!.isNotEmpty) {
        final firstError = e.errors!.values.first;
        if (firstError is List && firstError.isNotEmpty) {
          _errorMessage = firstError.first.toString();
        } else {
          _errorMessage = e.message;
        }
      } else {
        _errorMessage = e.message;
      }
      _isSubmitting = false;
      notifyListeners();
      return null;
    } catch (e) {
      _errorMessage = 'Terjadi kesalahan saat membuat pengajuan: $e';
      _isSubmitting = false;
      notifyListeners();
      return null;
    }
  }

  /// Mengunggah dokumen persyaratan (POST /api/pengajuan/{id}/dokumen)
  Future<DokumenModel?> uploadDokumen({
    required int idPengajuan,
    required String namaDokumen,
    String? filePath,
    List<int>? fileBytes,
    String? filename,
  }) async {
    _isUploadingDokumen = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final response = await apiService.postMultipart(
        '/pengajuan/$idPengajuan/dokumen',
        fields: {
          'nama_dokumen': namaDokumen.trim(),
        },
        fileField: 'file',
        filePath: filePath,
        fileBytes: fileBytes,
        filename: filename,
      );

      final data = response['data'] as Map<String, dynamic>;
      final dokumen = DokumenModel.fromJson(data);

      // Perbarui selectedPengajuan jika sesuai
      if (_selectedPengajuan != null && _selectedPengajuan!.idPengajuan == idPengajuan) {
        final updatedDokumen = List<DokumenModel>.from(_selectedPengajuan!.dokumen)..add(dokumen);
        _selectedPengajuan = _selectedPengajuan!.copyWith(dokumen: updatedDokumen);

        final index = _daftarPengajuan.indexWhere((p) => p.idPengajuan == idPengajuan);
        if (index != -1) {
          _daftarPengajuan[index] = _selectedPengajuan!;
        }
      }

      _isUploadingDokumen = false;
      notifyListeners();
      return dokumen;
    } on ApiException catch (e) {
      if (e.errors != null && e.errors!.isNotEmpty) {
        final firstError = e.errors!.values.first;
        if (firstError is List && firstError.isNotEmpty) {
          _errorMessage = firstError.first.toString();
        } else {
          _errorMessage = e.message;
        }
      } else {
        _errorMessage = e.message;
      }
      _isUploadingDokumen = false;
      notifyListeners();
      return null;
    } catch (e) {
      _errorMessage = 'Gagal mengunggah dokumen: $e';
      _isUploadingDokumen = false;
      notifyListeners();
      return null;
    }
  }

  void setStatusFilter(String filter) {
    if (_selectedStatusFilter != filter) {
      _selectedStatusFilter = filter;
      fetchDaftarPengajuan(statusFilter: filter);
    }
  }

  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }

  void clearSelection() {
    _selectedPengajuan = null;
    notifyListeners();
  }

  void clearData() {
    _daftarPengajuan = [];
    _selectedPengajuan = null;
    _selectedStatusFilter = 'Semua';
    _errorMessage = null;
    _isLoading = false;
    _isSubmitting = false;
    _isUploadingDokumen = false;
    notifyListeners();
  }
}
