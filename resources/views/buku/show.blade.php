@extends('layouts.app')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')
@section('breadcrumb', 'Detail Buku')

@section('content')

<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Informasi Buku</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="30%">Kode Buku</th>
                <td>BK-{{ str_pad($buku->kd_buku, 4, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <th>Judul Buku</th>
                <td>{{ $buku->judul_buku }}</td>
            </tr>
            <tr>
                <th>Tahun Terbit</th>
                <td>{{ $buku->tahun_terbit }}</td>
            </tr>
            <tr>
                <th>Kode Kategori</th>
                <td>{{ $buku->kd_kategori }}</td>
            </tr>
            <tr>
                <th>Nama Kategori</th>
                <td>{{ $buku->kategori->nama_kategori }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer">
        <a href="{{ route('buku.edit', $buku->kd_buku) }}"
           class="btn btn-warning">
            Edit
        </a>

        <a href="{{ route('buku.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

@endsection
