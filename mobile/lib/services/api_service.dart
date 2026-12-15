import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import '../config/app_config.dart';

/// Exception khusus untuk kesalahan respons REST API
class ApiException implements Exception {
  final String message;
  final int? statusCode;
  final Map<String, dynamic>? errors;

  ApiException(this.message, {this.statusCode, this.errors});

  @override
  String toString() => message;
}

/// Service klien HTTP untuk berkomunikasi dengan Backend Laravel
class ApiService {
  String? _token;
  void Function()? onUnauthorized;

  void setToken(String? token) {
    _token = token;
  }

  Map<String, String> _getHeaders({bool isMultipart = false}) {
    final headers = <String, String>{'Accept': 'application/json'};

    if (!isMultipart) {
      headers['Content-Type'] = 'application/json';
    }

    if (_token != null && _token!.isNotEmpty) {
      headers['Authorization'] = 'Bearer $_token';
    }

    return headers;
  }

  /// Request HTTP POST
  Future<Map<String, dynamic>> post(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    final uri = Uri.parse('${AppConfig.baseUrl}$endpoint');

    try {
      final response = await http.post(
        uri,
        headers: _getHeaders(),
        body: jsonEncode(body),
      );

      return _handleResponse(response);
    } on SocketException {
      throw ApiException(
        'Gagal terhubung ke server backend. Pastikan server aktif dan URL tepat.',
      );
    } on http.ClientException {
      throw ApiException('Koneksi terputus saat menghubungi server.');
    }
  }

  /// Request HTTP PUT (BARU DITAMBAHKAN UNTUK EDIT PROFIL)
  Future<Map<String, dynamic>> put(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    final uri = Uri.parse('${AppConfig.baseUrl}$endpoint');

    try {
      final response = await http.put(
        uri,
        headers: _getHeaders(),
        body: jsonEncode(body),
      );

      return _handleResponse(response);
    } on SocketException {
      throw ApiException(
        'Gagal terhubung ke server backend. Pastikan server aktif dan URL tepat.',
      );
    } on http.ClientException {
      throw ApiException('Koneksi terputus saat menghubungi server.');
    }
  }

  /// Request HTTP POST Multipart (untuk upload berkas dokumen persyaratan)
  Future<Map<String, dynamic>> postMultipart(
    String endpoint, {
    required Map<String, String> fields,
    required String fileField,
    String? filePath,
    List<int>? fileBytes,
    String? filename,
  }) async {
    final uri = Uri.parse('${AppConfig.baseUrl}$endpoint');

    try {
      final request = http.MultipartRequest('POST', uri);
      request.headers.addAll(_getHeaders(isMultipart: true));
      request.fields.addAll(fields);

      if (filePath != null && filePath.isNotEmpty) {
        request.files.add(
          await http.MultipartFile.fromPath(
            fileField,
            filePath,
            filename: filename,
          ),
        );
      } else if (fileBytes != null && fileBytes.isNotEmpty) {
        request.files.add(
          http.MultipartFile.fromBytes(
            fileField,
            fileBytes,
            filename: filename ?? 'dokumen_upload',
          ),
        );
      } else {
        throw ApiException('Berkas dokumen tidak ditemukan untuk diunggah.');
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      return _handleResponse(response);
    } on SocketException {
      throw ApiException(
        'Gagal terhubung ke server backend. Pastikan server aktif dan URL tepat.',
      );
    } on http.ClientException {
      throw ApiException('Koneksi terputus saat menghubungi server.');
    }
  }

  /// Request HTTP GET
  Future<Map<String, dynamic>> get(String endpoint) async {
    final uri = Uri.parse('${AppConfig.baseUrl}$endpoint');

    try {
      final response = await http.get(uri, headers: _getHeaders());

      return _handleResponse(response);
    } on SocketException {
      throw ApiException(
        'Gagal terhubung ke server backend. Pastikan server aktif dan URL tepat.',
      );
    } on http.ClientException {
      throw ApiException('Koneksi terputus saat menghubungi server.');
    }
  }

  /// Memproses status kode dan format JSON seragam dari backend
  Map<String, dynamic> _handleResponse(http.Response response) {
    Map<String, dynamic> data = {};
    try {
      if (response.body.isNotEmpty) {
        data = jsonDecode(response.body) as Map<String, dynamic>;
      }
    } catch (_) {
      // Body bukan JSON valid
    }

    final message =
        data['message'] ??
        'Terjadi kesalahan pada server (${response.statusCode}).';

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return data;
    } else if (response.statusCode == 401) {
      if (onUnauthorized != null) {
        onUnauthorized!();
      }
      throw ApiException(message, statusCode: 401);
    } else if (response.statusCode == 403) {
      throw ApiException(message, statusCode: 403);
    } else if (response.statusCode == 404) {
      throw ApiException(message, statusCode: 404);
    } else if (response.statusCode == 422) {
      final errors = data['errors'] is Map<String, dynamic>
          ? data['errors'] as Map<String, dynamic>
          : null;
      throw ApiException(message, statusCode: 422, errors: errors);
    } else {
      throw ApiException(message, statusCode: response.statusCode);
    }
  }
}
