import 'package:flutter/material.dart';
import '../models/jenis_surat_model.dart';
import '../theme/app_theme.dart';
import '../widgets/layanan_card.dart';
import 'form_pengajuan_screen.dart';

/// Halaman detail jenis surat menampilkan deskripsi, persyaratan berikon centang,
/// dan tombol "Ajukan Surat Ini" yang menempel di bawah layar.
class DetailJenisSuratScreen extends StatelessWidget {
  final JenisSuratModel surat;

  const DetailJenisSuratScreen({
    super.key,
    required this.surat,
  });

  @override
  Widget build(BuildContext context) {
    final style = LayananCard.styleForSurat(surat.namaSurat);
    final syaratLines = surat.persyaratan
        .split(RegExp(r'\r?\n'))
        .map((e) => e.trim())
        .where((e) => e.isNotEmpty)
        .toList();

    return Scaffold(
      appBar: AppBar(
        title: const Text('Detail Layanan Surat'),
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Kartu Ringkasan Layanan
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: AppColors.card,
                  borderRadius: BorderRadius.circular(20),
                  border: Border.all(color: AppColors.border),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Container(
                      width: 56,
                      height: 56,
                      decoration: BoxDecoration(
                        color: style.tint,
                        borderRadius: BorderRadius.circular(18),
                      ),
                      child: Icon(style.icon, color: style.ink, size: 28),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      surat.namaSurat,
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w800,
                        letterSpacing: -0.3,
                        color: AppColors.green,
                      ),
                    ),
                    if (surat.deskripsi != null && surat.deskripsi!.isNotEmpty) ...[
                      const SizedBox(height: 8),
                      Text(
                        surat.deskripsi!,
                        style: const TextStyle(
                          fontSize: 15,
                          height: 1.55,
                          color: AppColors.inkSecondary,
                        ),
                      ),
                    ],
                  ],
                ),
              ),
              const SizedBox(height: 16),

              // Kartu Daftar Persyaratan Berikon Centang
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: AppColors.card,
                  borderRadius: BorderRadius.circular(20),
                  border: Border.all(color: AppColors.border),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'PERSYARATAN DOKUMEN',
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w800,
                        letterSpacing: 1.1,
                        color: AppColors.label,
                      ),
                    ),
                    const SizedBox(height: 14),
                    ...syaratLines.map((line) {
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Container(
                              width: 24,
                              height: 24,
                              decoration: BoxDecoration(
                                color: style.tint,
                                shape: BoxShape.circle,
                              ),
                              child: Icon(
                                Icons.check_rounded,
                                size: 16,
                                color: style.ink,
                              ),
                            ),
                            const SizedBox(width: 12),
                            Expanded(
                              child: Text(
                                line,
                                style: const TextStyle(
                                  fontSize: 15,
                                  height: 1.45,
                                  color: AppColors.ink,
                                ),
                              ),
                            ),
                          ],
                        ),
                      );
                    }),
                  ],
                ),
              ),
              const SizedBox(height: 16),

              // Info singkat format upload
              Container(
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: AppColors.waitBg,
                  borderRadius: BorderRadius.circular(14),
                ),
                child: const Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Icon(Icons.info_rounded, size: 20, color: AppColors.waitFg),
                    SizedBox(width: 10),
                    Expanded(
                      child: Text(
                        'Siapkan dokumen dalam format PDF, JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB per berkas.',
                        style: TextStyle(
                          fontSize: 13,
                          height: 1.45,
                          fontWeight: FontWeight.w600,
                          color: AppColors.waitFg,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.fromLTRB(20, 12, 20, 20),
        decoration: const BoxDecoration(
          color: Colors.white,
          border: Border(top: BorderSide(color: AppColors.border)),
        ),
        child: SafeArea(
          top: false,
          child: ElevatedButton.icon(
            onPressed: () {
              Navigator.of(context).push(
                MaterialPageRoute(
                  builder: (_) => FormPengajuanScreen(initialJenisSurat: surat),
                ),
              );
            },
            icon: const Icon(Icons.arrow_forward_rounded, size: 20),
            label: const Text('Ajukan Surat Ini'),
          ),
        ),
      ),
    );
  }
}
