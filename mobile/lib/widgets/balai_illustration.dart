import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

/// Ilustrasi balai kelurahan bergaya vektor menggunakan CustomPainter
/// yang meniru komposisi SVG pada Login.dc.html (matahari, dua bukit, balai, pohon).
class BalaiIllustration extends StatelessWidget {
  final double height;
  final bool lightSky;

  const BalaiIllustration({
    super.key,
    this.height = 170,
    this.lightSky = false,
  });

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      width: double.infinity,
      height: height,
      child: CustomPaint(
        painter: _BalaiPainter(lightSky: lightSky),
      ),
    );
  }
}

class _BalaiPainter extends CustomPainter {
  final bool lightSky;

  _BalaiPainter({required this.lightSky});

  @override
  void paint(Canvas canvas, Size size) {
    final w = size.width;
    final h = size.height;

    double sx(double x) => (x / 720.0) * w;
    double sy(double y) => (y / 420.0) * h;

    // 1. Matahari kuning (#F2A93B)
    final sunPaint = Paint()..color = AppColors.yellow.withValues(alpha: 0.95);
    canvas.drawCircle(Offset(sx(560), sy(110)), sy(60), sunPaint);

    // 2. Bukit belakang
    final hill1 = Path()
      ..moveTo(0, sy(250))
      ..cubicTo(sx(120), sy(200), sx(240), sy(230), sx(360), sy(240))
      ..cubicTo(sx(480), sy(250), sx(600), sy(200), sx(720), sy(230))
      ..lineTo(w, h)
      ..lineTo(0, h)
      ..close();
    canvas.drawPath(
      hill1,
      Paint()..color = lightSky ? const Color(0xFFA9D8CB) : const Color(0xFF0E6159),
    );

    // 3. Bukit depan
    final hill2 = Path()
      ..moveTo(0, sy(320))
      ..cubicTo(sx(160), sy(280), sx(300), sy(310), sx(460), sy(308))
      ..cubicTo(sx(580), sy(306), sx(660), sy(285), sx(720), sy(292))
      ..lineTo(w, h)
      ..lineTo(0, h)
      ..close();
    canvas.drawPath(
      hill2,
      Paint()..color = lightSky ? const Color(0xFF5FAF9B) : const Color(0xFF137A6F),
    );

    // 4. Tanah dasar
    canvas.drawRect(
      Rect.fromLTRB(0, sy(360), w, h),
      Paint()..color = lightSky ? const Color(0xFF1D7A6A) : const Color(0xFF0A3F3B),
    );

    // 5. Bangunan Balai
    canvas.drawRect(
      Rect.fromLTRB(sx(380), sy(290), sx(560), sy(360)),
      Paint()..color = const Color(0xFFE8F3F0),
    );

    // Atap bawah balai
    final roof1 = Path()
      ..moveTo(sx(365), sy(290))
      ..lineTo(sx(395), sy(262))
      ..lineTo(sx(545), sy(262))
      ..lineTo(sx(575), sy(290))
      ..close();
    canvas.drawPath(roof1, Paint()..color = AppColors.yellow);

    // Atap atas balai
    final roof2 = Path()
      ..moveTo(sx(405), sy(262))
      ..lineTo(sx(432), sy(238))
      ..lineTo(sx(508), sy(238))
      ..lineTo(sx(535), sy(262))
      ..close();
    canvas.drawPath(roof2, Paint()..color = const Color(0xFFF6C36E));

    // Tiang puncak atap
    canvas.drawRect(
      Rect.fromLTRB(sx(446), sy(226), sx(452), sy(240)),
      Paint()..color = AppColors.yellow,
    );

    // Jendela & Pintu balai
    final winPaint = Paint()..color = const Color(0xFFBFE3DB);
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTRB(sx(398), sy(308), sx(428), sy(332)),
        const Radius.circular(3),
      ),
      winPaint,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTRB(sx(512), sy(308), sx(542), sy(332)),
        const Radius.circular(3),
      ),
      winPaint,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTRB(sx(450), sy(318), sx(476), sy(360)),
        const Radius.circular(3),
      ),
      Paint()..color = AppColors.green,
    );

    // 6. Pohon kiri dan kanan
    final trunkPaint = Paint()..color = const Color(0xFF5B3F25);
    final leafPaint = Paint()..color = const Color(0xFF1C9A85);

    canvas.drawRect(Rect.fromLTRB(sx(326), sy(338), sx(332), sy(364)), trunkPaint);
    canvas.drawCircle(Offset(sx(329), sy(326)), sy(22), leafPaint);

    canvas.drawRect(Rect.fromLTRB(sx(597), sy(340), sx(603), sy(364)), trunkPaint);
    canvas.drawCircle(Offset(sx(600), sy(326)), sy(24), leafPaint);
  }

  @override
  bool shouldRepaint(covariant _BalaiPainter oldDelegate) =>
      oldDelegate.lightSky != lightSky;
}
