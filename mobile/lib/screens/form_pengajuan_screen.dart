import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/jenis_surat_model.dart';
import '../models/pengajuan_model.dart';
import '../providers/jenis_surat_provider.dart';
import '../providers/pengajuan_provider.dart';
import 'riwayat_pengajuan_screen.dart';

class FormPengajuanScreen extends StatefulWidget {
  final JenisSuratModel? initialJenisSurat;

  const FormPengajuanScreen({super.key, this.initialJenisSurat});

  @override
  State<FormPengajuanScreen> createState() => _FormPengajuanScreenState();
}

class _FormPengajuanScreenState extends State<FormPengajuanScreen> {
  final _formKey = GlobalKey<FormState>();
  JenisSuratModel? _selectedJenisSurat;
  PengajuanModel? _createdPengajuan;
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _selectedJenisSurat = widget.initialJenisSurat;

    WidgetsBinding.instance.addPostFrameCallback((_) {
      final jenisProvider = Provider.of<JenisSuratProvider>(context, listen: false);
      if (jenisProvider.daftarJenisSurat.isEmpty) {
        jenisProvider.fetchJenisSurat();
      }
    });
  }

  Future<void> _handleSubmit() async {
    if (_selectedJenisSurat == null) {
      setState(() {
        _errorMessage = 'Silakan pilih jenis surat terlebih dahulu.';
      });
      return;
    }

    setState(() {
      _errorMessage = null;
    });

    final pengajuanProvider = Provider.of<PengajuanProvider>(context, listen: false);
    final result = await pengajuanProvider.submitPengajuan(_selectedJenisSurat!.idJenisSurat);

    if (!mounted) return;

    if (result != null) {
      setState(() {
        _createdPengajuan = result;
      });
    } else {
      setState(() {
        _errorMessage = pengajuanProvider.errorMessage ?? 'Gagal membuat pengajuan surat.';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final pengajuanProvider = Provider.of<PengajuanProvider>(context);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Pengajuan Surat Digital'),
        backgroundColor: Colors.blue,
        foregroundColor: Colors.white,
      ),
      body: SafeArea(
        child: _createdPengajuan != null
            ? _buildSuccessView(context, _createdPengajuan!)
            : _buildFormView(context, pengajuanProvider),
      ),
    );
  }

  Widget _buildFormView(BuildContext context, PengajuanProvider pengajuanProvider) {
    final jenisProvider = Provider.of<JenisSuratProvider>(context);
    final suratAktif = jenisProvider.daftarJenisSurat.where((s) => s.aktif).toList();

    return SingleChildScrollView(
      padding: const EdgeInsets.all(20.0),
      child: Form(
        key: _formKey,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Header Info
            Row(
              children: [
                const Icon(Icons.post_add, size: 32, color: Colors.blue),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Formulir Permohonan Surat',
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      Text(
                        'Pilih jenis surat yang ingin Anda ajukan',
                        style: TextStyle(color: Colors.grey.shade600, fontSize: 13),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 20),

            // Pesan Error jika ada
            if (_errorMessage != null) ...[
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.red.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.red.shade200),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.error_outline, color: Colors.red, size: 20),
                    const SizedBox(width: 10),
                    Expanded(
                      child: Text(
                        _errorMessage!,
                        style: const TextStyle(color: Colors.red, fontSize: 13),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 16),
            ],

            // Dropdown / Selector Jenis Surat
            const Text(
              'Jenis Surat *',
              style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
            ),
            const SizedBox(height: 8),

            if (jenisProvider.isLoading && suratAktif.isEmpty)
              const Center(
                child: Padding(
                  padding: EdgeInsets.symmetric(vertical: 16.0),
                  child: CircularProgressIndicator(),
                ),
              )
            else if (suratAktif.isEmpty)
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.amber.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.amber.shade200),
                ),
                child: const Text(
                  'Tidak ada layanan jenis surat yang aktif saat ini.',
                  style: TextStyle(color: Colors.brown, fontSize: 13),
                ),
              )
            else
              DropdownButtonFormField<int>(
                initialValue: _selectedJenisSurat != null &&
                        suratAktif.any((s) => s.idJenisSurat == _selectedJenisSurat!.idJenisSurat)
                    ? _selectedJenisSurat!.idJenisSurat
                    : null,
                decoration: InputDecoration(
                  border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                  contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
                  hintText: '-- Pilih Jenis Surat --',
                ),
                items: suratAktif.map((surat) {
                  return DropdownMenuItem<int>(
                    value: surat.idJenisSurat,
                    child: Text(surat.namaSurat),
                  );
                }).toList(),
                onChanged: (id) {
                  if (id != null) {
                    setState(() {
                      _selectedJenisSurat = suratAktif.firstWhere((s) => s.idJenisSurat == id);
                      _errorMessage = null;
                    });
                  }
                },
                validator: (val) {
                  if (val == null) {
                    return 'Jenis surat wajib dipilih';
                  }
                  return null;
                },
              ),

            // Rincian Persyaratan Surat Terpilih
            if (_selectedJenisSurat != null) ...[
              const SizedBox(height: 20),
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.blue.shade50,
                  borderRadius: BorderRadius.circular(10),
                  border: Border.all(color: Colors.blue.shade200),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        const Icon(Icons.assignment_outlined, color: Colors.blue, size: 20),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            _selectedJenisSurat!.namaSurat,
                            style: TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 15,
                              color: Colors.blue.shade900,
                            ),
                          ),
                        ),
                      ],
                    ),
                    if (_selectedJenisSurat!.deskripsi != null &&
                        _selectedJenisSurat!.deskripsi!.isNotEmpty) ...[
                      const SizedBox(height: 6),
                      Text(
                        _selectedJenisSurat!.deskripsi!,
                        style: TextStyle(color: Colors.grey.shade700, fontSize: 13),
                      ),
                    ],
                    const Divider(height: 20),
                    const Row(
                      children: [
                        Icon(Icons.checklist, size: 16, color: Colors.blueGrey),
                        SizedBox(width: 6),
                        Text(
                          'Persyaratan yang Harus Dipersiapkan:',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                            color: Colors.blueGrey,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 6),
                    Text(
                      _selectedJenisSurat!.persyaratan,
                      style: const TextStyle(fontSize: 13, height: 1.4),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 16),
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.amber.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.amber.shade200),
                ),
                child: Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Icon(Icons.info_outline, size: 18, color: Colors.amber.shade900),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        'Status awal pengajuan adalah "Menunggu". Anda dapat melampirkan berkas dokumen persyaratan setelah pengajuan dibuat.',
                        style: TextStyle(fontSize: 12, color: Colors.amber.shade900, height: 1.3),
                      ),
                    ),
                  ],
                ),
              ),
            ],

            const SizedBox(height: 28),

            // Tombol Kirim Pengajuan
            ElevatedButton(
              onPressed: pengajuanProvider.isSubmitting ? null : _handleSubmit,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blue,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(vertical: 14),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
              ),
              child: pengajuanProvider.isSubmitting
                  ? const SizedBox(
                      height: 20,
                      width: 20,
                      child: CircularProgressIndicator(
                        strokeWidth: 2,
                        color: Colors.white,
                      ),
                    )
                  : const Text(
                      'Kirim Pengajuan Surat',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                    ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSuccessView(BuildContext context, PengajuanModel pengajuan) {
    return Padding(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          const Icon(
            Icons.check_circle_outline,
            size: 80,
            color: Colors.green,
          ),
          const SizedBox(height: 16),
          const Text(
            'Pengajuan Berhasil Dibuat!',
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.bold,
              color: Colors.green,
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            'Permohonan surat Anda telah berhasil tercatat dalam sistem administrasi kelurahan.',
            textAlign: TextAlign.center,
            style: TextStyle(color: Colors.grey, fontSize: 14),
          ),
          const SizedBox(height: 24),

          // Ringkasan Pengajuan
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.grey.shade50,
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: Colors.grey.shade300),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                _buildInfoRow('Nomor Pengajuan', '#${pengajuan.idPengajuan}'),
                const Divider(height: 16),
                _buildInfoRow('Jenis Surat', pengajuan.jenisSurat?.namaSurat ?? _selectedJenisSurat?.namaSurat ?? '-'),
                const Divider(height: 16),
                _buildInfoRow('Status Awal', pengajuan.status, isStatus: true),
                const Divider(height: 16),
                _buildInfoRow(
                  'Tanggal Pengajuan',
                  pengajuan.tanggalPengajuan != null
                      ? '${pengajuan.tanggalPengajuan!.day.toString().padLeft(2, '0')}-${pengajuan.tanggalPengajuan!.month.toString().padLeft(2, '0')}-${pengajuan.tanggalPengajuan!.year}'
                      : 'Hari ini',
                ),
              ],
            ),
          ),

          const SizedBox(height: 32),

          ElevatedButton(
            onPressed: () {
              Navigator.of(context).pushReplacement(
                MaterialPageRoute(builder: (_) => const RiwayatPengajuanScreen()),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.blue,
              foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(vertical: 14),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
            ),
            child: const Text('Lihat Riwayat Pengajuan', style: TextStyle(fontWeight: FontWeight.bold)),
          ),
          const SizedBox(height: 10),
          OutlinedButton(
            onPressed: () {
              Navigator.of(context).pop();
            },
            style: OutlinedButton.styleFrom(
              padding: const EdgeInsets.symmetric(vertical: 12),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
            ),
            child: const Text('Kembali ke Beranda'),
          ),
        ],
      ),
    );
  }

  Widget _buildInfoRow(String label, String value, {bool isStatus = false}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: TextStyle(color: Colors.grey.shade700, fontSize: 13)),
        if (isStatus)
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
            decoration: BoxDecoration(
              color: Colors.amber.shade100,
              borderRadius: BorderRadius.circular(6),
              border: Border.all(color: Colors.amber.shade300),
            ),
            child: Text(
              value,
              style: TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 12,
                color: Colors.amber.shade900,
              ),
            ),
          )
        else
          Text(
            value,
            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
          ),
      ],
    );
  }
}
