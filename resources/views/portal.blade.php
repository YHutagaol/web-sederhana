<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Utama - Proyek Pemrograman Web 2</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 35px; color: #333; }
        .container { max-width: 920px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 6px solid #2c3e50; }
        h1 { margin: 0 0 8px 0; color: #2c3e50; font-size: 24px; }
        .subtitle { color: #666; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #eee; font-size: 14px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .menu-card { border: 1px solid #e1e5eb; border-radius: 8px; padding: 18px; background: #fafbfc; display: flex; flex-direction: column; justify-content: space-between; }
        .menu-card h3 { margin: 0 0 8px 0; font-size: 16px; color: #2980b9; }
        .menu-card p { margin: 0 0 15px 0; font-size: 13px; color: #555; line-height: 1.5; }
        .btn { display: inline-block; text-align: center; padding: 8px 14px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: bold; }
        .btn:hover { background: #2980b9; }
        .btn-green { background: #27ae60; }
        .btn-orange { background: #d35400; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Portal Navigasi Proyek Pemrograman Web 2</h1>
        <div class="subtitle">
            <b>Mahasiswa:</b> Yohanes Hutagaol (231011402319) &mdash; Teknik Informatika, Universitas Pamulang
        </div>

        <div class="grid">
            <div class="menu-card">
                <div>
                    <h3>1. Sistem Peminjaman Perpustakaan</h3>
                    <p>Simulasi peminjaman buku lengkap dengan validasi stok, exception handling, dan error 404 kustom (Pertemuan 16).</p>
                </div>
                <a href="{{ url('/perpus/peminjaman') }}" class="btn">Buka Peminjaman Perpus &raquo;</a>
            </div>

            <div class="menu-card">
                <div>
                    <h3>2. Laporan Sirkulasi Perpustakaan</h3>
                    <p>Rekap data peminjaman &amp; denda buku dengan fitur filter status, export PDF resmi, Excel CSV, dan cetak langsung (Pertemuan 17).</p>
                </div>
                <a href="{{ url('/perpus/laporan') }}" class="btn btn-green">Buka Laporan Perpus &raquo;</a>
            </div>

            <div class="menu-card">
                <div>
                    <h3>3. Simulasi Kalkulator IP &amp; QA</h3>
                    <p>Pengujian perhitungan IP mahasiswa dengan penanganan pembagian nol, debugging dd(), dan unit/feature test (Pertemuan 16).</p>
                </div>
                <a href="{{ url('/uji-nilai') }}" class="btn">Buka Kalkulator IP &raquo;</a>
            </div>

            <div class="menu-card">
                <div>
                    <h3>4. Laporan Kas Himpunan Mahasiswa</h3>
                    <p>Laporan pemasukan dan pengeluaran kas organisasi dengan cetak PDF ber-kop surat dan unduhan CSV (Pertemuan 17).</p>
                </div>
                <a href="{{ url('/laporan') }}" class="btn btn-green">Buka Laporan Kas &raquo;</a>
            </div>

            <div class="menu-card">
                <div>
                    <h3>5. Informasi Kontak Kampus</h3>
                    <p>Halaman informasi alamat, nomor layanan, dan email resmi kampus hasil latihan branching Git (Pertemuan 18).</p>
                </div>
                <a href="{{ url('/kontak') }}" class="btn btn-orange">Buka Kontak Kampus &raquo;</a>
            </div>

            <div class="menu-card">
                <div>
                    <h3>6. Katalog API &amp; Data Akademik</h3>
                    <p>Akses cepat ke modul daftar mata kuliah, data laboratorium, dan katalog buku berbasis REST API.</p>
                </div>
                <a href="{{ url('/matakuliah') }}" class="btn">Buka Data Mata Kuliah &raquo;</a>
            </div>
        </div>
    </div>
</body>
</html>