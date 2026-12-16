# Skenario uji blackbox (hasil diharapkan)

Gunakan data contoh dari seeder (`php artisan migrate:fresh --seed`). Kolom **hasil aktual** dan **status** diisi saat pengujian dijalankan.
TC-14 bergantung pada tanggal seeding: sewa Dedi/Avanza terlambat 2 hari pada hari seeder dijalankan (bertambah 1 hari setiap hari berikutnya).

| ID | Skenario dan data uji | Hasil diharapkan |
|----|-----------------------|------------------|
| TC-01 | Login `admin` dengan password salah | Ditolak, muncul pesan "Username atau password salah." |
| TC-02 | Login `admin` / `admin123` | Masuk ke dashboard |
| TC-03 | Login sebagai `dewi`, buka `/kendaraan` | Ditolak, halaman 403 |
| TC-04 | Admin tambah kendaraan valid (plat `B 7777 ABC`, tarif 300000) | Tersimpan, kode otomatis, muncul di daftar |
| TC-05 | Tambah kendaraan dengan plat `B 1234 KJA` (sudah ada) | Ditolak, "Plat nomor sudah terdaftar." |
| TC-06 | Tambah kendaraan tarif 49999 (batas bawah), lalu 50000 | 49999 ditolak, 50000 diterima |
| TC-07 | Hapus kendaraan yang punya riwayat transaksi (Toyota Innova) | Ditolak dengan pesan riwayat transaksi |
| TC-08 | Tambah pelanggan dengan NIK 15 digit | Ditolak, "NIK harus terdiri dari 16 digit angka." |
| TC-09 | Transaksi baru: Honda Brio RS, lama 31 hari | Ditolak, lama sewa 1 sampai 30 hari |
| TC-10 | Siti Rahmawati sewa Brio RS 2 hari, bayar Rp 500.000 | Ditolak, pembayaran kurang (total Rp 600.000) |
| TC-11 | Siti Rahmawati sewa Brio RS 2 hari, bayar Rp 700.000 | Disimpan, kembalian Rp 100.000, Brio berstatus Disewa, struk tampil |
| TC-12 | Dedi Firmansyah (masih menyewa) sewa kendaraan lain | Ditolak, masih memiliki sewa berjalan |
| TC-13 | Buka form transaksi baru | Toyota Avanza (disewa) dan Fortuner (perawatan) tidak ada di pilihan |
| TC-14 | Kembalikan Avanza (Dedi) terlambat 2 hari: bayar denda Rp 1.000.000, lalu Rp 1.100.000 | Denda Rp 1.050.000; Rp 1.000.000 ditolak; Rp 1.100.000 diterima, kembalian Rp 50.000, Avanza tersedia |
| TC-15 | Laporan dengan tanggal akhir lebih awal dari tanggal awal | Ditolak, pesan tanggal akhir tidak boleh lebih awal |
