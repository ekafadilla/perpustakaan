<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query()
            ->join(
                'kategori',
                'buku.kd_kategori',
                '=',
                'kategori.kd_kategori'
            )
            ->select(
                'buku.*',
                'kategori.nama_kategori'
            );

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where(
                'buku.kd_kategori',
                $request->kategori
            );
        }

        // Filter berdasarkan tahun terbit
        if ($request->filled('tahun')) {
            $query->where(
                'buku.tahun_terbit',
                $request->tahun
            );
        }

        $buku = $query
            ->orderByDesc('buku.kd_buku')
            ->get();

        // Pilihan kategori dari database
        $kategori = Kategori::orderBy('nama_kategori')->get();

        // Pilihan tahun otomatis dari data buku
        $tahunList = Buku::query()
            ->select('tahun_terbit')
            ->distinct()
            ->orderByDesc('tahun_terbit')
            ->pluck('tahun_terbit');

        // Statistik keseluruhan, tidak terpengaruh filter
        $totalBuku = Buku::count();
        $totalKategoriTerpakai = Kategori::has('buku')->count();
        $tahunTerbaru = Buku::max('tahun_terbit');

        return view('buku.index', compact(
            'buku',
            'kategori',
            'tahunList',
            'totalBuku',
            'totalKategoriTerpakai',
            'tahunTerbaru'
        ));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:' . date('Y'),
            'kd_kategori' => 'required|exists:kategori,kd_kategori',
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);

        return view('buku.show', compact('buku'));
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:' . date('Y'),
            'kd_kategori' => 'required|exists:kategori,kd_kategori',
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}