@extends('layouts.app')

@section('title', 'Laporan Stok')
@section('page-heading', 'Laporan Stok')

@section('content')

<div class="card border-0 shadow-sm p-3">

    <p class="text-secondary">
        Data dihasilkan melalui <code>CALL sp_laporan_stok()</code>.
    </p>

    <div class="table-responsive">
        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Barang</th>
                    <th>Satuan</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $r)
                    <tr>
                        <td>{{ $r->idbarang }}</td>
                        <td>{{ $r->nama_barang }}</td>
                        <td>{{ $r->nama_satuan }}</td>

                        <td>{{ number_format((float) $r->total_masuk, 0, ',', '.') }}</td>

                        <td>{{ number_format((float) $r->total_keluar, 0, ',', '.') }}</td>

                        <td class="fw-bold">
                            {{ number_format((float) $r->stok_tersedia, 0, ',', '.') }}
                        </td>

                        <td>{{ $r->status_stok }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
