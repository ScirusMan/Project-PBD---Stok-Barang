@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Admin')

@section('content')

{{-- Kartu Statistik --}}
<div class="row g-4 mb-4">

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-2">Total Barang</p>
                    <h3 class="fw-bold mb-0">{{ number_format($totalBarang) }}</h3>
                </div>
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-2">Stok Menipis</p>
                    <h3 class="fw-bold text-warning mb-0">{{ number_format($stokMenipis) }}</h3>
                </div>
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-exclamation-triangle fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-2">Barang Habis</p>
                    <h3 class="fw-bold text-danger mb-0">{{ number_format($stokHabis) }}</h3>
                </div>
                <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-x-circle fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-2">Penjualan Hari Ini</p>
                    <h4 class="fw-bold text-success mb-0">
                        Rp{{ number_format($todaySales, 0, ',', '.') }}
                    </h4>
                </div>
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Tabel dan Ringkasan --}}
<div class="row g-4">

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Stok Perlu Diperhatikan</h5>
                        <small class="text-secondary">Daftar barang dengan kondisi stok terkini</small>
                    </div>
                    <a href="{{ route('stok') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse($stokRingkas as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>{{ number_format($item->stok_akhir, 3) }}</td>
                                    <td>
                                        @if($item->stok_akhir <= 0)
                                            <span class="badge rounded-pill text-bg-danger">Habis</span>
                                        @elseif($item->stok_akhir <= 5)
                                            <span class="badge rounded-pill text-bg-warning">Menipis</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-success">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Belum ada data stok.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="mb-4">
                    <h5 class="fw-bold mb-1">Ringkasan Pengadaan</h5>
                    <small class="text-secondary">Aktivitas pengadaan bulan ini</small>
                </div>

                <div class="rounded-3 bg-primary bg-opacity-10 p-4 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-cart-check fs-1 text-primary"></i>
                        <div>
                            <h3 class="fw-bold mb-0">{{ $purchaseCount }}</h3>
                            <small class="text-secondary">Total Transaksi</small>
                        </div>
                    </div>
                </div>

                <a href="{{ route('barang.create') }}" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Barang
                </a>

                <a href="{{ route('stok') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-boxes me-2"></i>Lihat Data Stok
                </a>

            </div>
        </div>
    </div>

</div>

@endsection