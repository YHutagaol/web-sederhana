<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // 1. Menampilkan seluruh daftar lab dan akumulasi total unit PC
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'filter_aktif' => 'Semua Lab',
            'data_lab' => $daftar_lab,
            'total_pc' => $total_pc
        ]);
    }

    // 2. Menampilkan detail satu lab berdasarkan kode_lab
    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // 3. Memfilter daftar lab berdasarkan status dari URL
    public function statusLab($status = 'Tersedia')
    {
        // Penyesuaian parameter URL 'Maintenance' agar cocok dengan data 'Sedang Maintenance'
        $status_dicari = (strtolower($status) === 'maintenance') ? 'Sedang Maintenance' : $status;

        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status_dicari);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucwords($status_dicari),
            'filter_aktif' => ucwords($status_dicari),
            'data_lab' => $daftar_lab,
            'total_pc' => $total_pc
        ]);
    }
}