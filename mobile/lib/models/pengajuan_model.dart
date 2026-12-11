import 'dokumen_model.dart';
import 'jenis_surat_model.dart';

/// Model Pengajuan Surat Digital
class PengajuanModel {
  final int idPengajuan;
  final int idUser;
  final int idJenisSurat;
  final DateTime? tanggalPengajuan;
  final String status; // Menunggu, Diproses, Disetujui, Ditolak
  final String? catatan;
  final DateTime? createdAt;
  final DateTime? updatedAt;
  final JenisSuratModel? jenisSurat;
  final List<DokumenModel> dokumen;

  PengajuanModel({
    required this.idPengajuan,
    required this.idUser,
    required this.idJenisSurat,
    this.tanggalPengajuan,
    required this.status,
    this.catatan,
    this.createdAt,
    this.updatedAt,
    this.jenisSurat,
    this.dokumen = const [],
  });

  bool get isMenunggu => status.toLowerCase() == 'menunggu';
  bool get isDiproses => status.toLowerCase() == 'diproses';
  bool get isDisetujui => status.toLowerCase() == 'disetujui';
  bool get isDitolak => status.toLowerCase() == 'ditolak';
  bool get isFinal => isDisetujui || isDitolak;

  /// Warga hanya dapat upload dokumen saat status Menunggu atau Diproses, dan dokumen < 5
  bool get canUploadDokumen => (isMenunggu || isDiproses) && dokumen.length < 5;

  factory PengajuanModel.fromJson(Map<String, dynamic> json) {
    List<DokumenModel> listDokumen = [];
    if (json['dokumen'] is List) {
      listDokumen = (json['dokumen'] as List)
          .map((item) => DokumenModel.fromJson(item as Map<String, dynamic>))
          .toList();
    }

    JenisSuratModel? jenis;
    if (json['jenis_surat'] is Map<String, dynamic>) {
      jenis = JenisSuratModel.fromJson(json['jenis_surat'] as Map<String, dynamic>);
    }

    return PengajuanModel(
      idPengajuan: json['id_pengajuan'] is int
          ? json['id_pengajuan']
          : int.tryParse(json['id_pengajuan']?.toString() ?? '0') ?? 0,
      idUser: json['id_user'] is int
          ? json['id_user']
          : int.tryParse(json['id_user']?.toString() ?? '0') ?? 0,
      idJenisSurat: json['id_jenis_surat'] is int
          ? json['id_jenis_surat']
          : int.tryParse(json['id_jenis_surat']?.toString() ?? '0') ?? 0,
      tanggalPengajuan: json['tanggal_pengajuan'] != null
          ? DateTime.tryParse(json['tanggal_pengajuan'].toString())
          : null,
      status: json['status']?.toString() ?? 'Menunggu',
      catatan: json['catatan']?.toString(),
      createdAt: json['created_at'] != null
          ? DateTime.tryParse(json['created_at'].toString())
          : null,
      updatedAt: json['updated_at'] != null
          ? DateTime.tryParse(json['updated_at'].toString())
          : null,
      jenisSurat: jenis,
      dokumen: listDokumen,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_pengajuan': idPengajuan,
      'id_user': idUser,
      'id_jenis_surat': idJenisSurat,
      if (tanggalPengajuan != null) 'tanggal_pengajuan': tanggalPengajuan!.toIso8601String(),
      'status': status,
      'catatan': catatan,
      if (createdAt != null) 'created_at': createdAt!.toIso8601String(),
      if (updatedAt != null) 'updated_at': updatedAt!.toIso8601String(),
      if (jenisSurat != null) 'jenis_surat': jenisSurat!.toJson(),
      'dokumen': dokumen.map((d) => d.toJson()).toList(),
    };
  }

  PengajuanModel copyWith({
    int? idPengajuan,
    int? idUser,
    int? idJenisSurat,
    DateTime? tanggalPengajuan,
    String? status,
    String? catatan,
    DateTime? createdAt,
    DateTime? updatedAt,
    JenisSuratModel? jenisSurat,
    List<DokumenModel>? dokumen,
  }) {
    return PengajuanModel(
      idPengajuan: idPengajuan ?? this.idPengajuan,
      idUser: idUser ?? this.idUser,
      idJenisSurat: idJenisSurat ?? this.idJenisSurat,
      tanggalPengajuan: tanggalPengajuan ?? this.tanggalPengajuan,
      status: status ?? this.status,
      catatan: catatan ?? this.catatan,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
      jenisSurat: jenisSurat ?? this.jenisSurat,
      dokumen: dokumen ?? this.dokumen,
    );
  }
}
