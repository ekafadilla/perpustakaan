@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('breadcrumb', 'Tambah Buku')

@section('content')

<div class="row">
    <div class="col-12">

        <div class="card card-primary card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle mr-1"></i>
                    Form Tambah Buku
                </h3>
            </div>

            <form action="{{ route('buku.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    <div class="form-group">
                        <label>Judul Buku</label>

                        <input type="text"
                               name="judul_buku"
                               class="form-control"
                               placeholder="Masukkan judul buku"
                               value="{{ old('judul_buku') }}"
                               required>

                    </div>

                    <div class="form-group">
                        <label>Tahun Terbit</label>

                        <input type="number"
                               name="tahun_terbit"
                               class="form-control"
                               placeholder="Contoh: 2024"
                               min="1000"
                               max="{{ date('Y') }}"
                               value="{{ old('tahun_terbit') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kategori Buku</label>

                        <select name="kd_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($kategori as $item)
                                <option value="{{ $item->kd_kategori }}"
                                    {{ old('kd_kategori') == $item->kd_kategori ? 'selected' : '' }}>
                                    {{ $item->kd_kategori }} - {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Buku
                    </button>

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
