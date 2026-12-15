@extends('layouts.app')

@section('title', 'Tentang Aplikasi')
@section('page-title', 'Tentang Aplikasi')
@section('breadcrumb', 'Tentang')

@section('content')

<div class="welcome-banner mb-4">
    <div>
        <span class="welcome-label">E-PERPUS</span>
        <h2>Sistem Manajemen Data Buku Perpustakaan</h2>
        <p>Pencatatan buku berdasarkan kategori melalui halaman admin, lengkap dengan RESTful API.</p>
    </div>
    <div class="welcome-icon">
        <i class="fas fa-book-open"></i>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card modern-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-star mr-2"></i> Fitur Utama</h3>
            </div>
            <div class="card-body">

                <div class="info-tile">
                    <div class="category-symbol"><i class="fas fa-book"></i></div>
                    <div>
                        <strong>CRUD Data Buku</strong>
                        <div class="text-muted">Tampil dengan DataTables, tambah, ubah, dan hapus buku beserta kategorinya.</div>
                    </div>
                </div>

                <div class="info-tile">
                    <div class="category-symbol"><i class="fas fa-tags"></i></div>
                    <div>
                        <strong>Kategori Buku</strong>
                        <div class="text-muted">Kelola kode dan nama kategori yang berelasi dengan tabel buku.</div>
                    </div>
                </div>

                <div class="info-tile">
                    <div class="category-symbol"><i class="fas fa-file-alt"></i></div>
                    <div>
                        <strong>Laporan Koleksi</strong>
                        <div class="text-muted">Rekap buku per kategori yang dapat difilter dan dicetak.</div>
                    </div>
                </div>

                <div class="info-tile">
                    <div class="category-symbol"><i class="fas fa-code"></i></div>
                    <div>
                        <strong>RESTful API</strong>
                        <div class="text-muted">Empat endpoint buku (GET, POST, PUT, DELETE) untuk aplikasi lain.</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card modern-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-layer-group mr-2"></i> Teknologi</h3>
            </div>
            <div class="card-body">
                <table class="table modern-table mb-0">
                    <tbody>
                        <tr><td>Framework</td><td><span class="pink-label">Laravel {{ app()->version() }}</span></td></tr>
                        <tr><td>PHP</td><td><span class="pink-label">{{ PHP_VERSION }}</span></td></tr>
                        <tr><td>Template</td><td><span class="pink-label">AdminLTE 3</span></td></tr>
                        <tr><td>Tabel Data</td><td><span class="pink-label">DataTables</span></td></tr>
                        <tr><td>Database</td><td><span class="pink-label">db_perpustakaan</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
