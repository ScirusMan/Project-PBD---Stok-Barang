@extends('layouts.app')
@section('title', 'Data Barang')
@section('page-heading', 'Data Barang')
@section('content')
<div class="card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
        <form class="d-flex gap-2" method="GET"><input name="q" class="form-control" placeholder="Cari nama barang..." value="{{ request('q') }}"><button class="btn btn-outline-secondary">Cari</button></form>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
    </div>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Satuan</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse($barang as $b)<tr><td>{{ $b->idbarang }}</td><td>{{ $b->nama }}</td><td>{{ $b->jenis }}</td><td>{{ $b->nama_satuan }}</td><td>Rp{{ number_format($b->harga, 0, ',', '.') }}</td><td>@if($b->status)<span class="badge text-bg-success">Aktif</span>@else<span class="badge text-bg-secondary">Nonaktif</span>@endif</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('barang.edit', $b->idbarang) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('barang.destroy', $b->idbarang) }}" onsubmit="return confirm('Nonaktifkan barang ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Nonaktifkan</button></form></td></tr>
    @empty<tr><td colspan="7" class="text-center py-4">Data barang belum tersedia.</td></tr>@endforelse
    </tbody></table></div>
    {{ $barang->links() }}
</div>
@endsection
