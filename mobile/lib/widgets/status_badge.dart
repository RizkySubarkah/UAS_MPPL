import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

/// Lencana status pengajuan yang selalu menampilkan warna + ikon + teks
class StatusBadge extends StatelessWidget {
  final String status;
  final bool large;

  const StatusBadge({
    super.key,
    required this.status,
    this.large = false,
  });

  static StatusVisualConfig configFor(String status) {
    switch (status.toLowerCase()) {
      case 'menunggu':
        return const StatusVisualConfig(
          label: 'Menunggu',
          background: AppColors.waitBg,
          foreground: AppColors.waitFg,
          icon: Icons.schedule_rounded,
        );
      case 'diproses':
        return const StatusVisualConfig(
          label: 'Diproses',
          background: AppColors.procBg,
          foreground: AppColors.procFg,
          icon: Icons.autorenew_rounded,
        );
      case 'disetujui':
        return const StatusVisualConfig(
          label: 'Disetujui',
          background: AppColors.okBg,
          foreground: AppColors.okFg,
          icon: Icons.check_circle_rounded,
        );
      case 'ditolak':
        return const StatusVisualConfig(
          label: 'Ditolak',
          background: AppColors.errBg,
          foreground: AppColors.errFg,
          icon: Icons.cancel_rounded,
        );
      default:
        return StatusVisualConfig(
          label: status,
          background: AppColors.divider,
          foreground: AppColors.inkMuted,
          icon: Icons.info_rounded,
        );
    }
  }

  @override
  Widget build(BuildContext context) {
    final config = configFor(status);

    return Container(
      padding: EdgeInsets.symmetric(
        horizontal: large ? 14 : 10,
        vertical: large ? 8 : 5,
      ),
      decoration: BoxDecoration(
        color: config.background,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(
            config.icon,
            size: large ? 18 : 15,
            color: config.foreground,
          ),
          SizedBox(width: large ? 8 : 6),
          Text(
            config.label,
            style: TextStyle(
              color: config.foreground,
              fontSize: large ? 14 : 12,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }
}

class StatusVisualConfig {
  final String label;
  final Color background;
  final Color foreground;
  final IconData icon;

  const StatusVisualConfig({
    required this.label,
    required this.background,
    required this.foreground,
    required this.icon,
  });
}
