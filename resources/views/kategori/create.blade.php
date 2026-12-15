@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')
@section('breadcrumb', 'Tambah Kategori')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card modern-card">
            <div class="card-header">
                <h3 class="card-title">Form Kategori Baru</h3>
            </div>

            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="form-group">
                        <label>Kode Kategori</label>
                        <input type="text"
                               name="kd_kategori"
                               class="form-control"
                               maxlength="10"
                               placeholder="Contoh: K03"
                               value="{{ old('kd_kategori') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text"
                               name="nama_kategori"
                               class="form-control"
                               maxlength="100"
                               placeholder="Masukkan nama kategori"
                               value="{{ old('nama_kategori') }}"
                               required>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="btn btn-pink" type="submit">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-light">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection