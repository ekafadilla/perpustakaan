@extends('layouts.app')

@section('title', 'Kategori Buku')
@section('page-title', 'Kategori Buku')
@section('breadcrumb', 'Kategori')

@section('content')

<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-tags mr-2"></i> Daftar Kategori
        </h3>

        <div class="card-tools">
            <a href="{{ route('kategori.create') }}" class="btn btn-pink btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Kategori
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">
        <table id="tabelKategori" class="table modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($kategori as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="pink-label">{{ $item->kd_kategori }}</span></td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->buku_count }} buku</td>
                    <td>
                        <a href="{{ route('kategori.edit', $item->kd_kategori) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('kategori.destroy', $item->kd_kategori) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function () {
    $('#tabelKategori').DataTable({
        pageLength: 10,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada kategori',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Selanjutnya',
                previous: 'Sebelumnya'
            }
        }
    });
});
</script>
@endpush