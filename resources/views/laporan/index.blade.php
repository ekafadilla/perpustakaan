@extends('layouts.app')

@section('title', 'Laporan Koleksi')
@section('page-title', 'Laporan Koleksi Buku')
@section('breadcrumb', 'Laporan')

@section('content')

<div class="card modern-card no-print">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i> Filter Laporan
        </h3>
    </div>

    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-lg-5 col-md-6">
                    <div class="form-group">
                        <label>Kategori Buku</label>
                        <select name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($semuaKategori as $item)
                                <option value="{{ $item->kd_kategori }}"
                                    {{ request('kategori') == $item->kd_kategori ? 'selected' : '' }}>
                                    {{ $item->kd_kategori }} - {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-7 col-md-6 mb-3">
                    <button type="submit" class="btn btn-pink">
                        <i class="fas fa-search mr-1"></i> Tampilkan
                    </button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-light">
                        <i class="fas fa-sync-alt mr-1"></i> Reset
                    </a>
                    <button type="button" class="btn btn-pink ml-1" onclick="window.print()">
                        <i class="fas fa-print mr-1"></i> Cetak Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-alt mr-2"></i>
            Laporan Koleksi Buku Perpustakaan
        </h3>
        <div class="card-tools text-muted" style="font-size:11px">
            Dicetak: {{ $tanggalCetak }}
        </div>
    </div>

    <div class="card-body">
        <p class="mb-0">
            Total koleksi pada laporan ini:
            <strong>{{ $totalBuku }} buku</strong>
            dalam <strong>{{ $kategori->count() }} kategori</strong>.
        </p>
    </div>
</div>

@forelse($kategori as $kat)
    <div class="card modern-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-bookmark mr-2"></i>
                {{ $kat->nama_kategori }}
                <span class="pink-label ml-2">{{ $kat->kd_kategori }}</span>
            </h3>
            <div class="card-tools">
                <span class="category-count">{{ $kat->buku->count() }} buku</span>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table modern-table mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th style="width:130px">Kode Buku</th>
                        <th>Judul Buku</th>
                        <th style="width:140px">Tahun Terbit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kat->buku as $buku)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>BK-{{ str_pad($buku->kd_buku, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $buku->judul_buku }}</td>
                            <td>{{ $buku->tahun_terbit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada buku pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="card modern-card">
        <div class="card-body">
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h5>Data Tidak Ditemukan</h5>
                <p>Belum ada kategori yang dapat ditampilkan pada laporan.</p>
            </div>
        </div>
    </div>
@endforelse

@endsection
