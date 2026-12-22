@extends('layouts.app')

@section('title', 'Pengadaan')
@section('page-heading', 'Data Pengadaan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Pengadaan</h4>
            <p class="text-muted mb-0">
                Daftar barang yang telah diajukan dalam pengadaan.
            </p>
        </div>

        <a href="{{ route('pengadaan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Pengadaan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-cart-plus me-2"></i>
                Riwayat Detail Pengadaan
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Vendor</th>
                            <th>Nama Barang</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah Pesan</th>
                            <th>Sudah Diterima</th>
                            <th>Sisa</th>
                            <th>Status</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $r)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">
                                        #{{ $r->idpengadaan }}
                                    </span>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y H:i') }}
                                </td>

                                <td>{{ $r->nama_vendor }}</td>

                                <td class="fw-semibold">
                                    {{ $r->nama_barang }}
                                </td>

                                <td>
                                    Rp{{ number_format($r->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td>{{ $r->jumlah }}</td>

                                <td>{{ $r->jumlah_diterima }}</td>

                                <td>{{ $r->sisa_penerimaan }}</td>

                                <td>
                                    @if($r->sisa_penerimaan <= 0)
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @elseif($r->jumlah_diterima > 0)
                                        <span class="badge bg-warning text-dark">
                                            Sebagian
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Belum Diterima
                                        </span>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format($r->sub_total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada data pengadaan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $data->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
