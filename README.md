# Project 2 — Sistem Informasi Penggajian Karyawan

Aplikasi web sederhana berbasis **PHP & MySQLi** untuk mengelola data karyawan, memproses penggajian bulanan dengan validasi maksimal 1x per bulan, serta mencetak slip gaji karyawan[span_2](start_span)[span_2](end_span)[span_3](start_span)[span_3](end_span)[span_4](start_span)[span_4](end_span).

## Fitur Utama
* **Manajemen Data Karyawan**: Menambah data karyawan baru (`nama`, `jabatan`, `gaji_pokok`, `tunjangan`), melihat daftar karyawan, dan menghapus data karyawan beserta riwayat penggajiannya menggunakan transaksi database (`hapus_karyawan.php`, `tambah_karyawan.php`)[span_5](start_span)[span_5](end_span)[span_6](start_span)[span_6](end_span)[span_7](start_span)[span_7](end_span).
* **Proses Penggajian & Validasi Bulanan**: Menghitung gaji bersih (`gaji_pokok + tunjangan - potongan`), mencegah potongan melebihi total gaji, serta memvalidasi agar karyawan tidak digaji lebih dari 1x pada bulan dan tahun yang sama (`index.php`, `input_gaji.php`, `proses_gaji.php`)[span_8](start_span)[span_8](end_span)[span_9](start_span)[span_9](end_span)[span_10](start_span)[span_10](end_span).
* **Riwayat & Cetak Slip Gaji**: Menampilkan riwayat transaksi penggajian dan menyediakan halaman slip gaji siap cetak (`slip_gaji.php`)[span_11](start_span)[span_11](end_span)[span_12](start_span)[span_12](end_span).

## Struktur File
| File | Fungsi |
| :--- | :--- |
| `koneksi.php` | Koneksi database MySQLi (`db_penggajian`) serta helper format rupiah dan escaping HTML[span_13](start_span)[span_13](end_span) |
| `index.php` | Halaman utama untuk tambah/hapus karyawan, proses penggajian, dan riwayat penggajian[span_14](start_span)[span_14](end_span) |
| `tambah_karyawan.php` | Memproses penyimpanan data karyawan baru ke tabel `karyawan`[span_15](start_span)[span_15](end_span) |
| `hapus_karyawan.php` | Menghapus data penggajian dan data karyawan dalam satu transaksi SQL[span_16](start_span)[span_16](end_span) |
| `input_gaji.php` | Form input penggajian dengan pratinjau gaji pokok dan tunjangan otomatis[span_17](start_span)[span_17](end_span) |
| `proses_gaji.php` | Validasi input, cek duplikasi gaji bulanan, hitung gaji bersih, dan simpan ke tabel `penggajian`[span_18](start_span)[span_18](end_span) |
| `slip_gaji.php` | Tampilan detail slip gaji per transaksi lengkap dengan tombol cetak (`window.print()`)[span_19](start_span)[span_19](end_span) |
| `db_penggajian.sql` | File dump/skema database MySQL untuk project ini[span_20](start_span)[span_20](end_span)[span_21](start_span)[span_21](end_span) |

## Cara Menjalankan di Lokal (XAMPP)
1. Pastikan **Apache** dan **MySQL** sudah aktif di XAMPP.
2. Buka **phpMyAdmin**, buat database `db_penggajian` (jika belum ada), lalu **Import** file `db_penggajian.sql`[span_22](start_span)[span_22](end_span)[span_23](start_span)[span_23](end_span).
3. Sesuaikan konfigurasi host, user, password, dan nama database pada `koneksi.php` bila diperlukan[span_24](start_span)[span_24](end_span).
4. Akses aplikasi melalui browser di alamat `http://localhost/kasir_minimarket/` (atau sesuai nama folder di `htdocs`)[span_25](start_span)[span_25](end_span).

## Branch Repository
* Branch project ini: `project-2-sistem-penggajian`[span_26](start_span)[span_26](end_span)
* Repository utama: `https://github.com/alyka19/tugas-web-minimarket`[span_27](start_span)[span_27](end_span)
*