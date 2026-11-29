<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Sirkulasi Perpustakaan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 14px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px; text-align: left; }
        .data-table th { background-color: #2c3e50; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>
    <!-- KOP SURAT INSTANSI -->
    <div class="kop-surat">
        <h2>UPT Perpustakaan Digital Kampus</h2>
        <h4>Laporan Rekapitulasi Sirkulasi Peminjaman &amp; Denda Buku</h4>
        <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: perpus@kampus.ac.id</p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 20%;"><b>Filter Status</b></td>
            <td style="width: 30%;">: {{ $status_aktif }}</td>
            <td style="width: 20%;"><b>Tanggal Cetak</b></td>
            <td style="width: 30%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Data</b></td>
            <td>: {{ $rekap['total_transaksi'] }} Transaksi</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Otomatis dari Sistem)</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 11%;">Kode</th>
                <th style="width: 18%;">Nama Peminjam</th>
                <th style="width: 28%;">Judul Buku</th>
                <th style="width: 12%;">Tgl Pinjam</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 14%;">Denda (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($peminjaman as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item['kode'] }}</td>
                <td>{{ $item['peminjam'] }}</td>
                <td>{{ $item['judul_buku'] }}</td>
                <td class="text-center">{{ $item['tgl_pinjam'] }}</td>
                <td class="text-center">{{ $item['status'] }}</td>
                <td class="text-right">Rp {{ number_format($item['denda'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="6" class="text-right">Total Transaksi</td>
                <td class="text-right">{{ $rekap['total_transaksi'] }} Data</td>
            </tr>
            <tr class="total-row">
                <td colspan="6" class="text-right">Buku Belum Kembali</td>
                <td class="text-right">{{ $rekap['belum_kembali'] }} Buku</td>
            </tr>
            <tr class="total-row" style="background-color: #d9edf7;">
                <td colspan="6" class="text-right">TOTAL AKUMULASI DENDA</td>
                <td class="text-right">Rp {{ number_format($rekap['total_denda'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- BLOK TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala UPT Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( .............................. )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Petugas Sirkulasi</b>
                <div class="ruang-ttd"></div>
                <u><b>( .............................. )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>