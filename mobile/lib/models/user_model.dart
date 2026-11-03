/// Model Pengguna (User)
class UserModel {
  final int idUser;
  final String nama;
  final String email;
  final String role; // 'warga' atau 'admin'

  UserModel({
    required this.idUser,
    required this.nama,
    required this.email,
    required this.role,
  });

  bool get isAdmin => role == 'admin';
  bool get isWarga => role == 'warga';

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      idUser: json['id_user'] is int
          ? json['id_user']
          : int.tryParse(json['id_user']?.toString() ?? '0') ?? 0,
      nama: json['nama'] ?? '',
      email: json['email'] ?? '',
      role: json['role'] ?? 'warga',
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_user': idUser,
      'nama': nama,
      'email': email,
      'role': role,
    };
  }
}
