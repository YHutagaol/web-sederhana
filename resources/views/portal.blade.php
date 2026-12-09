<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Praktikum Pemrograman Web 2 (Pertemuan 14–19)</title>
    <style>
        :root {
            --navy-dark: #0f172a;
            --navy-main: #1e3a5f;
            --gold-accent: #d97706;
            --gold-soft: #fef3c7;
            --bg-page: #f1f5f9;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-card: #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            line-height: 1.5;
        }

        .hero {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-main) 100%);
            color: #ffffff;
            padding: 36px 24px 44px;
            border-bottom: 4px solid var(--gold-accent);
        }

        .hero-inner {
            max-width: 1140px;
            margin: 0 auto;
        }

        .badge-top {
            display: inline-block;
            background: rgba(217, 119, 6, 0.2);
            border: 1px solid rgba(251, 191, 36, 0.5);
            color: #fbbf24;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 700;
        }

        .hero p {
            margin: 0;
            color: #cbd5e1;
            font-size: 14.5px;
        }

        .hero strong {
            color: #ffffff;
        }

        .container {
            max-width: 1140px;
            margin: -22px auto 48px;
            padding: 0 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 20px;
        }

        .card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.1);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .pert-tag {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .pert-tag.security {
            background: #fef2f2;
            color: #b91c1c;
        }

        .pert-tag.git {
            background: var(--gold-soft);
            color: #b45309;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 17px;
            color: var(--navy-dark);
        }

        .card p {
            margin: 0 0 16px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .link-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .btn-primary {
            background: var(--navy-main);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--navy-dark);
        }

        .btn-secondary {
            background: #f8fafc;
            color: var(--navy-main);
            border: 1px solid #cbd5e1;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-gold {
            background: var(--gold-accent);
            color: #ffffff;
        }

        .btn-gold:hover {
            background: #b45309;
        }

        .tag-role {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-secondary .tag-role {
            background: #e2e8f0;
            color: #334155;
        }

        footer {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            padding-bottom: 28px;
        }
    </style>
</head>
<body>

    <header class="hero">
        <div class="hero-inner">
            <div class="badge-top">Pemrograman Web 2 &bull; Universitas Pamulang</div>
            <h1>Portal Navigasi Praktikum &amp; Tugas Mandiri (Pertemuan 14–19)</h1>
            <p><strong>Yohanes Hutagaol</strong> (NIM: 231011402319) &mdash; Kelas 06TPLP017 &bull; Teknik Informatika</p>
        </div>
    </header>

    <main class="container">
        <div class="grid">

            <!-- PERTEMUAN 14 -->
            <section class="card">
                <div>
                    <div class="card-header">
                        <span class="pert-tag">Pertemuan 14</span>
                    </div>
                    <h3>Autentikasi &amp; Multi-Role</h3>
                    <p>Sistem registrasi, login, proteksi middleware sesi, dan pembagian hak akses pengguna pada sistem kampus &amp; E-Perpustakaan.</p>
                </div>
                <div class="link-group">
                    <a href="{{ url('/perpus/login') }}" class="btn btn-primary">
                        <span>Login E-Perpustakaan</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                    <a href="{{ url('/perpus/register') }}" class="btn btn-secondary">
                        <span>Registrasi E-Perpustakaan</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                    <a href="{{ url('/login') }}" class="btn btn-secondary">
                        <span>Login Sistem Kampus</span>
                        <span class="tag-role">Latihan</span>
                    </a>
                </div>
            </section>

            <!-- PERTEMUAN 15 -->
            <section class="card">
                <div>
                    <div class="card-header">
                        <span class="pert-tag">Pertemuan 15</span>
                    </div>
                    <h3>REST API &amp; Konsumsi Client</h3>
                    <p>Penyediaan endpoint JSON RESTful API dan konsumsi data secara dinamis pada antarmuka klien web.</p>
                </div>
                <div class="link-group">
                    <a href="{{ url('/client-mahasiswa') }}" class="btn btn-primary">
                        <span>Client Data Mahasiswa</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                    <a href="{{ url('/api/mahasiswa') }}" target="_blank" class="btn btn-secondary">
                        <span>Endpoint JSON (/api/mahasiswa)</span>
                        <span class="tag-role">API</span>
                    </a>
                    <a href="{{ url('/matakuliah') }}" class="btn btn-secondary">
                        <span>Data Mata Kuliah</span>
                        <span class="tag-role">Latihan</span>
                    </a>
                </div>
            </section>

            <!-- PERTEMUAN 16 -->
            <section class="card">
                <div>
                    <div class="card-header">
                        <span class="pert-tag">Pertemuan 16</span>
                    </div>
                    <h3>QA, Error Handling &amp; Testing</h3>
                    <p>Penanganan eksepsi <code>try-catch</code>, pencatatan <code>Log::error()</code>, halaman 404 kustom, dan pengujian otomatis PHPUnit.</p>
                </div>
                <div class="link-group">
                    <a href="{{ url('/perpus/peminjaman') }}" class="btn btn-primary">
                        <span>Peminjaman Buku &amp; Validasi Stok</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                    <a href="{{ url('/perpus/peminjaman/proses/BUKU-999') }}" class="btn btn-secondary">
                        <span>Uji Halaman Error 404 Kustom</span>
                        <span class="tag-role">Uji 404</span>
                    </a>
                    <a href="{{ url('/uji-nilai') }}" class="btn btn-secondary">
                        <span>Simulasi Kalkulator IP</span>
                        <span class="tag-role">Latihan</span>
                    </a>
                </div>
            </section>

            <!-- PERTEMUAN 17 -->
            <section class="card">
                <div>
                    <div class="card-header">
                        <span class="pert-tag">Pertemuan 17</span>
                    </div>
                    <h3>Laporan PDF, Excel &amp; Cetak</h3>
                    <p>Pembuatan laporan resmi PDF (<code>dompdf</code>), ekspor CSV UTF-8 BOM, sinkronisasi filter status, dan tata letak <code>@media print</code>.</p>
                </div>
                <div class="link-group">
                    <a href="{{ url('/perpus/laporan') }}" class="btn btn-primary">
                        <span>Laporan Sirkulasi &amp; Denda Perpus</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                    <a href="{{ url('/laporan') }}" class="btn btn-secondary">
                        <span>Laporan Kas Himpunan</span>
                        <span class="tag-role">Latihan</span>
                    </a>
                </div>
            </section>

            <!-- PERTEMUAN 18 -->
            <section class="card">
                <div>
                    <div class="card-header">
                        <span class="pert-tag git">Pertemuan 18</span>
                    </div>
                    <h3>Version Control Git &amp; GitHub</h3>
                    <p>Manajemen percabangan fitur (<code>git branch</code> &amp; <code>merge</code>), pengamanan <code>.gitignore</code>, dokumentasi <code>README.md</code>, dan sinkronisasi cloud.</p>
                </div>
                <div class="link-group">
                    <a href="https://github.com/YHutagaol/web-sederhana" target="_blank" class="btn btn-gold">
                        <span>Repositori GitHub (YHutagaol)</span>
                        <span class="tag-role">GitHub</span>
                    </a>
                    <a href="{{ url('/kontak') }}" class="btn btn-secondary">
                        <span>Halaman Kontak Kampus</span>
                        <span class="tag-role">Latihan</span>
                    </a>
                </div>
            </section>

            <!-- PERTEMUAN 19 -->
            <section class="card">
                <div>
                    <div class="card-header">
                        <span class="pert-tag security">Pertemuan 19</span>
                    </div>
                    <h3>Keamanan Web (XSS &amp; SQLi)</h3>
                    <p>Mitigasi Cross-Site Scripting via Blade Escaping (<code>&#123;&#123; &#125;&#125;</code>), Eloquent Parameter Binding, validasi server, dan audit keamanan.</p>
                </div>
                <div class="link-group">
                    <a href="{{ url('/lab-keamanan') }}" class="btn btn-primary">
                        <span>Laboratorium Uji Keamanan Web</span>
                        <span class="tag-role">Latihan</span>
                    </a>
                    <a href="{{ url('/perpus/login') }}" class="btn btn-secondary">
                        <span>Audit Anti-SQLi (Login Perpus)</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                    <a href="{{ url('/perpus/register') }}" class="btn btn-secondary">
                        <span>Audit Anti-XSS (Register Perpus)</span>
                        <span class="tag-role">Tugas</span>
                    </a>
                </div>
            </section>

        </div>
    </main>

    <footer>
        Proyek Aplikasi Web Laravel &bull; D:\laragon\www\web-sederhana
    </footer>

</body>
</html>