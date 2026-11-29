<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusPeminjamanController extends Controller
{
    private $katalog_buku = [
        'BK-001' => [
            'judul' => 'Pemrograman Web Lanjut dengan Laravel',
            'penulis' => 'Septa, S.Kom., M.Kom.',
            'stok' => 5,
            'denda_harian' => 2000
        ],
        'BK-002' => [
            'judul' => 'Basis Data Relasional dan MySQL',
            'penulis' => 'Andi Prasetyo',
            'stok' => 2,
            'denda_harian' => 1500
        ],
        'BK-003' => [
            'judul' => 'Algoritma dan Struktur Data',
            'penulis' => 'Rinaldi Munir',
            'stok' => 0,
            'denda_harian' => 2000
        ]
    ];

    public function index()
    {
        return view('perpus_peminjaman', [
            'buku' => $this->katalog_buku
        ]);
    }

    public function prosesPinjam(Request $request, $kode)
    {
        // 1. Penanganan HTTP 404 jika kode buku tidak ada di katalog
        if (!isset($this->katalog_buku[$kode])) {
            Log::warning("Percobaan akses kode buku tidak terdaftar: {$kode}");
            abort(404, "Buku dengan kode {$kode} tidak ditemukan di katalog perpustakaan.");
        }

        $buku = $this->katalog_buku[$kode];
        $jumlah = (int) $request->query('jumlah', 1);

        // 2. Fitur Debugging cepat via parameter ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi data buku dan jumlah pinjam',
                'kode_buku' => $kode,
                'jumlah_diminta' => $jumlah,
                'detail_buku' => $buku
            ]);
        }

        // 3. Blok Try-Catch untuk menangani kondisi ekstrem / tidak wajar
        try {
            if ($jumlah <= 0) {
                throw new \Exception("Jumlah buku yang dipinjam minimal 1 eksemplar (tidak boleh nol atau negatif).");
            }

            if ($buku['stok'] <= 0) {
                throw new \Exception("Stok buku habis (0 tersedia). Buku '{$buku['judul']}' sedang tidak dapat dipinjam.");
            }

            if ($jumlah > $buku['stok']) {
                throw new \Exception("Jumlah pinjam ({$jumlah}) melebihi sisa stok yang tersedia ({$buku['stok']} eksemplar).");
            }

            $sisa_stok = $buku['stok'] - $jumlah;
            $estimasi_denda_3_hari = $jumlah * $buku['denda_harian'] * 3;

            Log::info("Peminjaman berhasil diproses untuk buku {$kode}", [
                'jumlah' => $jumlah,
                'sisa_stok' => $sisa_stok
            ]);

            return view('perpus_pinjam_hasil', [
                'kode' => $kode,
                'buku' => $buku,
                'jumlah' => $jumlah,
                'sisa_stok' => $sisa_stok,
                'estimasi_denda' => $estimasi_denda_3_hari,
                'pesan_error' => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Gagal memproses peminjaman buku {$kode}: " . $e->getMessage());

            return view('perpus_pinjam_hasil', [
                'kode' => $kode,
                'buku' => $buku,
                'jumlah' => $jumlah,
                'sisa_stok' => $buku['stok'],
                'estimasi_denda' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}