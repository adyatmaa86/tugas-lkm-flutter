import 'package:flutter/material.dart';

import '../konfigurasi.dart';
import '../model/menu.dart';

class KartuMenuPetak extends StatelessWidget {
  const KartuMenuPetak({super.key, required this.menu});

  final Menu menu;

  @override
  Widget build(BuildContext context) {
    final ikon = Icon(
      menu.kategori == 'minuman' ? Icons.local_cafe : Icons.restaurant,
      size: 28,
    );
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            if (menu.foto != null && menu.foto!.isNotEmpty)
              ClipRRect(
                borderRadius: BorderRadius.circular(8),
                child: Image.network(
                  '$alamatDasar/storage/${menu.foto}',
                  height: 48,
                  width: 48,
                  fit: BoxFit.cover,
                  errorBuilder: (_, _, _) => ikon,
                ),
              )
            else
              ikon,
            Text(
              menu.nama,
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontWeight: FontWeight.w600),
            ),
            Text('Rp${menu.harga}'),
          ],
        ),
      ),
    );
  }
}
