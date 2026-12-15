import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kantin_informatika/model/menu.dart';
import 'package:kantin_informatika/main.dart';

final menuContoh = Menu.fromJson({
  'id': 1,
  'nama': 'Nasi Goreng',
  'harga': 15000,
  'kategori': 'makanan',
  'tersedia': true,
  'catatan': null,
});

final menuHabis = Menu.fromJson({
  'id': 2,
  'nama': 'Es Teh',
  'harga': 4000,
  'kategori': 'minuman',
  'tersedia': false,
  'catatan': null,
});

void main() {
  testWidgets('KartuMenu menampilkan nama dan harga', (tester) async {
    await tester.pumpWidget(MaterialApp(
      home: Scaffold(body: KartuMenu(menu: menuContoh)),
    ));

    expect(find.text('Nasi Goreng'), findsOneWidget);
    expect(find.textContaining('15.000'), findsOneWidget);
  });

  testWidgets('KartuMenu menampilkan tanda habis saat menu tidak tersedia', (tester) async {
    await tester.pumpWidget(MaterialApp(
      home: Scaffold(body: KartuMenu(menu: menuHabis)),
    ));

    expect(find.text('habis'), findsOneWidget);
  });
}
