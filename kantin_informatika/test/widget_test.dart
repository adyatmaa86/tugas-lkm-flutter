import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:kantin_informatika/ui/halaman_tentang.dart';

void main() {
  testWidgets('HalamanTentang menampilkan informasi aplikasi', (WidgetTester tester) async {
    await tester.pumpWidget(
      const MaterialApp(
        home: HalamanTentang(),
      ),
    );

    expect(find.text('Aplikasi Kantin Informatika'), findsOneWidget);
  });
}
