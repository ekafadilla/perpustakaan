@extends('layouts.app')

@section('title', 'Dokumentasi API')
@section('page-title', 'Dokumentasi API')
@section('breadcrumb', 'Dokumentasi API')

@section('content')

<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plug mr-2"></i> Informasi Dasar</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3 mb-md-0">
                <small class="text-muted d-block mb-1">Base URL</small>
                <span class="endpoint-path">{{ url('/api') }}</span>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block mb-1">Format Data</small>
                <span class="pink-label">JSON</span>
                <span class="text-muted ml-2">Gunakan header <code>Accept: application/json</code></span>
            </div>
        </div>
    </div>
</div>

{{-- GET --}}
<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="method-badge method-get mr-2">GET</span>
            <span class="endpoint-path">/api/buku</span>
        </h3>
        <div class="card-tools">
            <button type="button" id="btnCobaApi" class="btn btn-pink btn-sm">
                <i class="fas fa-play mr-1"></i> Coba Sekarang
            </button>
        </div>
    </div>
    <div class="card-body">
        <p>Menampilkan seluruh data buku beserta kategorinya.</p>
        <pre class="code-block" id="hasilCobaApi">{
  "success": true,
  "message": "Data buku berhasil diambil.",
  "data": [
    {
      "kd_buku": 1,
      "judul_buku": "Belajar Laravel",
      "tahun_terbit": 2024,
      "kd_kategori": "K01",
      "kategori": { "kd_kategori": "K01", "nama_kategori": "Pemrograman" }
    }
  ]
}</pre>
    </div>
</div>

{{-- POST --}}
<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="method-badge method-post mr-2">POST</span>
            <span class="endpoint-path">/api/buku</span>
        </h3>
    </div>
    <div class="card-body">
        <p>Menambah buku baru. Respons sukses: <span class="pink-label">201 Created</span>, validasi gagal: <span class="pink-label">422</span>.</p>
        <small class="text-muted d-block mb-2">Body (JSON)</small>
        <pre class="code-block">{
  "judul_buku": "Dasar Jaringan Komputer",
  "tahun_terbit": 2023,
  "kd_kategori": "K02"
}</pre>
    </div>
</div>

{{-- PUT --}}
<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="method-badge method-put mr-2">PUT</span>
            <span class="endpoint-path">/api/buku/update/{id}</span>
        </h3>
    </div>
    <div class="card-body">
        <p>Mengubah data buku berdasarkan <code>kd_buku</code>. Respons gagal: <span class="pink-label">404</span> jika data tidak ditemukan, <span class="pink-label">422</span> jika validasi gagal.</p>
        <small class="text-muted d-block mb-2">Body (JSON)</small>
        <pre class="code-block">{
  "judul_buku": "Dasar Jaringan Komputer (Edisi 2)",
  "tahun_terbit": 2024,
  "kd_kategori": "K02"
}</pre>
    </div>
</div>

{{-- DELETE --}}
<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <span class="method-badge method-delete mr-2">DELETE</span>
            <span class="endpoint-path">/api/buku/destroy/{id}</span>
        </h3>
    </div>
    <div class="card-body">
        <p>Menghapus buku berdasarkan <code>kd_buku</code>.</p>
        <pre class="code-block">{
  "success": true,
  "message": "Data buku berhasil dihapus."
}</pre>
    </div>
</div>

@endsection

@push('scripts')
<script>
$('#btnCobaApi').on('click', function () {
    var $btn = $(this).prop('disabled', true);
    var $out = $('#hasilCobaApi').text('Memuat data...');

    fetch('{{ url('/api/buku') }}', { headers: { 'Accept': 'application/json' } })
        .then(function (res) { return res.json(); })
        .then(function (json) { $out.text(JSON.stringify(json, null, 2)); })
        .catch(function () { $out.text('Gagal memanggil API. Pastikan server berjalan.'); })
        .finally(function () { $btn.prop('disabled', false); });
});
</script>
@endpush
