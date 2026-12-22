@extends('layouts.app')

@section('title', 'Dashboard Gudang')
@section('page-heading', 'Dashboard Gudang')

@section('content')

<div class="row g-4">

    {{-- Sambutan --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge text-bg-primary mb-3">
                            <i class="bi bi-box-seam me-1"></i> Area Gudang
                        </span>

                        <h3 class="fw-bold mb-2">
                            Selamat datang, {{ session('username') }}!
                        </h3>

                        <p class="text-secondary mb-4">
                            Selamat bekerja. Kelola data barang, stok,
                            pengadaan, dan penerimaan melalui menu berikut.
                        </p>

                        <a href="{{ route('barang.index') }}" class="btn btn-primary">
                            <i class="bi bi-boxes me-2"></i>
                            Buka Data Barang
                        </a>
                    </div>

                    <div class="col-lg-4 text-center mt-4 mt-lg-0">
                        <i class="bi bi-building text-primary" style="font-size: 100px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Gudang --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-block p-3 mb-3">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>

                <h5 class="fw-bold">Data Barang</h5>
                <p class="text-secondary">
                    Mengelola informasi dan data barang supermarket.
                </p>

                <a href="{{ route('barang.index') }}" class="btn btn-outline-primary w-100">
                    Buka Data Barang
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-success bg-opacity-10 text-success d-inline-block p-3 mb-3">
                    <i class="bi bi-clipboard-data fs-2"></i>
                </div>

                <h5 class="fw-bold">Data Stok</h5>
                <p class="text-secondary">
                    Memantau jumlah dan ketersediaan stok barang.
                </p>

                <a href="{{ route('stok') }}" class="btn btn-outline-success w-100">
                    Buka Data Stok
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-inline-block p-3 mb-3">
                    <i class="bi bi-cart-plus fs-2"></i>
                </div>

                <h5 class="fw-bold">Pengadaan</h5>
                <p class="text-secondary">
                    Melihat dan mengelola data pengadaan barang.
                </p>

                <a href="{{ route('pengadaan') }}" class="btn btn-outline-warning w-100">
                    Buka Pengadaan
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="rounded-3 bg-info bg-opacity-10 text-info d-inline-block p-3 mb-3">
                    <i class="bi bi-box-arrow-in-down fs-2"></i>
                </div>

                <h5 class="fw-bold">Penerimaan</h5>
                <p class="text-secondary">
                    Mengelola data penerimaan barang dari vendor.
                </p>

                <a href="{{ route('penerimaan') }}" class="btn btn-outline-info w-100">
                    Buka Penerimaan
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

</div>

@endsection