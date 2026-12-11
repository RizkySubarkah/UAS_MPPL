/// Model Jenis Surat
class JenisSuratModel {
  final int idJenisSurat;
  final String namaSurat;
  final String? deskripsi;
  final String persyaratan;
  final bool aktif;
  final DateTime? createdAt;
  final DateTime? updatedAt;

  JenisSuratModel({
    required this.idJenisSurat,
    required this.namaSurat,
    this.deskripsi,
    required this.persyaratan,
    this.aktif = true,
    this.createdAt,
    this.updatedAt,
  });

  factory JenisSuratModel.fromJson(Map<String, dynamic> json) {
    return JenisSuratModel(
      idJenisSurat: json['id_jenis_surat'] is int
          ? json['id_jenis_surat']
          : int.tryParse(json['id_jenis_surat']?.toString() ?? '0') ?? 0,
      namaSurat: json['nama_surat']?.toString() ?? '',
      deskripsi: json['deskripsi']?.toString(),
      persyaratan: json['persyaratan']?.toString() ?? '',
      aktif: json['aktif'] == true || json['aktif'] == 1 || json['aktif'] == '1',
      createdAt: json['created_at'] != null
          ? DateTime.tryParse(json['created_at'].toString())
          : null,
      updatedAt: json['updated_at'] != null
          ? DateTime.tryParse(json['updated_at'].toString())
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_jenis_surat': idJenisSurat,
      'nama_surat': namaSurat,
      'deskripsi': deskripsi,
      'persyaratan': persyaratan,
      'aktif': aktif,
      if (createdAt != null) 'created_at': createdAt!.toIso8601String(),
      if (updatedAt != null) 'updated_at': updatedAt!.toIso8601String(),
    };
  }
}
