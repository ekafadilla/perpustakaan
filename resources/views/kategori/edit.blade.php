@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('breadcrumb', 'Edit Kategori')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card modern-card">
            <div class="card-header">
                <h3 class="card-title">Edit Informasi Kategori</h3>
            </div>

            <form action="{{ route('kategori.update', $kategori->kd_kategori) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="form-group">
                        <label>Kode Kategori</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $kategori->kd_kategori }}"
                               readonly>
                    </div>

                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text"
                               name="nama_kategori"
                               class="form-control"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               required>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="btn btn-pink" type="submit">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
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