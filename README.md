# Project 1 — Sistem Kasir Minimarket (POS)

Aplikasi web Point of Sale (POS) sederhana berbasis **PHP (PDO)** dan **MySQL** untuk mengelola inventaris barang minimarket, memproses transaksi penjualan menggunakan keranjang belanja berbasis session, serta mencetak struk pembayaran[span_8](start_span)[span_8](end_span)[span_9](start_span)[span_9](end_span)[span_10](start_span)[span_10](end_span)[span_11](start_span)[span_11](end_span)[span_12](start_span)[span_12](end_span).

## Fitur Utama

* **Manajemen Data Barang (CRUD):**
  * Menampilkan daftar barang beserta kode, nama, harga, dan stok terkini (`index.php`)[span_13](start_span)[span_13](end_span).
  * Pencarian barang secara cepat berdasarkan kode barang atau nama barang (`index.php`)[span_14](start_span)[span_14](end_span).
  * Tambah barang baru dengan validasi kode barang unik (`tambah_barang.php`)[span_15](start_span)[span_15](end_span).
  * Edit informasi barang (`edit_barang.php`)[span_16](start_span)[span_16](end_span).
  * Hapus barang dengan proteksi *foreign key* agar barang yang sudah pernah masuk transaksi tidak terhapus secara tidak sengaja (`hapus_barang.php`)[span_17](start_span)[span_17](end_span).
* **Transaksi Kasir & Keranjang Belanja (`transaksi.php`):**
  * Pemilihan barang yang memiliki stok tersedia (`stok > 0`) dan pengelolaan keranjang belanja berbasis `$_SESSION`[span_18](start_span)[span_18](end_span).
  * Validasi jumlah beli agar tidak melebihi stok di database[span_19](start_span)[span_19](end_span).
  * Pemrosesan transaksi menggunakan *Database Transaction* (`beginTransaction()`, `commit()`, `rollBack()`) dan row locking (`FOR UPDATE`) untuk menjamin konsistensi pengurangan stok[span_20](start_span)[span_20](end_span).
  * Perhitungan otomatis total belanja, validasi nominal pembayaran, dan kembalian[span_21](start_span)[span_21](end_span).
* **Riwayat & Cetak Struk (`riwayat.php` & `style.css`):**
  * Daftar seluruh riwayat transaksi penjualan lengkap dengan nomor nota dan tanggal[span_22](start_span)[span_22](end_span).
  * Tampilan detail nota dan fitur cetak struk (`window.print()`) dengan tampilan khusus cetak (`@media print`)[span_23](start_span)[span_23](end_span)[span_24](start_span)[span_24](end_span).

## Struktur File

```text
├── koneksi.php        # Konfigurasi koneksi PDO ke database MySQL (db_minimarket)
├── index.php          # Halaman utama daftar & pencarian stok barang
├── tambah_barang.php  # Form tambah data barang baru
├── edit_barang.php    # Form ubah data barang
├── hapus_barang.php   # Proses hapus data barang
├── transaksi.php      # Halaman kasir, keranjang belanja, dan proses pembayaran
├── riwayat.php        # Halaman riwayat penjualan & detail struk
├── style.css          # Styling antarmuka dan layout cetak struk (@media print)
└── db_minimarket.sql  # File export struktur & data database MySQL (sertakan saat upload)