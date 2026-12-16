# Kantin Informatika (PAPB Pertemuan 10)

![Periksa Aplikasi](https://github.com/adyatmaa86/tugas-lkm-flutter/actions/workflows/periksa.yml/badge.svg)

Aplikasi pemesanan kantin **offline-first** menggunakan **Flutter** (`kantin_informatika`) dan **Laravel** (`Bkantin_informatika`).

---

## Cara Menjalankan di Laptop Baru

### 1. Menjalankan Backend (Laravel)
1. Masuk ke folder backend:
   ```bash
   cd Bkantin_informatika
   ```
2. Install dependensi PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL (misal `kantin_informatika`), lalu jalankan migrasi:
   ```bash
   php artisan migrate
   ```
5. Jalankan server Laravel agar bisa diakses dari HP/emulator:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

### 2. Menjalankan Frontend (Flutter)
1. Cek IPv4 laptop kamu (`ipconfig` di Windows / `ifconfig` di Mac/Linux), misalnya `192.168.1.107`.
2. Buka `kantin_informatika/lib/konfigurasi.dart` dan ubah `alamatDasar`:
   - **HP Fisik (satu Wi-Fi):** `http://<IP_LAPTOP>:8000`
   - **Android Emulator:** `http://10.0.2.2:8000`
3. Masuk ke folder Flutter, install dependensi, dan jalankan:
   ```bash
   cd kantin_informatika
   flutter pub get
   flutter run
   ```

---

## Cara Mengetes Modul 6–10

### Modul 6 — Simpan Menu di Perangkat (SQLite)
1. Nyalakan server Laravel, buka aplikasi sampai daftar menu tampil.
2. Matikan server (`Ctrl+C`), lalu tutup dan buka ulang aplikasi → **menu tetap tampil** dari SQLite.
3. Hapus data aplikasi di *Settings* HP/emulator, lalu buka ulang dengan server masih mati → **muncul kartu galat**.

### Modul 7 — Kesegaran Data & Cache-First
1. Nyalakan server agar menu tersimpan, lalu matikan server dan buka ulang aplikasi → muncul **bilah kuning** (*"Menampilkan data tersimpan per pukul ..."*).
2. Nyalakan server kembali, lalu tarik daftar menu ke bawah (*pull-to-refresh*) → **bilah kuning hilang**.

### Modul 8 — Antrean Kirim (*Outbox*)
1. Matikan server, lalu buat 1 pesanan → muncul notifikasi masuk antrean lokal.
2. Buka tab **Riwayat** → tekan ikon **Refresh** (`↻`) → pesanan tampil di **Antrean Lokal** dengan lencana kuning **Menunggu terkirim**.
3. Nyalakan server, coba pesan tanpa nama pembeli → ditolak validasi (422) dan **tidak** masuk antrean.

### Modul 9 — Kunci Idempoten
1. Tambahkan `sleep(35);` sementara di `PesananController::store` setelah `Pesanan::create(...)`.
2. Buat 1 pesanan dari aplikasi hingga *timeout* dan masuk ke **Antrean Lokal**.
3. Hapus `sleep(35);`, lalu tekan ikon **Sync** di tab **Riwayat**.
4. Cek tabel `pesanans` di database → hanya ada **1 baris** (tidak ganda).

### Modul 10 — Sinkronisasi & Konflik
1. Matikan server, buat 2 pesanan → keduanya muncul di **Antrean Lokal**.
2. Nyalakan server, tekan ikon **Sync** di tab **Riwayat** → kedua pesanan pindah ke **Riwayat Terkirim (Server)** tanpa ganda.
3. **Tes Konflik (409):** Matikan server, ubah salah satu menu di database menjadi `tersedia = 0`, pesan menu tersebut di aplikasi, lalu nyalakan server dan tekan **Sync** → item berubah menjadi lencana merah **Gagal** beserta alasannya.
