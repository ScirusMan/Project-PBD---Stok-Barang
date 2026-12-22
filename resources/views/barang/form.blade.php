@extends('layouts.app')
@section('title', $barang ? 'Edit Barang' : 'Tambah Barang')
@section('page-heading', $barang ? 'Edit Barang' : 'Tambah Barang')
@section('content')
<div class="card p-4" style="max-width:720px">
<form method="POST" action="{{ $barang ? route('barang.update', $barang->idbarang) : route('barang.store') }}">
    @csrf @if($barang) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Nama Barang</label><input class="form-control" name="nama" value="{{ old('nama', $barang->nama ?? '') }}" required maxlength="100"></div>
    <div class="mb-3"><label class="form-label">Jenis</label><input class="form-control" name="jenis" value="{{ old('jenis', $barang->jenis ?? '') }}" required maxlength="1" placeholder="Kode jenis (1 karakter)"></div>
    <div class="mb-3"><label class="form-label">Satuan</label><select class="form-select" name="idsatuan" required><option value="">-- Pilih satuan --</option>@foreach($satuan as $s)<option value="{{ $s->idsatuan }}" @selected(old('idsatuan', $barang->idsatuan ?? '') == $s->idsatuan)>{{ $s->nama_satuan }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Harga</label><input type="number" class="form-control" name="harga" min="0" step="0.01" value="{{ old('harga', $barang->harga ?? 0) }}" required></div>
    <div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="1" @selected(old('status', $barang->status ?? 1) == 1)>Aktif</option><option value="0" @selected(old('status', $barang->status ?? 1) == 0)>Nonaktif</option></select></div>
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <div class="d-flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('barang.index') }}" class="btn btn-light">Batal</a></div>
</form>
</div>
@endsection
