@extends('layouts.app')
@section('title', 'Penjualan')
@section('page-heading', 'Detail Penjualan')
@section('content')
<div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>ID Penjualan</th><th>Tanggal</th><th>Barang</th><th>Harga</th><th>Jumlah</th><th>Subtotal Item</th><th>Total Transaksi</th></tr></thead><tbody>
@forelse($data as $r)<tr><td>{{ $r->idpenjualan }}</td><td>{{ $r->tanggal }}</td><td>{{ $r->nama_barang }}</td><td>Rp{{ number_format($r->harga_satuan,0,',','.') }}</td><td>{{ $r->jumlah }}</td><td>Rp{{ number_format($r->subtotal,0,',','.') }}</td><td>Rp{{ number_format($r->total_transaksi,0,',','.') }}</td></tr>@empty<tr><td colspan="7">Belum ada data penjualan.</td></tr>@endforelse
</tbody></table></div>{{ $data->links() }}</div>
@endsection
