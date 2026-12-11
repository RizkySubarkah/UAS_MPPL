import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/pengajuan_model.dart';
import '../providers/auth_provider.dart';
import '../providers/jenis_surat_provider.dart';
import '../providers/pengajuan_provider.dart';
import '../theme/app_theme.dart';
import '../widgets/empty_state_view.dart';
import '../widgets/error_state_view.dart';
import '../widgets/layanan_card.dart';
import '../widgets/status_badge.dart';
import 'detail_jenis_surat_screen.dart';
import 'detail_pengajuan_screen.dart';
import 'login_screen.dart';
import 'riwayat_pengajuan_screen.dart';

class WargaHomeScreen extends StatefulWidget {
  const WargaHomeScreen({super.key});

  @override
  State<WargaHomeScreen> createState() => _WargaHomeScreenState();
}

class _WargaHomeScreenState extends State<WargaHomeScreen> {
  int _selectedIndex = 0;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;
      final jenisProvider = Provider.of<JenisSuratProvider>(context, listen: false);
      final pengajuanProvider = Provider.of<PengajuanProvider>(context, listen: false);
      if (jenisProvider.daftarJenisSurat.isEmpty) {
        jenisProvider.fetchJenisSurat();
      }
      if (pengajuanProvider.daftarPengajuan.isEmpty) {
        pengajuanProvider.fetchDaftarPengajuan();
      }
    });
  }

  String _firstName(String? fullName) {
    if (fullName == null || fullName.trim().isEmpty) return 'Warga';
    return fullName.trim().split(RegExp(r'\s+')).first;
  }

  String _formatShortDate(DateTime? dt) {
    if (dt == null) return '-';
    const namaBulan = [
      '',
      'Jan',
      'Feb',
      'Mar',
      'Apr',
      'Mei',
      'Jun',
      'Jul',
      'Agu',
      'Sep',
      'Okt',
      'Nov',
      'Des',
    ];
    final bulan = (dt.month >= 1 && dt.month <= 12) ? namaBulan[dt.month] : dt.month.toString();
    return '${dt.day} $bulan ${dt.year}';
  }

  Future<void> _confirmLogout(BuildContext context, AuthProvider auth) async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) {
        return AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
          title: const Text(
            'Keluar dari aplikasi?',
            style: TextStyle(fontWeight: FontWeight.w800, color: AppColors.green),
          ),
          content: const Text(
            'Anda perlu masuk kembali menggunakan email dan kata sandi untuk mengakses pengajuan Anda.',
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.of(ctx).pop(false),
              child: const Text('Batal'),
            ),
            ElevatedButton(
              onPressed: () => Navigator.of(ctx).pop(true),
              style: ElevatedButton.styleFrom(
                minimumSize: const Size(96, 44),
              ),
              child: const Text('Keluar'),
            ),
          ],
        );
      },
    );

    if (confirmed == true && context.mounted) {
      await auth.logout();
      if (context.mounted) {
        Navigator.of(context).pushAndRemoveUntil(
          MaterialPageRoute(builder: (_) => const LoginScreen()),
          (route) => false,
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: IndexedStack(
        index: _selectedIndex,
        children: [
          _buildBerandaTab(context),
          _buildPengajuanTab(context),
          _buildAkunTab(context),
        ],
      ),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          border: Border(top: BorderSide(color: AppColors.border)),
        ),
        child: NavigationBar(
          selectedIndex: _selectedIndex,
          onDestinationSelected: (idx) {
            setState(() {
              _selectedIndex = idx;
            });
          },
          destinations: const [
            NavigationDestination(
              icon: Icon(Icons.home_outlined),
              selectedIcon: Icon(Icons.home_rounded),
              label: 'Beranda',
            ),
            NavigationDestination(
              icon: Icon(Icons.description_outlined),
              selectedIcon: Icon(Icons.description_rounded),
              label: 'Pengajuan',
            ),
            NavigationDestination(
              icon: Icon(Icons.person_outline_rounded),
              selectedIcon: Icon(Icons.person_rounded),
              label: 'Akun',
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBerandaTab(BuildContext context) {
    final auth = Provider.of<AuthProvider>(context);
    final jenisProvider = Provider.of<JenisSuratProvider>(context);
    final pengajuanProvider = Provider.of<PengajuanProvider>(context);

    final namaDepan = _firstName(auth.user?.nama);
    final suratAktif = jenisProvider.daftarJenisSurat.where((s) => s.aktif).toList();
    final PengajuanModel? pengajuanTerakhir =
        pengajuanProvider.daftarPengajuan.isNotEmpty ? pengajuanProvider.daftarPengajuan.first : null;

    return RefreshIndicator(
      color: AppColors.green,
      onRefresh: () async {
        await Future.wait([
          jenisProvider.fetchJenisSurat(),
          pengajuanProvider.fetchDaftarPengajuan(),
        ]);
      },
      child: CustomScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        slivers: [
          // Header Hijau Bersudut Bawah Membulat
          SliverToBoxAdapter(
            child: Container(
              width: double.infinity,
              decoration: const BoxDecoration(
                color: AppColors.green,
                borderRadius: BorderRadius.vertical(
                  bottom: Radius.circular(28),
                ),
              ),
              padding: EdgeInsets.fromLTRB(
                22,
                MediaQuery.of(context).padding.top + 20,
                22,
                28,
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Container(
                        width: 38,
                        height: 38,
                        decoration: BoxDecoration(
                          color: AppColors.yellow,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Icon(
                          Icons.account_balance_rounded,
                          color: AppColors.yellowInk,
                          size: 20,
                        ),
                      ),
                      const SizedBox(width: 10),
                      const Text(
                        'Kelurahan Digital',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w800,
                          color: Colors.white,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 20),
                  Text(
                    'Halo, $namaDepan',
                    style: const TextStyle(
                      fontSize: 26,
                      fontWeight: FontWeight.w800,
                      letterSpacing: -0.4,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    'Mau urus surat apa hari ini?',
                    style: TextStyle(
                      fontSize: 15,
                      color: Colors.white.withValues(alpha: 0.85),
                    ),
                  ),
                ],
              ),
            ),
          ),

          // Konten Beranda
          SliverPadding(
            padding: const EdgeInsets.fromLTRB(20, 22, 20, 28),
            sliver: SliverList(
              delegate: SliverChildListDelegate([
                // Kartu Pengajuan Terakhir (bila ada)
                if (pengajuanTerakhir != null) ...[
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'PENGAJUAN TERAKHIR',
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w800,
                          letterSpacing: 1.1,
                          color: AppColors.label,
                        ),
                      ),
                      TextButton(
                        onPressed: () {
                          setState(() {
                            _selectedIndex = 1;
                          });
                        },
                        style: TextButton.styleFrom(
                          minimumSize: const Size(0, 36),
                          padding: const EdgeInsets.symmetric(horizontal: 8),
                        ),
                        child: const Text('Lihat semua'),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Material(
                    color: AppColors.card,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(20),
                      side: const BorderSide(color: AppColors.border),
                    ),
                    child: InkWell(
                      onTap: () {
                        Navigator.of(context).push(
                          MaterialPageRoute(
                            builder: (_) => DetailPengajuanScreen(
                              idPengajuan: pengajuanTerakhir.idPengajuan,
                            ),
                          ),
                        );
                      },
                      borderRadius: BorderRadius.circular(20),
                      child: Padding(
                        padding: const EdgeInsets.all(18),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                Expanded(
                                  child: Text(
                                    pengajuanTerakhir.jenisSurat?.namaSurat ??
                                        'Pengajuan #${pengajuanTerakhir.idPengajuan}',
                                    style: const TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w800,
                                      color: AppColors.green,
                                    ),
                                  ),
                                ),
                                const SizedBox(width: 8),
                                StatusBadge(status: pengajuanTerakhir.status),
                              ],
                            ),
                            const SizedBox(height: 10),
                            Row(
                              children: [
                                Text(
                                  'Diajukan ${_formatShortDate(pengajuanTerakhir.tanggalPengajuan)}',
                                  style: const TextStyle(
                                    fontSize: 13,
                                    color: AppColors.inkMuted,
                                  ),
                                ),
                                const Spacer(),
                                const Icon(
                                  Icons.arrow_forward_rounded,
                                  size: 18,
                                  color: AppColors.green,
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 24),
                ],

                // Daftar Kartu Layanan
                const Text(
                  'LAYANAN SURAT',
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w800,
                    letterSpacing: 1.1,
                    color: AppColors.label,
                  ),
                ),
                const SizedBox(height: 12),

                if (jenisProvider.isLoading && suratAktif.isEmpty)
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 36),
                    child: Center(
                      child: CircularProgressIndicator(color: AppColors.green),
                    ),
                  )
                else if (jenisProvider.errorMessage != null && suratAktif.isEmpty)
                  ErrorStateView(
                    message: jenisProvider.errorMessage!,
                    onRetry: () => jenisProvider.fetchJenisSurat(),
                  )
                else if (suratAktif.isEmpty)
                  const EmptyStateView(
                    icon: Icons.description_rounded,
                    message: 'Belum ada layanan surat aktif.',
                    subMessage: 'Silakan tarik layar untuk memperbarui daftar layanan.',
                  )
                else
                  ...suratAktif.map((surat) {
                    return Padding(
                      padding: const EdgeInsets.only(bottom: 12),
                      child: LayananCard(
                        surat: surat,
                        onTap: () {
                          Navigator.of(context).push(
                            MaterialPageRoute(
                              builder: (_) => DetailJenisSuratScreen(surat: surat),
                            ),
                          );
                        },
                      ),
                    );
                  }),
              ]),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPengajuanTab(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Pengajuan Saya'),
        automaticallyImplyLeading: false,
      ),
      body: PengajuanListBody(
        onGoToServices: () {
          setState(() {
            _selectedIndex = 0;
          });
        },
      ),
    );
  }

  Widget _buildAkunTab(BuildContext context) {
    final auth = Provider.of<AuthProvider>(context);
    final user = auth.user;
    final nama = user?.nama ?? 'Warga';
    final inisial = nama.trim().isNotEmpty ? nama.trim()[0].toUpperCase() : 'W';

    return Scaffold(
      appBar: AppBar(
        title: const Text('Akun Saya'),
        automaticallyImplyLeading: false,
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Container(
                padding: const EdgeInsets.all(24),
                decoration: BoxDecoration(
                  color: AppColors.card,
                  borderRadius: BorderRadius.circular(20),
                  border: Border.all(color: AppColors.border),
                ),
                child: Column(
                  children: [
                    CircleAvatar(
                      radius: 36,
                      backgroundColor: AppColors.tintGreen,
                      child: Text(
                        inisial,
                        style: const TextStyle(
                          fontSize: 28,
                          fontWeight: FontWeight.w800,
                          color: AppColors.green,
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      nama,
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.w800,
                        color: AppColors.green,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      user?.email ?? '-',
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        fontSize: 14,
                        color: AppColors.inkMuted,
                      ),
                    ),
                    const SizedBox(height: 12),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                      decoration: BoxDecoration(
                        color: AppColors.okBg,
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: const Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Icon(Icons.verified_user_rounded, size: 15, color: AppColors.okFg),
                          SizedBox(width: 6),
                          Text(
                            'Akun Warga',
                            style: TextStyle(
                              fontSize: 12,
                              fontWeight: FontWeight.w700,
                              color: AppColors.okFg,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 20),

              OutlinedButton.icon(
                onPressed: auth.isLoading ? null : () => _confirmLogout(context, auth),
                style: OutlinedButton.styleFrom(
                  foregroundColor: AppColors.errFg,
                  side: const BorderSide(color: AppColors.errBorder, width: 1.5),
                ),
                icon: const Icon(Icons.logout_rounded, size: 20),
                label: const Text('Keluar'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
