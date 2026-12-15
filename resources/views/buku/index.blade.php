@extends('layouts.app')

@section('title', 'Data Buku')
@section('page-title', 'Data Buku')
@section('breadcrumb', 'Data Buku')

@section('content')

{{-- STATISTIK --}}
<div class="row">

    <div class="col-lg-4 col-md-6">
        <div class="stat-card stat-pink">
            <div>
                <p>Total Buku</p>
                <h2>{{ $totalBuku }}</h2>
                <span>Seluruh koleksi perpustakaan</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="stat-card stat-purple">
            <div>
                <p>Kategori Digunakan</p>
                <h2>{{ $totalKategoriTerpakai }}</h2>
                <span>Kategori yang memiliki buku</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="stat-card stat-blue">
            <div>
                <p>Tahun Terbit Terbaru</p>
                <h2>{{ $tahunTerbaru ?: '-' }}</h2>
                <span>Tahun koleksi terbaru</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-calendar"></i>
            </div>
        </div>
    </div>

</div>

{{-- FILTER --}}
<div class="card modern-card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>
            Filter Data Buku
        </h3>
    </div>

    <div class="card-body">

        <form action="{{ route('buku.index') }}" method="GET">

            <div class="row align-items-end">

                <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label>Kategori Buku</label>

                        <select name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>

                            @foreach($kategori as $item)
                                <option value="{{ $item->kd_kategori }}"
                                    {{ request('kategori') == $item->kd_kategori ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label>Tahun Terbit</label>

                        <select name="tahun" class="form-control">
                            <option value="">Semua Tahun</option>

                            @foreach($tahunList as $tahun)
                                <option value="{{ $tahun }}"
                                    {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-3">

                    <button type="submit" class="btn btn-pink">
                        <i class="fas fa-search mr-1"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('buku.index') }}"
                       class="btn btn-light">
                        <i class="fas fa-sync-alt mr-1"></i>
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>
</div>

{{-- TABEL BUKU --}}
<div class="card modern-card">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-table mr-2"></i>
            Daftar Koleksi Buku
        </h3>

        <div class="card-tools">
            <a href="{{ route('buku.create') }}" class="btn btn-pink btn-sm">
                <i class="fas fa-plus mr-1"></i>
                Tambah Buku
            </a>
        </div>

    </div>

    <div class="card-body">

        @if(request()->filled('kategori') || request()->filled('tahun'))
            <div class="alert alert-success">
                <i class="fas fa-filter mr-1"></i>
                Filter sedang aktif.
                Hasil ditemukan: <strong>{{ $buku->count() }} buku</strong>.
            </div>
        @endif

        <div class="table-responsive">

            <table id="tabelBuku" class="table modern-table table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($buku as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="pink-label">
                                BK-{{ str_pad($item->kd_buku, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>{{ $item->judul_buku }}</td>

                        <td>{{ $item->tahun_terbit }}</td>

                        <td>
                            <span class="pink-label">
                                {{ $item->nama_kategori }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex">

                                <a href="{{ route('buku.show', $item->kd_buku) }}"
                                   class="btn btn-info btn-sm mr-1"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('buku.edit', $item->kd_buku) }}"
                                   class="btn btn-warning btn-sm mr-1"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('buku.destroy', $item->kd_buku) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <div class="card-footer text-muted">
        Menampilkan data koleksi buku perpustakaan.
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {

    $('#tabelBuku').DataTable({

        responsive: true,
        autoWidth: false,
        pageLength: 10,

        language: {
            search: "Cari buku:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            zeroRecords: "Data buku tidak ditemukan",
            emptyTable: "Belum ada data buku",

            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }

    });

});
</script>
@endpush