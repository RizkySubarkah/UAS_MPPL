import 'package:flutter/material.dart';
import '../models/jenis_surat_model.dart';
import '../theme/app_theme.dart';

/// Kartu jenis layanan surat untuk warga dengan ikon berwarna per jenis surat
class LayananCard extends StatelessWidget {
  final JenisSuratModel surat;
  final VoidCallback onTap;

  const LayananCard({
    super.key,
    required this.surat,
    required this.onTap,
  });

  static ({Color tint, Color ink, IconData icon}) styleForSurat(String namaSurat) {
    final lower = namaSurat.toLowerCase();
    if (lower.contains('domisili')) {
      return (
        tint: AppColors.okBg,
        ink: AppColors.okFg,
        icon: Icons.home_work_rounded,
      );
    }
    if (lower.contains('tidak mampu') || lower.contains('sktm')) {
      return (
        tint: AppColors.waitBg,
        ink: AppColors.waitFg,
        icon: Icons.favorite_rounded,
      );
    }
    if (lower.contains('ktp')) {
      return (
        tint: AppColors.procBg,
        ink: AppColors.procFg,
        icon: Icons.badge_rounded,
      );
    }
    return (
      tint: AppColors.tintGreen,
      ink: AppColors.green,
      icon: Icons.description_rounded,
    );
  }

  @override
  Widget build(BuildContext context) {
    final style = styleForSurat(surat.namaSurat);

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
          child: Row(
            children: [
              Container(
                width: 52,
                height: 52,
                decoration: BoxDecoration(
                  color: style.tint,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Icon(
                  style.icon,
                  color: style.ink,
                  size: 26,
                ),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      surat.namaSurat,
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w800,
                        color: AppColors.green,
                      ),
                    ),
                    if (surat.deskripsi != null && surat.deskripsi!.isNotEmpty) ...[
                      const SizedBox(height: 4),
                      Text(
                        surat.deskripsi!,
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          fontSize: 13,
                          height: 1.4,
                          color: AppColors.inkSecondary,
                        ),
                      ),
                    ],
                  ],
                ),
              ),
              const SizedBox(width: 10),
              Container(
                width: 34,
                height: 34,
                decoration: BoxDecoration(
                  color: AppColors.bg,
                  borderRadius: BorderRadius.circular(10),
                ),
                child: const Icon(
                  Icons.arrow_forward_rounded,
                  size: 18,
                  color: AppColors.green,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
