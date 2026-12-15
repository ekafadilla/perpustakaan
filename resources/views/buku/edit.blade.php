@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')
@section('breadcrumb', 'Edit Buku')

@section('content')

<div class="row">
    <div class="col-12">

        <div class="card card-warning card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-1"></i>
                    Form Edit Buku
                </h3>
            </div>

            <form action="{{ route('buku.update', $buku->kd_buku) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="form-group">
                        <label>Kode Buku</label>

                        <input type="text"
                               class="form-control"
                               value="BK-{{ str_pad($buku->kd_buku, 4, '0', STR_PAD_LEFT) }}"
                               readonly>
                    </div>

                    <div class="form-group">
                        <label>Judul Buku</label>

                        <input type="text"
                               name="judul_buku"
                               class="form-control"
                               value="{{ old('judul_buku', $buku->judul_buku) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tahun Terbit</label>

                        <input type="number"
                               name="tahun_terbit"
                               class="form-control"
                               min="1000"
                               max="{{ date('Y') }}"
                               value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kategori Buku</label>

                        <select name="kd_kategori" class="form-control" required>

                            @foreach($kategori as $item)
                                <option value="{{ $item->kd_kategori }}"
                                    {{ old('kd_kategori', $buku->kd_kategori) == $item->kd_kategori ? 'selected' : '' }}>
                                    {{ $item->kd_kategori }} - {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
