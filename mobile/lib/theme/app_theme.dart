import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

/// Token warna resmi Kelurahan Digital mengacu pada docs/DESIGN.md
class AppColors {
  static const Color green = Color(0xFF0B4F4A);
  static const Color greenDark = Color(0xFF072E2B);
  static const Color yellow = Color(0xFFF2A93B);
  static const Color yellowInk = Color(0xFF0B2F2C);

  static const Color ink = Color(0xFF10302D);
  static const Color inkSecondary = Color(0xFF35524F);
  static const Color inkMuted = Color(0xFF4B6662);
  static const Color label = Color(0xFF5C7773);

  static const Color bg = Color(0xFFF4F7F6);
  static const Color card = Color(0xFFFFFFFF);
  static const Color border = Color(0xFFDCE8E4);
  static const Color divider = Color(0xFFE3ECE9);
  static const Color inputBorder = Color(0xFFBFD1CC);
  static const Color tintGreen = Color(0xFFE3F1ED);

  // Warna Status (Latar / Teks)
  static const Color waitBg = Color(0xFFFFF1D6);
  static const Color waitFg = Color(0xFF7A4B00);
  static const Color waitBar = Color(0xFFE5A52B);

  static const Color procBg = Color(0xFFDCEBFF);
  static const Color procFg = Color(0xFF0F3E8A);
  static const Color procBar = Color(0xFF3B7DDD);

  static const Color okBg = Color(0xFFD9F2E3);
  static const Color okFg = Color(0xFF0B5A2E);
  static const Color okBar = Color(0xFF2E9E5B);

  static const Color errBg = Color(0xFFFBE0DE);
  static const Color errFg = Color(0xFF8F1D14);
  static const Color errBorder = Color(0xFFD64545);
}

/// Tema terpusat aplikasi Flutter warga
class AppTheme {
  static ThemeData get lightTheme {
    final baseText = GoogleFonts.plusJakartaSansTextTheme();

    return ThemeData(
      useMaterial3: true,
      scaffoldBackgroundColor: AppColors.bg,
      colorScheme: const ColorScheme.light(
        primary: AppColors.green,
        onPrimary: Colors.white,
        secondary: AppColors.yellow,
        onSecondary: AppColors.yellowInk,
        surface: AppColors.card,
        onSurface: AppColors.ink,
        error: AppColors.errFg,
        onError: Colors.white,
        outline: AppColors.border,
      ),
      textTheme: baseText.copyWith(
        headlineLarge: baseText.headlineLarge?.copyWith(
          fontWeight: FontWeight.w800,
          letterSpacing: -0.5,
          color: AppColors.green,
        ),
        headlineMedium: baseText.headlineMedium?.copyWith(
          fontWeight: FontWeight.w800,
          letterSpacing: -0.4,
          color: AppColors.green,
        ),
        titleLarge: baseText.titleLarge?.copyWith(
          fontWeight: FontWeight.w800,
          letterSpacing: -0.2,
          color: AppColors.green,
        ),
        titleMedium: baseText.titleMedium?.copyWith(
          fontWeight: FontWeight.w700,
          color: AppColors.ink,
        ),
        bodyLarge: baseText.bodyLarge?.copyWith(
          fontSize: 16,
          color: AppColors.ink,
        ),
        bodyMedium: baseText.bodyMedium?.copyWith(
          fontSize: 14,
          color: AppColors.inkSecondary,
        ),
        labelLarge: baseText.labelLarge?.copyWith(
          fontSize: 16,
          fontWeight: FontWeight.w700,
        ),
      ),
      appBarTheme: AppBarTheme(
        backgroundColor: AppColors.green,
        foregroundColor: Colors.white,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleTextStyle: GoogleFonts.plusJakartaSans(
          fontSize: 19,
          fontWeight: FontWeight.w800,
          color: Colors.white,
        ),
      ),
      cardTheme: CardThemeData(
        color: AppColors.card,
        elevation: 0,
        margin: EdgeInsets.zero,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(20),
          side: const BorderSide(color: AppColors.border),
        ),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: AppColors.green,
          foregroundColor: Colors.white,
          disabledBackgroundColor: AppColors.divider,
          disabledForegroundColor: AppColors.inkMuted,
          minimumSize: const Size.fromHeight(54),
          elevation: 0,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(14),
          ),
          textStyle: GoogleFonts.plusJakartaSans(
            fontSize: 16,
            fontWeight: FontWeight.w700,
          ),
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          backgroundColor: Colors.white,
          foregroundColor: AppColors.green,
          minimumSize: const Size.fromHeight(54),
          side: const BorderSide(color: AppColors.green, width: 1.5),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(14),
          ),
          textStyle: GoogleFonts.plusJakartaSans(
            fontSize: 15,
            fontWeight: FontWeight.w700,
          ),
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(
          foregroundColor: AppColors.green,
          minimumSize: const Size(48, 48),
          textStyle: GoogleFonts.plusJakartaSans(
            fontSize: 14,
            fontWeight: FontWeight.w700,
          ),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: Colors.white,
        hintStyle: GoogleFonts.plusJakartaSans(
          fontSize: 15,
          color: AppColors.label,
        ),
        prefixIconColor: AppColors.label,
        suffixIconColor: AppColors.inkSecondary,
        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.inputBorder, width: 1.5),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.inputBorder, width: 1.5),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.green, width: 2),
        ),
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.errBorder, width: 1.5),
        ),
        focusedErrorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.errBorder, width: 2),
        ),
      ),
      navigationBarTheme: NavigationBarThemeData(
        backgroundColor: Colors.white,
        elevation: 0,
        height: 74,
        indicatorColor: AppColors.yellow,
        labelTextStyle: WidgetStateProperty.resolveWith((states) {
          final selected = states.contains(WidgetState.selected);
          return GoogleFonts.plusJakartaSans(
            fontSize: 12,
            fontWeight: selected ? FontWeight.w800 : FontWeight.w600,
            color: selected ? AppColors.yellowInk : AppColors.inkMuted,
          );
        }),
        iconTheme: WidgetStateProperty.resolveWith((states) {
          final selected = states.contains(WidgetState.selected);
          return IconThemeData(
            color: selected ? AppColors.yellowInk : AppColors.inkMuted,
            size: 24,
          );
        }),
      ),
      dividerTheme: const DividerThemeData(
        color: AppColors.divider,
        thickness: 1,
        space: 1,
      ),
    );
  }
}
