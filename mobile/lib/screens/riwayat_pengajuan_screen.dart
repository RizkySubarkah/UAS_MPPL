import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/pengajuan_model.dart';
import '../providers/pengajuan_provider.dart';
import '../theme/app_theme.dart';
import '../widgets/empty_state_view.dart';
import '../widgets/error_state_view.dart';
import '../widgets/status_badge.dart';
import 'detail_pengajuan_screen.dart';

/// Konten daftar pengajuan warga yang bisa dipakai di tab Pengajuan maupun layar RiwayatPengajuanScreen
class PengajuanListBody extends StatefulWidget {
  final VoidCallback? onGoToServices;

  const PengajuanListBody({super.key, this.onGoToServices});

  @override
  State<PengajuanListBody> createState() => _PengajuanListBodyState();
}

class _PengajuanListBodyState extends State<PengajuanListBody> {
  static const List<String> _statusFilters = [
    'Semua',
    'Menunggu',
    'Diproses',
    'Disetujui',
    'Ditolak',
  ];

  String _selectedFilter = 'Semua';

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;
      final provider = Provider.of<PengajuanProvider>(context, listen: false);
      // Langsung tarik data terbaru dari API, jangan pakai data cache (isNotEmpty) lama
      provider.fetchDaftarPengajuan();
    });
  }

  String _formatTanggalIndonesia(DateTime? dt) {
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
    final bulan = (dt.month >= 1 && dt.month <= 12)
        ? namaBulan[dt.month]
        : dt.month.toString();
    final jam = dt.hour.toString().padLeft(2, '0');
    final menit = dt.minute.toString().padLeft(2, '0');
    return '${dt.day} $bulan ${dt.year}, $jam:$menit';
  }

  @override
  Widget build(BuildContext context) {
    return Consumer<PengajuanProvider>(
      builder: (context, provider, child) {
        // Filter daftar di sisi aplikasi berdasarkan chip terpilih
        final filteredList = provider.daftarPengajuan.where((item) {
          if (_selectedFilter == 'Semua') return true;
          return item.status.toLowerCase() == _selectedFilter.toLowerCase();
        }).toList();

        return Column(
          children: [
            // Chip Filter Horizontal
            Container(
              color: Colors.white,
              width: double.infinity,
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              child: SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  children: _statusFilters.map((filter) {
                    final selected = _selectedFilter == filter;
                    return Padding(
                      padding: const EdgeInsets.only(right: 8),
                      child: ChoiceChip(
                        label: Text(filter),
                        selected: selected,
                        showCheckmark: false,
                        onSelected: (_) {
                          setState(() {
                            _selectedFilter = filter;
                          });
                        },
                        selectedColor: AppColors.green,
                        backgroundColor: AppColors.bg,
                        side: BorderSide(
                          color: selected ? AppColors.green : AppColors.border,
                        ),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(999),
                        ),
                        labelStyle: TextStyle(
                          color: selected
                              ? Colors.white
                              : AppColors.inkSecondary,
                          fontWeight: FontWeight.w700,
                          fontSize: 13,
                        ),
                      ),
                    );
                  }).toList(),
                ),
              ),
            ),
            const Divider(height: 1),
            if (provider.isLoading)
              const LinearProgressIndicator(
                minHeight: 2,
                color: AppColors.yellow,
                backgroundColor: AppColors.divider,
              ),

            Expanded(child: _buildListArea(context, provider, filteredList)),
          ],
        );
      },
    );
  }

  Widget _buildListArea(
    BuildContext context,
    PengajuanProvider provider,
    List<PengajuanModel> filteredList,
  ) {
    if (provider.isLoading && provider.daftarPengajuan.isEmpty) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              CircularProgressIndicator(color: AppColors.green),
              SizedBox(height: 14),
              Text(
                'Memuat pengajuan Anda...',
                style: TextStyle(color: AppColors.inkMuted),
              ),
            ],
          ),
        ),
      );
    }

    if (provider.errorMessage != null && provider.daftarPengajuan.isEmpty) {
      return Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: ErrorStateView(
            message: provider.errorMessage!,
            onRetry: () => provider.fetchDaftarPengajuan(),
          ),
        ),
      );
    }

    if (filteredList.isEmpty) {
      return RefreshIndicator(
        color: AppColors.green,
        onRefresh: () => provider.fetchDaftarPengajuan(),
        child: ListView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(20),
          children: [
            const SizedBox(height: 24),
            EmptyStateView(
              showIllustration: true,
              message: _selectedFilter == 'Semua'
                  ? 'Belum ada pengajuan surat'
                  : 'Tidak ada pengajuan berstatus "$_selectedFilter"',
              subMessage: _selectedFilter == 'Semua'
                  ? 'Pilih layanan surat di Beranda untuk mulai mengajukan permohonan.'
                  : 'Coba pilih filter status lain atau tarik untuk menyegarkan.',
              actionLabel: widget.onGoToServices != null
                  ? 'Lihat layanan'
                  : null,
              onAction: widget.onGoToServices,
            ),
          ],
        ),
      );
    }

    return RefreshIndicator(
      color: AppColors.green,
      onRefresh: () => provider.fetchDaftarPengajuan(),
      child: ListView.separated(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(20),
        itemCount: filteredList.length,
        separatorBuilder: (context, index) => const SizedBox(height: 12),
        itemBuilder: (context, index) {
          final pengajuan = filteredList[index];
          return _PengajuanCard(
            pengajuan: pengajuan,
            tanggalText: _formatTanggalIndonesia(pengajuan.tanggalPengajuan),
            onTap: () {
              Navigator.of(context).push(
                MaterialPageRoute(
                  builder: (_) =>
                      DetailPengajuanScreen(idPengajuan: pengajuan.idPengajuan),
                ),
              );
            },
          );
        },
      ),
    );
  }
}

