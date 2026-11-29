<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Peminjaman Buku Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #2980b9; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 4px; display: inline-block; }
        .btn-warn { background: #e67e22; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sistem Peminjaman Buku Perpustakaan</h2>
        <p>Pilih skenario pengujian peminjaman buku di bawah ini:</p>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Stok</th>
                    <th>Denda / Hari</th>
                    <th>Aksi Pengujian</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $kode => $item)
                <tr>
                    <td><b>{{ $kode }}</b></td>
                    <td>{{ $item['judul'] }}</td>
                    <td>{{ $item['stok'] }} eks</td>
                    <td>Rp {{ number_format($item['denda_harian'], 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ url('/perpus/peminjaman/proses/' . $kode . '?jumlah=1') }}" class="btn">Pinjam 1</a>
                        <a href="{{ url('/perpus/peminjaman/proses/' . $kode . '?jumlah=-2') }}" class="btn btn-warn">Uji Input -2</a>
                        <a href="{{ url('/perpus/peminjaman/proses/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b> <a href="{{ url('/perpus/peminjaman/proses/BK-999') }}">Klik di sini untuk menguji kode buku palsu (BK-999)</a>
        </p>
    </div>
</body>
</html>