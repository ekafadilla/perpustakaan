<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $semuaKategori = Kategori::orderBy('nama_kategori')->get();

        $kategori = Kategori::with(['buku' => function ($query) {
                $query->orderBy('tahun_terbit', 'desc')
                      ->orderBy('judul_buku');
            }])
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('kd_kategori', $request->kategori);
            })
            ->orderBy('nama_kategori')
            ->get();

        $totalBuku = $kategori->sum(fn ($item) => $item->buku->count());
        $tanggalCetak = now()->translatedFormat('d F Y, H:i');

        return view('laporan.index', compact(
            'semuaKategori',
            'kategori',
            'totalBuku',
            'tanggalCetak'
        ));
    }
}