class _PengajuanCard extends StatelessWidget {
  final PengajuanModel pengajuan;
  final String tanggalText;
  final VoidCallback onTap;

  const _PengajuanCard({
    required this.pengajuan,
    required this.tanggalText,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final namaSurat =
        pengajuan.jenisSurat?.namaSurat ??
        'Jenis Surat #${pengajuan.idJenisSurat}';

    return Material(
      color: AppColors.card,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
        side: const BorderSide(color: AppColors.border),
      ),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(20),
        child: Padding(
          padding: const EdgeInsets.all(18),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          '#${pengajuan.idPengajuan}',
                          style: const TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w800,
                            color: AppColors.label,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          namaSurat,
                          style: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w800,
                            color: AppColors.green,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 10),
                  StatusBadge(status: pengajuan.status),
                ],
              ),
              const SizedBox(height: 12),
              Row(
                children: [
                  const Icon(
                    Icons.calendar_today_rounded,
                    size: 15,
                    color: AppColors.label,
                  ),
                  const SizedBox(width: 6),
                  Expanded(
                    child: Text(
                      'Diajukan $tanggalText',
                      style: const TextStyle(
                        fontSize: 13,
                        color: AppColors.inkMuted,
                      ),
                    ),
                  ),
                  const Text(
                    'Lihat Detail',
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                      color: AppColors.green,
                    ),
                  ),
                  const SizedBox(width: 4),
                  const Icon(
                    Icons.arrow_forward_rounded,
                    size: 16,
                    color: AppColors.green,
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}

/// Layar terpisah Riwayat Pengajuan (untuk navigasi langsung dari luar tab)
class RiwayatPengajuanScreen extends StatelessWidget {
  const RiwayatPengajuanScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Pengajuan Saya')),
      body: SafeArea(
        child: PengajuanListBody(
          onGoToServices: () => Navigator.of(context).pop(),
        ),
      ),
    );
  }
}
