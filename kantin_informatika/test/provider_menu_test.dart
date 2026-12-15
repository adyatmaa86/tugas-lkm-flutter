import 'package:flutter_test/flutter_test.dart';
import 'package:kantin_informatika/model/hasil_menu.dart';
import 'package:kantin_informatika/model/menu.dart';
import 'package:kantin_informatika/provider/provider_menu.dart';
import 'package:kantin_informatika/repository/repo_menu.dart';

Menu buatMenu(int id, String nama) => Menu.fromJson({
      'id': id,
      'nama': nama,
      'harga': 15000,
      'kategori': 'makanan',
      'tersedia': true,
      'catatan': null,
    });

class RepositoriMenuPalsu implements RepositoriMenu {
  RepositoriMenuPalsu({this.serverGagal = false});
  final bool serverGagal;

  @override
  Future<HasilMenu> ambilMenu() async {
    if (serverGagal) {
      return HasilMenu(
        daftar: [buatMenu(2, 'Soto Ayam')],
        dariCache: true,
        diperbaruiPada: DateTime(2026, 12, 9, 10, 35),
      );
    }
    return HasilMenu(
      daftar: [buatMenu(1, 'Nasi Goreng')],
      dariCache: false,
      diperbaruiPada: DateTime(2026, 12, 9, 10, 35),
    );
  }

  @override
  Stream<HasilMenu> pantauMenu() async* {
    yield await ambilMenu();
  }
}

void main() {
  test('server berhasil: menu terbaru yang tampil', () async {
    final prov = ProviderMenu(repositori: RepositoriMenuPalsu());
    await prov.muat();
    expect(prov.daftar.single.nama, 'Nasi Goreng');
    expect(prov.dariCache, isFalse);
  });

  test('server gagal: salinan tetap tampil', () async {
    final prov = ProviderMenu(repositori: RepositoriMenuPalsu(serverGagal: true));
    await prov.muat();
    expect(prov.daftar.single.nama, 'Soto Ayam');
    expect(prov.dariCache, isTrue);
  });
}
