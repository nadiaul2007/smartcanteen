# SmartCanteen — Cute Pink Edition 🎀

Website pemesanan dan pengelolaan kantin kampus berbasis PHP dan MySQL.

## Fitur pelanggan
- Beranda dengan menu pilihan
- Katalog menu dan pencarian makanan/minuman
- Keranjang belanja
- Checkout dengan nama, nomor WhatsApp, catatan, dan metode pembayaran
- Kode pesanan untuk melacak status
- Riwayat/status pesanan berdasarkan kode pesanan

## Fitur admin
- Login admin
- Dashboard ringkasan pesanan dan penjualan
- Tambah, edit, hapus, dan sembunyikan menu
- Melihat pesanan masuk dan memperbarui status
- Laporan penjualan berdasarkan rentang tanggal
- Ringkasan menu terlaris

## Menjalankan di komputer (XAMPP)
1. Ekstrak folder `smartcanteen` ke `C:\\xampp\\htdocs\\`.
2. Buka XAMPP, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu pilih file `database.sql` dari folder project.
5. Pastikan konfigurasi pada `config.php` sesuai dengan MySQL lokal. Default XAMPP biasanya:
   - Host: `localhost`
   - Database: `smartcanteen`
   - Username: `root`
   - Password: kosong
6. Buka `http://localhost/smartcanteen/`.

## Login admin demo
- Username: `admin`
- Password: `password`

**Wajib:** ganti password demo sebelum website dipublikasikan ke internet.

## Upload ke hosting
1. Buat database MySQL dari panel hosting.
2. Import `database.sql` melalui phpMyAdmin hosting.
3. Upload isi folder project ke `public_html` (atau folder domain).
4. Ubah host, nama database, username, dan password di `config.php`.
5. Buka domain untuk memastikan website berjalan.

Hosting perlu mendukung PHP 8.1+ dan MySQL/MariaDB. Aktifkan HTTPS sebelum menerima pesanan sungguhan.

## Catatan penting
- Pilihan transfer pada versi ini belum terhubung ke payment gateway. Admin perlu mengonfirmasi pembayaran secara manual.
- Gambar produk awal memakai emoji agar website dapat langsung dijalankan tanpa konfigurasi upload foto. Admin dapat mengubah emoji, nama, kategori, harga, dan deskripsi menu.
- Data pesanan tersimpan di database. Kode pesanan dapat digunakan pelanggan untuk mengecek status.
- Untuk penggunaan produksi, ganti kredensial demo, gunakan HTTPS, dan lakukan pengujian menyeluruh.
