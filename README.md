# Laju Rental — Sistem Rental Kendaraan

Aplikasi web penyewaan kendaraan berbasis **Laravel 10** dan **MySQL (XAMPP)**.
Dibuat mengikuti Lembar Proyek RPL Kelompok 2: login, kelola data master, transaksi dengan struk, dan laporan berdasarkan tanggal.

## Kebutuhan

- XAMPP dengan **PHP 8.1 atau lebih baru** (Apache dan MySQL aktif)
- [Composer](https://getcomposer.org/download/) terpasang
- Koneksi internet saat `composer install` (sekali saja)

## Cara memasang (XAMPP, Windows)

1. Ekstrak folder ini ke `C:\xampp\htdocs\rental-kendaraan`.
2. Buka **XAMPP Control Panel**, lalu Start **Apache** dan **MySQL**.
3. Klik dua kali **`setup.bat`**. Skrip ini otomatis: composer install, membuat APP_KEY, membuat database `rental_kendaraan`, membuat tabel, dan mengisi data contoh.
4. Buka **http://localhost/rental-kendaraan/public**
   (atau jalankan `start.bat` lalu buka http://localhost:8000).

### Cara manual (bila tidak memakai setup.bat)

```
copy .env.example .env
composer install
php artisan key:generate
```
Buat database `rental_kendaraan` lewat phpMyAdmin (http://localhost/phpmyadmin), lalu:
```
php artisan migrate --seed
php artisan serve
```
Bila MySQL XAMPP Anda memakai password atau port lain, ubah `DB_*` di file `.env`.

## Akun contoh

| Peran   | Username | Password     |
|---------|----------|--------------|
| Admin   | admin    | admin123     |
| Petugas | dewi     | petugas123   |
| Petugas | raka     | petugas123   |

## Aktor dan hak akses

| Fitur                                   | Admin | Petugas |
|-----------------------------------------|:-----:|:-------:|
| Login / logout                          | ya    | ya      |
| Dashboard                               | ya (lengkap dengan pendapatan) | ya (tanpa pendapatan) |
| Kelola kendaraan (tambah, lihat, ubah, hapus) | ya | tidak |
| Kelola pelanggan                        | penuh | lihat dan tambah |
| Kelola akun petugas                     | ya    | tidak   |
| Transaksi sewa, struk, pengembalian     | ya    | ya      |
| Pembatalan transaksi                    | ya    | tidak   |
| Laporan per tanggal (cetak, CSV)        | ya    | tidak   |

## Kebutuhan fungsional

| Kode | Deskripsi | Aktor | Prioritas |
|------|-----------|-------|-----------|
| F-01 | Sistem memvalidasi username dan password, serta menyediakan logout | Semua | Wajib |
| F-02 | Admin mengelola data kendaraan (tambah, lihat, ubah, hapus) | Admin | Wajib |
| F-03 | Mengelola data pelanggan (admin penuh, petugas dapat menambah) | Admin, Petugas | Wajib |
| F-04 | Admin mengelola akun admin dan petugas | Admin | Wajib |
| F-05 | Mencatat transaksi sewa, menghitung total dan kembalian, mencetak struk | Admin, Petugas | Wajib |
| F-06 | Memproses pengembalian kendaraan dan menghitung denda keterlambatan | Admin, Petugas | Wajib |
| F-07 | Membatalkan transaksi yang dibuat hari ini | Admin | Pendukung |
| F-08 | Menampilkan laporan berdasarkan rentang tanggal, cetak, dan unduh CSV | Admin | Wajib |

## Aturan transaksi

1. Tanggal sewa otomatis hari ini; lama sewa 1 sampai 30 hari.
2. Hanya kendaraan berstatus **tersedia** yang dapat disewa (disewa atau perawatan ditolak).
3. Satu pelanggan hanya boleh memiliki **satu sewa berjalan**.
4. Pembayaran sewa **lunas di muka**; uang kurang ditolak, kelebihan menjadi kembalian.
5. Terlambat mengembalikan dikenai denda **150% tarif harian per hari**; pembayaran denda harus mencukupi.
6. Transaksi selesai atau batal tidak dapat diproses ulang.
7. Pembatalan hanya untuk transaksi berjalan yang dibuat hari ini (admin); kendaraan kembali tersedia.
8. Kendaraan, pelanggan, atau akun yang sudah punya riwayat transaksi tidak dapat dihapus.
9. Tarif disalin ke transaksi, sehingga perubahan tarif tidak memengaruhi transaksi lama.

Seluruh aturan ada di satu tempat: `app/Services/RentalService.php`.

## Validasi data master

- Plat nomor: format `B 1234 XYZ`, unik.
- Tarif harian: Rp 50.000 sampai Rp 10.000.000. Tahun: 2000 sampai tahun depan.
- NIK 16 digit (unik), nomor SIM 12 sampai 14 digit, telepon diawali 08 (10–13 digit).

## Struktur proyek

```
app/Http/Controllers   Auth, Dashboard, Kendaraan, Pelanggan, Petugas, Transaksi, Laporan
app/Http/Middleware    Role.php (pembatas hak akses admin/petugas)
app/Models             User, Kendaraan, Pelanggan, Transaksi
app/Services           RentalService.php (aturan transaksi)
database/migrations    users, kendaraans, pelanggans, transaksis
database/seeders       12 kendaraan, 12 pelanggan, 21 transaksi contoh
resources/views        tampilan Blade
public/css, public/js  gaya dan skrip (font dan ikon disertakan, tanpa CDN)
lang/id                pesan validasi bahasa Indonesia
docs/                  skenario uji blackbox
```

## Basis data (ERD ringkas)

- `users` (id PK, name, username, password, role)
- `kendaraans` (id PK, kode, merek, model, plat_nomor, jenis, tahun, warna, transmisi, kapasitas, tarif_harian, status)
- `pelanggans` (id PK, kode, nama, nik, no_sim, telepon, alamat)
- `transaksis` (id PK, no_transaksi, **user_id FK**, **pelanggan_id FK**, **kendaraan_id FK**, tgl_sewa, tgl_kembali_rencana, tgl_kembali_aktual, lama_hari, tarif_harian, total_sewa, dibayar, kembalian, hari_terlambat, denda, bayar_denda, status, catatan)

## Pemecahan masalah

- **Halaman 404 / tampilan polos di Apache**: pastikan `mod_rewrite` aktif (bawaan XAMPP) dan buka lewat alamat `.../rental-kendaraan/public`.
- **Gagal terhubung ke database**: Start MySQL di XAMPP, cek `DB_*` di `.env`.
- **`composer` tidak dikenali**: pasang Composer, lalu buka ulang Command Prompt.
- **Ingin mengulang data contoh**: `php artisan migrate:fresh --seed`.
