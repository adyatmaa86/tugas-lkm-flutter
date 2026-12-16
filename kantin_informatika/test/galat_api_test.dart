import 'package:flutter_test/flutter_test.dart';
import 'package:kantin_informatika/service/galat_api.dart';

void main() {
  test('GagalValidasi menyimpan pesan baku dan detail kolom', () {
    final galat = GagalValidasi({
      'nama': ['Nama wajib diisi'],
    });

    expect(galat.pesan, 'Periksa kembali isian Anda');
    expect(galat.kolom['nama'], ['Nama wajib diisi']);
  });
}
