@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-heading', 'Dashboard Kasir')

@section('content')

<div class="row g-4">

    {{-- Sambutan --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge text-bg-primary mb-3">
                            <i class="bi bi-person-badge me-1"></i> Area Kasir
                        </span>

                        <h3 class="fw-bold mb-2">
                            Selamat datang, {{ session('username') }}!
                        </h3>

                        <p class="text-secondary mb-4">
                            Selamat bekerja. Silakan gunakan menu penjualan
                            untuk melayani transaksi pelanggan.
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
                                <i class="bi bi-cart-plus me-2"></i>
                                Transaksi Baru
                            </a>

                            <a href="{{ route('penjualan') }}" class="btn btn-outline-primary">
                                <i class="bi bi-receipt me-2"></i>
                                Riwayat Penjualan
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 text-center mt-4 mt-lg-0">
                        <i class="bi bi-shop text-primary" style="font-size: 100px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Transaksi Baru --}}
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-block p-3 mb-3">
                    <i class="bi bi-cart-plus fs-2"></i>
                </div>

                <h5 class="fw-bold">Transaksi Baru</h5>
                <p class="text-secondary">
                    Input transaksi penjualan pelanggan.
                </p>

                <a href="{{ route('penjualan.create') }}" class="btn btn-primary w-100">
                    Buat Transaksi
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Menu Riwayat --}}
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-success bg-opacity-10 text-success d-inline-block p-3 mb-3">
                    <i class="bi bi-receipt fs-2"></i>
                </div>

                <h5 class="fw-bold">Riwayat Penjualan</h5>
                <p class="text-secondary">
                    Lihat daftar transaksi penjualan yang sudah tercatat.
                </p>

                <a href="{{ route('penjualan') }}" class="btn btn-outline-success w-100">
                    Lihat Riwayat
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Akses Kasir --}}
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-info bg-opacity-10 text-info d-inline-block p-3 mb-3">
                    <i class="bi bi-shield-check fs-2"></i>
                </div>

                <h5 class="fw-bold">Akses Kasir</h5>
                <p class="text-secondary">
                    Halaman ini merupakan area khusus pengguna dengan peran Kasir.
                </p>

                <span class="badge text-bg-success">Akses Aktif</span>
            </div>
        </div>
    </div>

</div>

@endsection
