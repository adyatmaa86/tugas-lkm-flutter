import 'package:flutter/services.dart';

final alamatServer = switch (appFlavor) {
  'dev' => 'http://172.20.10.4:8000', // emulator -> laptop
  _ => 'https://kantin.dyt.my.id', // ganti dengan server asli
};

String get alamatDasar => alamatServer;
