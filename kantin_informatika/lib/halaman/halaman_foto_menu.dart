import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import '../model/menu.dart';
import '../service/galat_api.dart';
import '../service/layanan_api.dart';

class HalamanFotoMenu extends StatefulWidget {
  const HalamanFotoMenu({super.key});

  @override
  State<HalamanFotoMenu> createState() => _HalamanFotoMenuState();
}

class _HalamanFotoMenuState extends State<HalamanFotoMenu> {
  final _pemilih = ImagePicker();
  XFile? _foto;
  int? _ukuranKb;
  List<Menu> _daftarMenu = [];
  int? _idMenuTerpilih;
  bool _sedangUnggah = false;

  @override
  void initState() {
    super.initState();
    _muatMenu();
  }

  Future<void> _muatMenu() async {
    try {
      final hasil = await LayananApi().ambilMenu();
      if (!mounted) return;
      setState(() {
        _daftarMenu = hasil;
        if (hasil.isNotEmpty) {
          _idMenuTerpilih ??= hasil.first.id;
        }
      });
    } on GagalApi catch (e) {
      debugPrint('Gagal memuat daftar menu: ${e.pesan}');
    }
  }

  Future<void> _ambilFoto(ImageSource sumber) async {
    final foto = await _pemilih.pickImage(
      source: sumber,
      maxWidth: 1024, // perkecil lebar foto
      imageQuality: 70, // kualitas JPEG 0-100
    );
    if (foto == null) return; // pengguna menekan batal
    final ukuran = await foto.length();
    setState(() {
      _foto = foto;
      _ukuranKb = ukuran ~/ 1024;
    });
  }

  Future<void> _unggah() async {
    if (_foto == null || _idMenuTerpilih == null) return;
    setState(() => _sedangUnggah = true);
    try {
      await LayananApi().unggahFoto(_idMenuTerpilih!, _foto!);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Foto menu berhasil diunggah')),
      );
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Gagal mengunggah: $e')),
      );
    } finally {
      if (mounted) setState(() => _sedangUnggah = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Foto Menu')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            Expanded(
              child: _foto == null
                  ? const Center(child: Text('Belum ada foto'))
                  : Image.file(File(_foto!.path), fit: BoxFit.contain),
            ),
            if (_ukuranKb != null) Text('Ukuran: $_ukuranKb KB'),
            const SizedBox(height: 12),
            DropdownButtonFormField<int>(
              initialValue: _idMenuTerpilih,
              decoration: const InputDecoration(
                labelText: 'Pilih Menu',
                border: OutlineInputBorder(),
              ),
              items: _daftarMenu
                  .map(
                    (m) => DropdownMenuItem<int>(
                      value: m.id,
                      child: Text(m.nama),
                    ),
                  )
                  .toList(),
              onChanged: (nilai) => setState(() => _idMenuTerpilih = nilai),
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: FilledButton.icon(
                    onPressed: () => _ambilFoto(ImageSource.camera),
                    icon: const Icon(Icons.photo_camera),
                    label: const Text('Kamera'),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () => _ambilFoto(ImageSource.gallery),
                    icon: const Icon(Icons.photo_library),
                    label: const Text('Galeri'),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            SizedBox(
              width: double.infinity,
              child: FilledButton.icon(
                onPressed: (_foto == null || _idMenuTerpilih == null || _sedangUnggah)
                    ? null
                    : _unggah,
                icon: const Icon(Icons.cloud_upload),
                label: Text(_sedangUnggah ? 'Mengunggah...' : 'Simpan Foto ke Menu'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
