import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import '../providers/pengajuan_provider.dart';
import '../theme/app_theme.dart';
import 'login_screen.dart';
import 'katalog_surat_screen.dart';
import 'riwayat_pengajuan_screen.dart';

class WargaHomeScreen extends StatefulWidget {
  const WargaHomeScreen({super.key});

  @override
  State<WargaHomeScreen> createState() => _WargaHomeScreenState();
}

class _WargaHomeScreenState extends State<WargaHomeScreen> {
  int _selectedIndex = 0;

  Future<void> _confirmLogout(BuildContext context) async {
    final auth = Provider.of<AuthProvider>(context, listen: false);

    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Konfirmasi Keluar'),
        content: const Text('Apakah Anda yakin ingin keluar dari aplikasi?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Keluar', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );

    if (confirmed == true && context.mounted) {
      // Bersihkan cache data pengajuan lama sebelum logout
      final pengajuanProvider =
          Provider.of<PengajuanProvider>(context, listen: false);
      pengajuanProvider.clearData();

      await auth.logout();

      if (context.mounted) {
        Navigator.of(context).pushAndRemoveUntil(
          MaterialPageRoute(builder: (_) => const LoginScreen()),
          (route) => false,
        );
      }
    }
  }

  void _bukaKatalog() {
    Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => const KatalogSuratScreen()),
    );
  }

  void _pindahTab(int index) {
    setState(() => _selectedIndex = index);
  }

  @override
  Widget build(BuildContext context) {
    final auth = Provider.of<AuthProvider>(context);
    final namaWarga = auth.user?.nama ?? 'Warga';

    // Daftar halaman untuk Bottom Navigation
    final List<Widget> pages = [
      _buildBeranda(namaWarga),
      const RiwayatPengajuanScreen(),
      _buildProfil(context, auth),
    ];

    return Scaffold(
      backgroundColor: const Color(0xFFF6F8F7),
      body: SafeArea(child: pages[_selectedIndex]),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _selectedIndex,
        onDestinationSelected: _pindahTab,
        backgroundColor: Colors.white,
        indicatorColor: AppColors.green.withValues(alpha: 0.15),
        destinations: const [
          NavigationDestination(
            icon: Icon(Icons.home_outlined),
            selectedIcon: Icon(Icons.home, color: AppColors.green),
            label: 'Beranda',
          ),
          NavigationDestination(
            icon: Icon(Icons.history_outlined),
            selectedIcon: Icon(Icons.history, color: AppColors.green),
            label: 'Pengajuan',
          ),
          NavigationDestination(
            icon: Icon(Icons.person_outline),
            selectedIcon: Icon(Icons.person, color: AppColors.green),
            label: 'Profil',
          ),
        ],
      ),
    );
  }

  // ================= BERANDA =================

  Widget _buildBeranda(String nama) {
    return ListView(
      padding: const EdgeInsets.all(20),
      children: [
        _buildHeader(nama),
        const SizedBox(height: 24),
        _judulBagian('Menu Layanan'),
        const SizedBox(height: 12),
        Row(
          children: [
            _menuCepat(
              icon: Icons.note_add_rounded,
              label: 'Ajukan Surat',
              warna: AppColors.green,
              onTap: _bukaKatalog,
            ),
            const SizedBox(width: 12),
            _menuCepat(
              icon: Icons.receipt_long_rounded,
              label: 'Riwayat',
              warna: Colors.orange.shade700,
              onTap: () => _pindahTab(1),
            ),
            const SizedBox(width: 12),
            _menuCepat(
              icon: Icons.person_rounded,
              label: 'Profil Saya',
              warna: Colors.blue.shade700,
              onTap: () => _pindahTab(2),
            ),
          ],
        ),
        const SizedBox(height: 28),
        _judulBagian('Cara Mengajukan Surat'),
        const SizedBox(height: 12),
        Container(
          padding: const EdgeInsets.all(18),
          decoration: _dekorasiKartu(),
          child: Column(
            children: [
              _langkah('1', 'Pilih jenis surat', 'Lihat daftar surat yang tersedia'),
              const Divider(height: 24),
              _langkah('2', 'Isi formulir', 'Lengkapi data yang diminta'),
              const Divider(height: 24),
              _langkah('3', 'Pantau status', 'Cek di menu Pengajuan'),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildHeader(String nama) {
    return Container(
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [
            AppColors.green,
            Color.lerp(AppColors.green, Colors.black, 0.35)!,
          ],
        ),
        borderRadius: BorderRadius.circular(24),
        boxShadow: [
          BoxShadow(
            color: AppColors.green.withValues(alpha: 0.3),
            blurRadius: 18,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              CircleAvatar(
                radius: 26,
                backgroundColor: Colors.white,
                child: Text(
                  _inisial(nama),
                  style: const TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: AppColors.green,
                  ),
                ),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Selamat datang,',
                      style: TextStyle(color: Colors.white70, fontSize: 13),
                    ),
                    Text(
                      nama,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 20),
          const Text(
            'Mau ajukan surat apa hari ini?',
            style: TextStyle(color: Colors.white, fontSize: 15),
          ),
          const SizedBox(height: 14),
          SizedBox(
            width: double.infinity,
            child: FilledButton.icon(
              onPressed: _bukaKatalog,
              icon: const Icon(Icons.add_circle_outline),
              label: const Text('Ajukan Surat Baru'),
              style: FilledButton.styleFrom(
                backgroundColor: Colors.white,
                foregroundColor: AppColors.green,
                minimumSize: const Size.fromHeight(48),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(14),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _menuCepat({
    required IconData icon,
    required String label,
    required Color warna,
    required VoidCallback onTap,
  }) {
    return Expanded(
      child: Material(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        child: InkWell(
          onTap: onTap,
          borderRadius: BorderRadius.circular(18),
          child: Padding(
            padding: const EdgeInsets.symmetric(vertical: 18, horizontal: 6),
            child: Column(
              children: [
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: warna.withValues(alpha: 0.12),
                    shape: BoxShape.circle,
                  ),
                  child: Icon(icon, color: warna, size: 28),
                ),
                const SizedBox(height: 10),
                Text(
                  label,
                  textAlign: TextAlign.center,
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _langkah(String nomor, String judul, String keterangan) {
    return Row(
      children: [
        CircleAvatar(
          radius: 16,
          backgroundColor: AppColors.green,
          child: Text(
            nomor,
            style: const TextStyle(
              color: Colors.white,
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
        const SizedBox(width: 14),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(judul, style: const TextStyle(fontWeight: FontWeight.bold)),
              const SizedBox(height: 2),
              Text(
                keterangan,
                style: const TextStyle(fontSize: 12, color: AppColors.inkMuted),
              ),
            ],
          ),
        ),
      ],
    );
  }

  // ================= PROFIL =================

  Widget _buildProfil(BuildContext context, AuthProvider auth) {
    final nama = auth.user?.nama ?? 'Warga';

    return ListView(
      padding: const EdgeInsets.all(20),
      children: [
        Container(
          padding: const EdgeInsets.all(24),
          decoration: _dekorasiKartu(),
          child: Column(
            children: [
              CircleAvatar(
                radius: 44,
                backgroundColor: AppColors.green.withValues(alpha: 0.15),
                child: Text(
                  _inisial(nama),
                  style: const TextStyle(
                    fontSize: 36,
                    fontWeight: FontWeight.bold,
                    color: AppColors.green,
                  ),
                ),
              ),
              const SizedBox(height: 16),
              Text(
                nama,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 4),
              Text(
                auth.user?.email ?? '',
                style: const TextStyle(color: AppColors.inkMuted),
              ),
            ],
          ),
        ),
        const SizedBox(height: 24),
        OutlinedButton.icon(
          onPressed: () => _confirmLogout(context),
          icon: const Icon(Icons.logout),
          label: const Text('Keluar Aplikasi'),
          style: OutlinedButton.styleFrom(
            foregroundColor: Colors.red,
            side: const BorderSide(color: Colors.red),
            minimumSize: const Size.fromHeight(50),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(14),
            ),
          ),
        ),
      ],
    );
  }

  // ================= HELPER =================

  String _inisial(String nama) {
    final bersih = nama.trim();
    return bersih.isEmpty ? 'W' : bersih.substring(0, 1).toUpperCase();
  }

  Widget _judulBagian(String teks) {
    return Text(
      teks,
      style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
    );
  }

  BoxDecoration _dekorasiKartu() {
    return BoxDecoration(
      color: Colors.white,
      borderRadius: BorderRadius.circular(18),
      border: Border.all(color: AppColors.border),
    );
  }
}