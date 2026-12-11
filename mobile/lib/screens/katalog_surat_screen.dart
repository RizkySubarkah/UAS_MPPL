import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/jenis_surat_provider.dart';
import '../theme/app_theme.dart';
import '../widgets/empty_state_view.dart';
import '../widgets/error_state_view.dart';
import '../widgets/layanan_card.dart';
import 'detail_jenis_surat_screen.dart';

class KatalogSuratScreen extends StatefulWidget {
  const KatalogSuratScreen({super.key});

  @override
  State<KatalogSuratScreen> createState() => _KatalogSuratScreenState();
}

class _KatalogSuratScreenState extends State<KatalogSuratScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;
      Provider.of<JenisSuratProvider>(context, listen: false).fetchJenisSurat();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Katalog Layanan Surat'),
      ),
      body: Consumer<JenisSuratProvider>(
        builder: (context, provider, child) {
          if (provider.isLoading && provider.daftarJenisSurat.isEmpty) {
            return const Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  CircularProgressIndicator(color: AppColors.green),
                  SizedBox(height: 16),
                  Text('Memuat daftar jenis surat...'),
                ],
              ),
            );
          }

          if (provider.errorMessage != null && provider.daftarJenisSurat.isEmpty) {
            return Center(
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(20),
                child: ErrorStateView(
                  message: provider.errorMessage!,
                  onRetry: () => provider.fetchJenisSurat(),
                ),
              ),
            );
          }

          final suratAktif = provider.daftarJenisSurat.where((s) => s.aktif).toList();

          if (suratAktif.isEmpty) {
            return RefreshIndicator(
              color: AppColors.green,
              onRefresh: () => provider.fetchJenisSurat(),
              child: ListView(
                physics: const AlwaysScrollableScrollPhysics(),
                padding: const EdgeInsets.all(20),
                children: const [
                  SizedBox(height: 40),
                  EmptyStateView(
                    showIllustration: true,
                    message: 'Belum ada jenis surat yang tersedia saat ini.',
                    subMessage: 'Silakan tarik layar untuk memuat ulang daftar layanan.',
                  ),
                ],
              ),
            );
          }

          return RefreshIndicator(
            color: AppColors.green,
            onRefresh: () => provider.fetchJenisSurat(),
            child: ListView.separated(
              padding: const EdgeInsets.all(20),
              itemCount: suratAktif.length,
              separatorBuilder: (context, index) => const SizedBox(height: 12),
              itemBuilder: (context, index) {
                final surat = suratAktif[index];
                return LayananCard(
                  surat: surat,
                  onTap: () {
                    Navigator.of(context).push(
                      MaterialPageRoute(
                        builder: (_) => DetailJenisSuratScreen(surat: surat),
                      ),
                    );
                  },
                );
              },
            ),
          );
        },
      ),
    );
  }
}
