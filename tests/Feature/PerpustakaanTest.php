<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    public function test_halaman_peminjaman_perpustakaan_dapat_diakses(): void
    {
        $response = $this->get('/perpus/peminjaman');
        $response->assertStatus(200);
        $response->assertSee('Sistem Peminjaman Buku Perpustakaan');
        $response->assertSee('Pemrograman Web Lanjut dengan Laravel');
    }

   public function test_peminjaman_buku_stok_tersedia_berhasil(): void
{
    $response = $this->get('/perpus/peminjaman/proses/BK-001?jumlah=2');
    $response->assertStatus(200);
    $response->assertSee('Peminjaman Berhasil Diproses');
    $response->assertSee('3 eksemplar');
}

    public function test_error_handling_saat_stok_buku_habis(): void
    {
        $response = $this->get('/perpus/peminjaman/proses/BK-003');
        $response->assertStatus(200);
        $response->assertSee('Stok buku habis');
    }

    public function test_error_handling_saat_jumlah_pinjam_negatif(): void
    {
        $response = $this->get('/perpus/peminjaman/proses/BK-001?jumlah=-2');
        $response->assertStatus(200);
        $response->assertSee('minimal 1 eksemplar');
    }

    public function test_kode_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/perpus/peminjaman/proses/BK-999');
        $response->assertStatus(404);
    }
}