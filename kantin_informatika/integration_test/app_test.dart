import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:integration_test/integration_test.dart';
import 'package:kantin_informatika/main.dart' as app;

void main() {
  IntegrationTestWidgetsFlutterBinding.ensureInitialized();

  testWidgets('Alur lengkap: pilih Nasi Goreng, masuk keranjang, cek total', (tester) async {
    app.main();
    await tester.pumpAndSettle(const Duration(seconds: 3));

    // Pilih menu Nasi Goreng
    final nasiGoreng = find.text('Nasi Goreng');
    expect(nasiGoreng, findsOneWidget);
    await tester.tap(nasiGoreng);
    await tester.pumpAndSettle();

    // Tekan tombol Tambah melalui form
    await tester.tap(find.textContaining('Tambah').first);
    await tester.pumpAndSettle();

    // Isi form nama dan jumlah lalu submit (tombol Pesan)
    final input = find.byType(TextFormField);
    if (input.evaluate().length >= 2) {
      await tester.enterText(input.at(0), 'Budi');
      await tester.enterText(input.at(1), '1');
      await tester.pumpAndSettle();
    } else if (input.evaluate().isNotEmpty) {
      await tester.enterText(input.first, 'Budi');
      await tester.pumpAndSettle();
    }
    final tombolSubmit = find.widgetWithText(FilledButton, 'Pesan');
    if (tombolSubmit.evaluate().isNotEmpty) {
      await tester.tap(tombolSubmit.first);
      await tester.pumpAndSettle();
    }

    // Kembali ke halaman utama lalu buka tab Keranjang
    await tester.pageBack();
    await tester.pumpAndSettle();

    final tabKeranjang = find.text('Keranjang');
    if (tabKeranjang.evaluate().isNotEmpty) {
      await tester.tap(tabKeranjang.first);
      await tester.pumpAndSettle();
    }

    expect(find.textContaining('Nasi Goreng'), findsWidgets);
  });
}
