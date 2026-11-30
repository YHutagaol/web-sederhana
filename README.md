# Sistem Informasi Perpustakaan & Modul Praktikum Pemrograman Web 2

Aplikasi web berbasis **Laravel** yang dikembangkan sebagai proyek praktikum mata kuliah **Pemrograman Web 2**. Proyek ini mencakup pengelolaan autentikasi multi-role, REST API katalog buku, *Quality Assurance* (*error handling* `try-catch`, halaman 404 kustom, *automated testing* PHPUnit), pelaporan dokumen PDF & Excel/CSV, serta manajemen kode menggunakan Git & GitHub.

## Identitas Pembuat
- **Nama Lengkap:** Yohanes Hutagaol
- **NIM:** 231011402319
- **Program Studi:** Teknik Informatika — Universitas Pamulang

## Daftar Fitur Utama
1. **Portal Navigasi Terpadu (`/portal`):** Halaman menu utama untuk mengakses seluruh modul aplikasi.
2. **Peminjaman & QA Perpustakaan (`/perpus/peminjaman`):** Validasi stok buku, penanganan *exception* input tidak valid, pencatatan log (`Log::error`), halaman `404.blade.php` kustom, dan *Feature Testing*.
3. **Laporan Sirkulasi & Keuangan (`/perpus/laporan` & `/laporan`):** Filter data dinamis, pratinjau & unduh dokumen PDF (`barryvdh/laravel-dompdf`), ekspor Excel/CSV (*UTF-8 BOM*), serta cetak langsung (`@media print`).
4. **Informasi Kontak Kampus (`/kontak`):** Halaman layanan informasi akademik.

## Cara Menjalankan Proyek di Komputer Lokal
1. Kloning repositori ini ke folder server lokal (Laragon/XAMPP):
   ```bash
   git clone https://github.com/YHutagaol/web-sederhana.git
   cd web-sederhana