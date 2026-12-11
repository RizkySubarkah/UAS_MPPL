import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/dokumen_model.dart';
import '../models/pengajuan_model.dart';
import '../providers/pengajuan_provider.dart';

class DetailPengajuanScreen extends StatefulWidget {
  final int idPengajuan;

  const DetailPengajuanScreen({super.key, required this.idPengajuan});

  @override
  State<DetailPengajuanScreen> createState() => _DetailPengajuanScreenState();
}

class _DetailPengajuanScreenState extends State<DetailPengajuanScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _loadDetail();
    });
  }

  void _loadDetail() {
    Provider.of<PengajuanProvider>(context, listen: false)
        .fetchDetailPengajuan(widget.idPengajuan);
  }

  String _formatTanggalIndonesia(DateTime? dt) {
    if (dt == null) return '-';
    const namaBulan = [
      '',
      'Januari',
      'Februari',
      'Maret',
      'April',
      'Mei',
      'Juni',
      'Juli',
      'Agustus',
      'September',
      'Oktober',
      'November',
      'Desember',
    ];
    final bulan = (dt.month >= 1 && dt.month <= 12) ? namaBulan[dt.month] : dt.month.toString();
    final jam = dt.hour.toString().padLeft(2, '0');
    final menit = dt.minute.toString().padLeft(2, '0');
    return '${dt.day} $bulan ${dt.year}, $jam:$menit WIB';
  }

  Color _getStatusTextColor(String status) {
    switch (status.toLowerCase()) {
      case 'menunggu':
        return Colors.amber.shade900;
      case 'diproses':
        return Colors.blue.shade900;
      case 'disetujui':
        return Colors.green.shade900;
      case 'ditolak':
        return Colors.red.shade900;
      default:
        return Colors.grey.shade900;
    }
  }

  Color _getStatusBgColor(String status) {
    switch (status.toLowerCase()) {
      case 'menunggu':
        return Colors.amber.shade50;
      case 'diproses':
        return Colors.blue.shade50;
      case 'disetujui':
        return Colors.green.shade50;
      case 'ditolak':
        return Colors.red.shade50;
      default:
        return Colors.grey.shade100;
    }
  }

  Color _getStatusBorderColor(String status) {
    switch (status.toLowerCase()) {
      case 'menunggu':
        return Colors.amber.shade300;
      case 'diproses':
        return Colors.blue.shade300;
      case 'disetujui':
        return Colors.green.shade300;
      case 'ditolak':
        return Colors.red.shade300;
      default:
        return Colors.grey.shade300;
    }
  }

  IconData _getStatusIcon(String status) {
    switch (status.toLowerCase()) {
      case 'menunggu':
        return Icons.hourglass_empty;
      case 'diproses':
        return Icons.sync;
      case 'disetujui':
        return Icons.check_circle_outline;
      case 'ditolak':
        return Icons.cancel_outlined;
      default:
        return Icons.info_outline;
    }
  }

  Future<void> _showUploadModal(BuildContext context, PengajuanModel pengajuan) async {
    final formKey = GlobalKey<FormState>();
    final namaDokumenController = TextEditingController();
    PlatformFile? pickedFile;
    int? pickedFileSize;
    List<int>? pickedFileBytes;
    String? localError;

    await showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (modalContext, setModalState) {
            final provider = Provider.of<PengajuanProvider>(modalContext);

            return Padding(
              padding: EdgeInsets.only(
                left: 20.0,
                right: 20.0,
                top: 20.0,
                bottom: MediaQuery.of(modalContext).viewInsets.bottom + 20.0,
              ),
              child: Form(
                key: formKey,
                child: SingleChildScrollView(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      // Header Modal
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Row(
                            children: [
                              Icon(Icons.upload_file, color: Colors.blue),
                              SizedBox(width: 8),
                              Text(
                                'Unggah Dokumen',
                                style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ],
                          ),
                          IconButton(
                            icon: const Icon(Icons.close),
                            onPressed: () => Navigator.of(modalContext).pop(),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(
                        'Lampirkan berkas persyaratan untuk pengajuan #${pengajuan.idPengajuan} (maks. 5 dokumen, maks. 2 MB per file).',
                        style: TextStyle(color: Colors.grey.shade600, fontSize: 13),
                      ),
                      const SizedBox(height: 16),

                      // Pesan Error jika ada
                      if (localError != null) ...[
                        Container(
                          padding: const EdgeInsets.all(10),
                          decoration: BoxDecoration(
                            color: Colors.red.shade50,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: Colors.red.shade200),
                          ),
                          child: Row(
                            children: [
                              const Icon(Icons.error_outline, color: Colors.red, size: 18),
                              const SizedBox(width: 8),
                              Expanded(
                                child: Text(
                                  localError!,
                                  style: const TextStyle(color: Colors.red, fontSize: 13),
                                ),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 14),
                      ],

                      // Field Nama Dokumen / Label
                      const Text(
                        'Nama / Label Dokumen *',
                        style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
                      ),
                      const SizedBox(height: 6),
                      TextFormField(
                        controller: namaDokumenController,
                        decoration: InputDecoration(
                          hintText: 'Contoh: Foto KTP Asli / Kartu Keluarga',
                          border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                          contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                        ),
                        validator: (val) {
                          if (val == null || val.trim().isEmpty) {
                            return 'Nama dokumen wajib diisi';
                          }
                          if (val.trim().length > 150) {
                            return 'Nama dokumen maksimal 150 karakter';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 16),

                      // Field Pemilihan File Berkas
                      const Text(
                        'Pilih File Dokumen (PDF, JPG, JPEG, PNG maks 2 MB) *',
                        style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
                      ),
                      const SizedBox(height: 6),

                      if (pickedFile == null)
                        OutlinedButton.icon(
                          onPressed: () async {
                            try {
                              final file = await FilePicker.pickFile(
                                type: FileType.custom,
                                allowedExtensions: ['pdf', 'jpg', 'jpeg', 'png'],
                              );

                              if (file != null) {
                                final ext = file.extension?.toLowerCase();
                                const validExt = ['pdf', 'jpg', 'jpeg', 'png'];

                                if (ext == null || !validExt.contains(ext)) {
                                  setModalState(() {
                                    localError = 'Format file tidak didukung. Hanya PDF, JPG, JPEG, dan PNG.';
                                  });
                                  return;
                                }

                                final size = (await file.length()) ?? file.lengthSync() ?? 0;
                                if (size > 2 * 1024 * 1024) {
                                  setModalState(() {
                                    localError = 'Ukuran file melebihi batas maksimal 2 MB.';
                                  });
                                  return;
                                }

                                final bytes = await file.readAsBytes();

                                setModalState(() {
                                  pickedFile = file;
                                  pickedFileSize = size;
                                  pickedFileBytes = bytes;
                                  localError = null;
                                  // Beri saran nama dokumen jika masih kosong
                                  if (namaDokumenController.text.trim().isEmpty) {
                                    namaDokumenController.text = file.name;
                                  }
                                });
                              }
                            } catch (e) {
                              setModalState(() {
                                localError = 'Gagal memilih file: $e';
                              });
                            }
                          },
                          icon: const Icon(Icons.attach_file),
                          label: const Text('Pilih Berkas dari Perangkat'),
                          style: OutlinedButton.styleFrom(
                            padding: const EdgeInsets.symmetric(vertical: 14),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                          ),
                        )
                      else
                        Container(
                          padding: const EdgeInsets.all(12),
                          decoration: BoxDecoration(
                            color: Colors.blue.shade50,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: Colors.blue.shade200),
                          ),
                          child: Row(
                            children: [
                              Icon(
                                pickedFile!.extension?.toLowerCase() == 'pdf'
                                    ? Icons.picture_as_pdf
                                    : Icons.image,
                                color: Colors.blue.shade800,
                                size: 28,
                              ),
                              const SizedBox(width: 12),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      pickedFile!.name,
                                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                    const SizedBox(height: 2),
                                    Text(
                                      '${((pickedFileSize ?? 0) / 1024).toStringAsFixed(1)} KB',
                                      style: TextStyle(color: Colors.grey.shade600, fontSize: 12),
                                    ),
                                  ],
                                ),
                              ),
                              IconButton(
                                icon: const Icon(Icons.cancel, color: Colors.grey),
                                tooltip: 'Hapus berkas terpilih',
                                onPressed: () {
                                  setModalState(() {
                                    pickedFile = null;
                                    pickedFileSize = null;
                                    pickedFileBytes = null;
                                  });
                                },
                              ),
                            ],
                          ),
                        ),

                      const SizedBox(height: 24),

                      // Tombol Eksekusi Upload
                      ElevatedButton(
                        onPressed: provider.isUploadingDokumen
                            ? null
                            : () async {
                                if (!formKey.currentState!.validate()) {
                                  return;
                                }

                                if (pickedFile == null) {
                                  setModalState(() {
                                    localError = 'Silakan pilih file dokumen terlebih dahulu.';
                                  });
                                  return;
                                }

                                setModalState(() {
                                  localError = null;
                                });

                                final uploaded = await provider.uploadDokumen(
                                  idPengajuan: pengajuan.idPengajuan,
                                  namaDokumen: namaDokumenController.text.trim(),
                                  filePath: pickedFile!.path,
                                  fileBytes: pickedFileBytes,
                                  filename: pickedFile!.name,
                                );

                                if (uploaded != null) {
                                  if (modalContext.mounted) {
                                    Navigator.of(modalContext).pop();
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text('Dokumen "${uploaded.namaDokumen}" berhasil diunggah.'),
                                        backgroundColor: Colors.green,
                                      ),
                                    );
                                  }
                                } else {
                                  setModalState(() {
                                    localError = provider.errorMessage ?? 'Gagal mengunggah dokumen.';
                                  });
                                }
                              },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.blue,
                          foregroundColor: Colors.white,
                          padding: const EdgeInsets.symmetric(vertical: 14),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                        ),
                        child: provider.isUploadingDokumen
                            ? const SizedBox(
                                height: 20,
                                width: 20,
                                child: CircularProgressIndicator(
                                  strokeWidth: 2,
                                  color: Colors.white,
                                ),
                              )
                            : const Text(
                                'Unggah Dokumen',
                                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                              ),
                      ),
                    ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Detail Pengajuan #${widget.idPengajuan}'),
        backgroundColor: Colors.blue,
        foregroundColor: Colors.white,
      ),
      body: Consumer<PengajuanProvider>(
        builder: (context, provider, child) {
          if (provider.isLoading && provider.selectedPengajuan == null) {
            return const Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  CircularProgressIndicator(),
                  SizedBox(height: 16),
                  Text('Memuat rincian pengajuan...'),
                ],
              ),
            );
          }

          if (provider.errorMessage != null && provider.selectedPengajuan == null) {
            return Center(
              child: Padding(
                padding: const EdgeInsets.all(24.0),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Icon(Icons.error_outline, size: 48, color: Colors.red),
                    const SizedBox(height: 16),
                    Text(
                      provider.errorMessage!,
                      textAlign: TextAlign.center,
                      style: const TextStyle(color: Colors.red, fontSize: 14),
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton.icon(
                      onPressed: _loadDetail,
                      icon: const Icon(Icons.refresh),
                      label: const Text('Coba Lagi'),
                    ),
                  ],
                ),
              ),
            );
          }

          final pengajuan = provider.selectedPengajuan;
          if (pengajuan == null) {
            return const Center(
              child: Text('Data pengajuan tidak ditemukan.'),
            );
          }

          return RefreshIndicator(
            onRefresh: () async => _loadDetail(),
            child: SingleChildScrollView(
              physics: const AlwaysScrollableScrollPhysics(),
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // 1. Kartu Status & Info Permohonan
                  _buildStatusCard(pengajuan),
                  const SizedBox(height: 16),

                  // 2. Kartu Rincian Jenis Surat
                  _buildJenisSuratCard(pengajuan),
                  const SizedBox(height: 16),

                  // 3. Kartu Daftar Dokumen Terlampir & Aksi Upload
                  _buildDokumenSection(context, pengajuan),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildStatusCard(PengajuanModel pengajuan) {
    final statusColor = _getStatusTextColor(pengajuan.status);
    final statusBg = _getStatusBgColor(pengajuan.status);
    final statusBorder = _getStatusBorderColor(pengajuan.status);
    final statusIcon = _getStatusIcon(pengajuan.status);

    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Pengajuan #${pengajuan.idPengajuan}',
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(
                    color: statusBg,
                    borderRadius: BorderRadius.circular(6),
                    border: Border.all(color: statusBorder),
                  ),
                  child: Row(
                    children: [
                      Icon(statusIcon, size: 14, color: statusColor),
                      const SizedBox(width: 4),
                      Text(
                        pengajuan.status,
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 12,
                          color: statusColor,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const Divider(height: 20),
            Row(
              children: [
                const Icon(Icons.calendar_today_outlined, size: 15, color: Colors.grey),
                const SizedBox(width: 6),
                Text(
                  'Tanggal Pengajuan: ${_formatTanggalIndonesia(pengajuan.tanggalPengajuan)}',
                  style: TextStyle(color: Colors.grey.shade700, fontSize: 13),
                ),
              ],
            ),

            // Catatan Petugas Kelurahan
            if (pengajuan.catatan != null && pengajuan.catatan!.isNotEmpty) ...[
              const SizedBox(height: 14),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: pengajuan.isDitolak ? Colors.red.shade50 : Colors.blue.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(
                    color: pengajuan.isDitolak ? Colors.red.shade200 : Colors.blue.shade200,
                  ),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Icon(
                          pengajuan.isDitolak ? Icons.cancel_outlined : Icons.info_outline,
                          size: 16,
                          color: pengajuan.isDitolak ? Colors.red : Colors.blue.shade800,
                        ),
                        const SizedBox(width: 6),
                        Text(
                          'Catatan Petugas Kelurahan:',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                            color: pengajuan.isDitolak ? Colors.red.shade900 : Colors.blue.shade900,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 6),
                    Text(
                      pengajuan.catatan!,
                      style: TextStyle(
                        fontSize: 13,
                        color: pengajuan.isDitolak ? Colors.red.shade900 : Colors.blue.shade900,
                        fontStyle: FontStyle.italic,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildJenisSuratCard(PengajuanModel pengajuan) {
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                const Icon(Icons.description, color: Colors.blue, size: 22),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    pengajuan.jenisSurat?.namaSurat ?? 'Surat Permohonan',
                    style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                  ),
                ),
              ],
            ),
            if (pengajuan.jenisSurat?.deskripsi != null &&
                pengajuan.jenisSurat!.deskripsi!.isNotEmpty) ...[
              const SizedBox(height: 6),
              Text(
                pengajuan.jenisSurat!.deskripsi!,
                style: TextStyle(color: Colors.grey.shade700, fontSize: 13),
              ),
            ],
            const Divider(height: 20),
            const Text(
              'Persyaratan yang Diperlukan:',
              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: Colors.blueGrey),
            ),
            const SizedBox(height: 6),
            Text(
              pengajuan.jenisSurat?.persyaratan ?? 'Belum ada data persyaratan.',
              style: const TextStyle(fontSize: 13, height: 1.4),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDokumenSection(BuildContext context, PengajuanModel pengajuan) {
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header Dokumen
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Row(
                  children: [
                    const Icon(Icons.folder_shared_outlined, color: Colors.blueGrey),
                    const SizedBox(width: 8),
                    const Text(
                      'Dokumen Persyaratan',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                    ),
                  ],
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                  decoration: BoxDecoration(
                    color: Colors.grey.shade200,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    '${pengajuan.dokumen.length}/5',
                    style: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),

            // Daftar Berkas Terlampir
            if (pengajuan.dokumen.isEmpty)
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.grey.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.grey.shade200),
                ),
                child: const Column(
                  children: [
                    Icon(Icons.upload_file, color: Colors.grey, size: 36),
                    SizedBox(height: 8),
                    Text(
                      'Belum ada dokumen yang diunggah.',
                      style: TextStyle(color: Colors.grey, fontSize: 13),
                    ),
                  ],
                ),
              )
            else
              ListView.separated(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                itemCount: pengajuan.dokumen.length,
                separatorBuilder: (context, index) => const SizedBox(height: 8),
                itemBuilder: (context, index) {
                  final dokumen = pengajuan.dokumen[index];
                  return _buildDokumenItem(dokumen, index + 1);
                },
              ),

            const SizedBox(height: 16),

            // Aksi / Info Upload Dokumen
            if (pengajuan.canUploadDokumen) ...[
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  onPressed: () {
                    _showUploadModal(context, pengajuan);
                  },
                  icon: const Icon(Icons.upload_file),
                  label: Text('Unggah Dokumen (${pengajuan.dokumen.length}/5)'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.blue,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                ),
              ),
            ] else if (pengajuan.isFinal) ...[
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: pengajuan.isDisetujui ? Colors.green.shade50 : Colors.red.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(
                    color: pengajuan.isDisetujui ? Colors.green.shade200 : Colors.red.shade200,
                  ),
                ),
                child: Row(
                  children: [
                    Icon(
                      pengajuan.isDisetujui ? Icons.check_circle : Icons.lock_outline,
                      color: pengajuan.isDisetujui ? Colors.green : Colors.red,
                      size: 20,
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        pengajuan.isDisetujui
                            ? 'Pengajuan telah disetujui. Unggah dokumen telah ditutup.'
                            : 'Pengajuan telah ditolak. Dokumen tidak dapat diubah lagi.',
                        style: TextStyle(
                          fontSize: 12,
                          color: pengajuan.isDisetujui ? Colors.green.shade900 : Colors.red.shade900,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ] else if (pengajuan.dokumen.length >= 5) ...[
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.amber.shade50,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.amber.shade200),
                ),
                child: const Row(
                  children: [
                    Icon(Icons.info_outline, color: Colors.brown, size: 20),
                    SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        'Batas maksimal 5 dokumen telah terpenuhi untuk pengajuan ini.',
                        style: TextStyle(fontSize: 12, color: Colors.brown),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildDokumenItem(DokumenModel dokumen, int urutan) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
      decoration: BoxDecoration(
        color: Colors.grey.shade50,
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: Colors.grey.shade200),
      ),
      child: Row(
        children: [
          CircleAvatar(
            radius: 14,
            backgroundColor: Colors.blue.shade100,
            child: Text(
              '$urutan',
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.bold,
                color: Colors.blue.shade900,
              ),
            ),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  dokumen.namaDokumen,
                  style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
                ),
                if (dokumen.createdAt != null) ...[
                  const SizedBox(height: 2),
                  Text(
                    'Diunggah: ${_formatTanggalIndonesia(dokumen.createdAt)}',
                    style: TextStyle(color: Colors.grey.shade600, fontSize: 11),
                  ),
                ],
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
            decoration: BoxDecoration(
              color: Colors.green.shade50,
              borderRadius: BorderRadius.circular(4),
              border: Border.all(color: Colors.green.shade200),
            ),
            child: const Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(Icons.check, size: 12, color: Colors.green),
                SizedBox(width: 2),
                Text(
                  'Tersimpan',
                  style: TextStyle(color: Colors.green, fontSize: 10, fontWeight: FontWeight.bold),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
