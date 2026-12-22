@extends('layouts.app')

@section('title', 'Stok Barang')
@section('page-heading', 'Stok Barang')

@section('content')
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Barang</th>
                    <th>Satuan</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Stok Akhir</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($stok as $r)
                <tr>
                    <td>{{ $r->idbarang }}</td>
                    <td>{{ $r->nama }}</td>
                    <td>{{ $r->satuan }}</td>
                    <td>{{ number_format($r->total_masuk, 3) }}</td>
                    <td>{{ number_format($r->total_keluar, 3) }}</td>
                    <td>
                        <strong>{{ number_format($r->stok_akhir, 3) }}</strong>
                    </td>
                    <td>
                        @if($r->stok_akhir <= 0)
                            <span class="badge text-bg-danger">Habis</span>
                        @elseif($r->stok_akhir <= 5)
                            <span class="badge text-bg-warning">Menipis</span>
                        @else
                            <span class="badge text-bg-success">Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada data.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $stok->links() }}
</div>
@endsection
