import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/material.dart';
import '../service/layanan_api.dart';

final kunciNavigasi = GlobalKey<NavigatorState>();
final kunciSnackbar = GlobalKey<ScaffoldMessengerState>();

Future<String?> siapkanNotifikasi() async {
  final fcm = FirebaseMessaging.instance;

  // Android 13+ dan iOS: muncul dialog izin notifikasi
  final izin = await fcm.requestPermission();
  if (izin.authorizationStatus == AuthorizationStatus.denied) {
    debugPrint('Izin notifikasi ditolak');
    return null; // aplikasi tetap jalan tanpa notifikasi
  }

  // ignore: deprecated_member_use
  final token = await fcm.getToken();
  debugPrint('TOKEN FCM: $token');
  if (token != null) {
    try {
      await LayananApi().simpanTokenPerangkat(token);
    } catch (e) {
      debugPrint('Gagal simpan token ke server: $e');
    }
  }
  // ignore: deprecated_member_use
  fcm.onTokenRefresh.listen((tokenBaru) async {
    try {
      await LayananApi().simpanTokenPerangkat(tokenBaru);
    } catch (e) {
      debugPrint('Gagal perbarui token ke server: $e');
    }
  });
  return token;
}

void dengarkanNotifikasi() {
  // 1. Aplikasi sedang dibuka: tampilkan sendiri
  FirebaseMessaging.onMessage.listen((pesan) {
    kunciSnackbar.currentState?.showSnackBar(
      SnackBar(content: Text(pesan.notification?.body ?? '')),
    );
  });
  // 2. Notifikasi diketuk saat aplikasi di latar
  FirebaseMessaging.onMessageOpenedApp.listen(_bukaPesanan);
  // 3. Notifikasi diketuk saat aplikasi tertutup
  FirebaseMessaging.instance.getInitialMessage().then((pesan) {
    if (pesan != null) _bukaPesanan(pesan);
  });
}

void _bukaPesanan(RemoteMessage pesan) {
  final id = pesan.data['id_pesanan'];
  kunciNavigasi.currentState?.pushNamed('/pesanan', arguments: id);
}
