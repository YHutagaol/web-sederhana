<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusLaporanController extends Controller
{
    private function ambilDataPeminjaman($status = 'Semua')
    {
        $semua_data = [
            [
                'kode' => 'PJM-001',
                'peminjam' => 'Rizky Pratama',
                'judul_buku' => 'Pemrograman Web Lanjut dengan Laravel',
                'tgl_pinjam' => '2026-11-10',
                'status' => 'Dikembalikan',
                'denda' => 0
            ],
            [
                'kode' => 'PJM-002',
                'peminjam' => 'Siti Nabila',
                'judul_buku' => 'Basis Data Relasional dan MySQL',
                'tgl_pinjam' => '2026-11-14',
                'status' => 'Terlambat',
                'denda' => 6000
            ],
            [
                'kode' => 'PJM-003',
                'peminjam' => 'Budi Hartono',
                'judul_buku' => 'Algoritma dan Struktur Data',
                'tgl_pinjam' => '2026-11-22',
                'status' => 'Dipinjam',
                'denda' => 0
            ],
            [
                'kode' => 'PJM-004',
                'peminjam' => 'Anisa Putri',
                'judul_buku' => 'Rekayasa Perangkat Lunak Modern',
                'tgl_pinjam' => '2026-11-12',
                'status' => 'Terlambat',
                'denda' => 10000
            ],
            [
                'kode' => 'PJM-005',
                'peminjam' => 'Dimas Anggara',
                'judul_buku' => 'Jaringan Komputer & Keamanan Siber',
                'tgl_pinjam' => '2026-11-18',
                'status' => 'Dikembalikan',
                'denda' => 0
            ]
        ];

        if ($status !== 'Semua') {
            return array_values(array_filter($semua_data, function ($item) use ($status) {
                return $item['status'] === $status;
            }));
        }

        return $semua_data;
    }

    private function hitungRekap($data)
    {
        $total_denda = 0;
        $belum_kembali = 0;

        foreach ($data as $item) {
            $total_denda += $item['denda'];
            if ($item['status'] === 'Dipinjam' || $item['status'] === 'Terlambat') {
                $belum_kembali++;
            }
        }

        return [
            'total_transaksi' => count($data),
            'belum_kembali' => $belum_kembali,
            'total_denda' => $total_denda
        ];
    }

    // 1. Halaman Utama Laporan Perpustakaan (/perpus/laporan)
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $peminjaman = $this->ambilDataPeminjaman($status);
        $rekap = $this->hitungRekap($peminjaman);

        return view('perpus_laporan_index', [
            'peminjaman' => $peminjaman,
            'status_aktif' => $status,
            'rekap' => $rekap
        ]);
    }

    // 2. Export Laporan ke PDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');
        $peminjaman = $this->ambilDataPeminjaman($status);
        $rekap = $this->hitungRekap($peminjaman);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'peminjaman' => $peminjaman,
            'status_aktif' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Perpus-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Laporan ke Excel / CSV UTF-8 BOM (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $peminjaman = $this->ambilDataPeminjaman($status);
        $rekap = $this->hitungRekap($peminjaman);

        $nama_file = 'Laporan-Perpus-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($peminjaman, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar kolom terbaca rapi di Microsoft Excel & Google Sheets
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($handle, ['No', 'Kode Pinjam', 'Nama Peminjam', 'Judul Buku', 'Tanggal Pinjam', 'Status', 'Denda (Rp)'], ';');

            // Isi Data
            $no = 1;
            foreach ($peminjaman as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['peminjam'],
                    $row['judul_buku'],
                    $row['tgl_pinjam'],
                    $row['status'],
                    $row['denda']
                ], ';');
            }

            // Rekapitulasi Total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', '', 'TOTAL TRANSAKSI', $rekap['total_transaksi'] . ' Data'], ';');
            fputcsv($handle, ['', '', '', '', '', 'BUKU BELUM KEMBALI', $rekap['belum_kembali'] . ' Buku'], ';');
            fputcsv($handle, ['', '', '', '', '', 'TOTAL DENDA (RP)', $rekap['total_denda']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}