@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

<div class="welcome-banner mb-4">
    <div>
        <span class="welcome-label">SELAMAT DATANG DI E-PERPUS</span>
        <h2>Kelola Perpustakaan Lebih Mudah</h2>
        <p>Pantau koleksi dan informasi buku dalam satu tempat.</p>
    </div>
    <div class="welcome-icon">
        <i class="fas fa-book-open"></i>
    </div>
</div>

<div class="row">

    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-pink">
            <div>
                <p>Total Buku</p>
                <h2>{{ $totalBuku }}</h2>
                <span>Koleksi perpustakaan</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-purple">
            <div>
                <p>Total Kategori</p>
                <h2>{{ $totalKategori }}</h2>
                <span>Kategori tersedia</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-blue">
            <div>
                <p>Kategori Terpakai</p>
                <h2>{{ $kategoriTerpakai }}</h2>
                <span>Kategori memiliki buku</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-card stat-orange">
            <div>
                <p>Tahun Terbit Terbaru</p>
                <h2>{{ $tahunTerbaru ?: '-' }}</h2>
                <span>Tahun koleksi terbaru</span>
            </div>
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-lg-7">
        <div class="card modern-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-2"></i>
                    Statistik Buku per Kategori
                </h3>
            </div>

            <div class="card-body">
                @if($totalBuku > 0)
                    <div style="height:300px">
                        <canvas id="chartKategori"></canvas>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-chart-pie"></i>
                        <h5>Belum Ada Data Buku</h5>
                        <p>Tambahkan buku untuk melihat statistik kategori.</p>
                        <a href="{{ route('buku.create') }}" class="btn btn-pink">
                            <i class="fas fa-plus mr-1"></i> Tambah Buku
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card modern-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-layer-group mr-2"></i>
                    Ringkasan Kategori
                </h3>
            </div>

            <div class="card-body">
                @forelse($statistikKategori as $item)
                    <div class="category-summary">
                        <div class="category-symbol">
                            <i class="fas fa-bookmark"></i>
                        </div>
                        <div class="category-info">
                            <strong>{{ $item->nama_kategori }}</strong>
                            <small>{{ $item->kd_kategori }}</small>
                        </div>
                        <span class="category-count">
                            {{ $item->buku_count }} buku
                        </span>
                    </div>
                @empty
                    <p class="text-muted text-center">Belum ada kategori.</p>
                @endforelse

                <a href="{{ route('kategori.index') }}" class="btn btn-light-pink btn-block mt-3">
                    Kelola Kategori <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

</div>

<div class="card modern-card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-clock mr-2"></i>
            Buku Terbaru Ditambahkan
        </h3>

        <div class="card-tools">
            <a href="{{ route('buku.index') }}" class="btn btn-pink btn-sm">
                Lihat Semua
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">
        <table class="table modern-table">
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bukuTerbaru as $item)
                    <tr>
                        <td>BK-{{ str_pad($item->kd_buku, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $item->judul_buku }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>
                            <span class="pink-label">
                                {{ $item->kategori->nama_kategori }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('buku.show', $item->kd_buku) }}"
                               class="btn btn-sm btn-outline-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada buku yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
@if($totalBuku > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const kategoriLabels = @json($statistikKategori->pluck('nama_kategori'));
const kategoriData = @json($statistikKategori->pluck('buku_count'));

new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: kategoriLabels,
        datasets: [{
            data: kategoriData,
            backgroundColor: [
                '#ec4899',
                '#8b5cf6',
                '#38bdf8',
                '#f59e0b',
                '#34d399',
                '#f472b6'
            ],
            borderWidth: 3,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        cutout: '65%'
    }
});
</script>
@endif
@endpush