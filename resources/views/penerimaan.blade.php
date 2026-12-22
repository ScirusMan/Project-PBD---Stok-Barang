@extends('layouts.app')

@section('title', 'Penerimaan')
@section('page-heading', 'Penerimaan Barang')

@section('content')
<div class="card p-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">Data Penerimaan Barang</h5>
            <small class="text-muted">Daftar barang yang sudah diterima dari pengadaan.</small>
        </div>

        <a href="{{ route('penerimaan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Penerimaan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID Penerimaan</th>
                    <th>Tanggal</th>
                    <th>ID Pengadaan</th>
                    <th>Barang</th>
                    <th>Jumlah Diterima</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $r)
                    <tr>
                        <td>{{ $r->idpenerimaan }}</td>
                        <td>{{ $r->tanggal }}</td>
                        <td>{{ $r->idpengadaan }}</td>
                        <td>{{ $r->nama_barang }}</td>
                        <td>{{ $r->jumlah_terima }}</td>
                        <td>Rp{{ number_format($r->harga_satuan_terima, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($r->sub_total_terima, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data penerimaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $data->links() }}

</div>
@endsection
