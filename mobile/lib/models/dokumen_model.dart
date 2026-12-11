/// Model Dokumen Persyaratan
class DokumenModel {
  final int idDokumen;
  final int idPengajuan;
  final String namaDokumen;
  final String? urlUnduh;
  final DateTime? createdAt;

  DokumenModel({
    required this.idDokumen,
    required this.idPengajuan,
    required this.namaDokumen,
    this.urlUnduh,
    this.createdAt,
  });

  factory DokumenModel.fromJson(Map<String, dynamic> json) {
    return DokumenModel(
      idDokumen: json['id_dokumen'] is int
          ? json['id_dokumen']
          : int.tryParse(json['id_dokumen']?.toString() ?? '0') ?? 0,
      idPengajuan: json['id_pengajuan'] is int
          ? json['id_pengajuan']
          : int.tryParse(json['id_pengajuan']?.toString() ?? '0') ?? 0,
      namaDokumen: json['nama_dokumen']?.toString() ?? '',
      urlUnduh: json['url_unduh']?.toString(),
      createdAt: json['created_at'] != null
          ? DateTime.tryParse(json['created_at'].toString())
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_dokumen': idDokumen,
      'id_pengajuan': idPengajuan,
      'nama_dokumen': namaDokumen,
      'url_unduh': urlUnduh,
      if (createdAt != null) 'created_at': createdAt!.toIso8601String(),
    };
  }
}
