@extends('layouts.app')
@section('title', 'Laporan Pengadaan')
@section('page-heading', 'Laporan Pengadaan (Stored Procedure)')
@section('content')
<div class="card p-3 mb-3">
    <form class="row g-2" method="GET">
        <div class="col-md-4"><label class="form-label">Tanggal awal</label><input class="form-control" type="date" name="tanggal_awal" value="{{ $awal }}"></div>
        <div class="col-md-4"><label class="form-label">Tanggal akhir</label><input class="form-control" type="date" name="tanggal_akhir" value="{{ $akhir }}"></div>
        <div class="col-md-4 d-flex align-items-end"><button class="btn btn-primary">Tampilkan</button></div>
    </form>
    <p class="text-secondary mt-2 mb-0">Dijalankan dengan <code>CALL sp_laporan_pengadaan(?, ?)</code>.</p>
</div>
<div class="card p-3"><div class="table-responsive"><table class="table table-striped">
<thead><tr><th>ID</th><th>Tanggal</th><th>Vendor</th><th>User</th><th>Subtotal</th><th>PPN</th><th>Total</th><th>Status</th></tr></thead>
<tbody>@forelse($data as $r)<tr><td>{{ $r->idpengadaan }}</td><td>{{ $r->timestamp }}</td><td>{{ $r->nama_vendor }}</td><td>{{ $r->username }}</td><td>Rp{{ number_format($r->subtotal_nilai, 0, ',', '.') }}</td><td>Rp{{ number_format($r->ppn, 0, ',', '.') }}</td><td>Rp{{ number_format($r->total_nilai, 0, ',', '.') }}</td><td>{{ $r->status }}</td></tr>@empty<tr><td colspan="8">Tidak ada transaksi pada rentang tanggal ini.</td></tr>@endforelse</tbody>
</table></div></div>
@endsection
