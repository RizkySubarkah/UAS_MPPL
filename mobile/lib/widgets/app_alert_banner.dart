import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

enum AppAlertType { error, warning, success }

/// Banner notifikasi pesan error/peringatan/sukses sesuai DESIGN.md
class AppAlertBanner extends StatelessWidget {
  final String message;
  final AppAlertType type;

  const AppAlertBanner({
    super.key,
    required this.message,
    this.type = AppAlertType.error,
  });

  @override
  Widget build(BuildContext context) {
    final Color bg;
    final Color fg;
    final IconData icon;

    switch (type) {
      case AppAlertType.error:
        bg = AppColors.errBg;
        fg = AppColors.errFg;
        icon = Icons.cancel_rounded;
        break;
      case AppAlertType.warning:
        bg = AppColors.waitBg;
        fg = AppColors.waitFg;
        icon = Icons.info_rounded;
        break;
      case AppAlertType.success:
        bg = AppColors.okBg;
        fg = AppColors.okFg;
        icon = Icons.check_circle_rounded;
        break;
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, color: fg, size: 20),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              message,
              style: TextStyle(
                color: fg,
                fontSize: 13,
                height: 1.4,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
