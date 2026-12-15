<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();

        $totalKategori = Kategori::count();

        $kategoriTerpakai = Kategori::has('buku')->count();

        $tahunTerbaru = Buku::max('tahun_terbit');

        $statistikKategori = Kategori::withCount('buku')
            ->orderBy('nama_kategori')
            ->get();

        $bukuTerbaru = Buku::with('kategori')
            ->orderByDesc('kd_buku')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBuku',
            'totalKategori',
            'kategoriTerpakai',
            'tahunTerbaru',
            'statistikKategori',
            'bukuTerbaru'
        ));
    }
}