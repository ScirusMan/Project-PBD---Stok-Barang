@extends('layouts.app')

@section('title', 'Tambah Pengadaan')
@section('page-heading', 'Tambah Pengadaan')

@section('content')

<div class="card p-4">
    <form action="{{ route('pengadaan.store') }}" method="POST">
        @csrf

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Vendor</label>
            <select name="vendor_idvendor" class="form-select" required>
                <option value="">Pilih Vendor</option>
                @foreach($vendor as $v)
                    <option value="{{ $v->idvendor }}"
                        {{ old('vendor_idvendor') == $v->idvendor ? 'selected' : '' }}>
                        {{ $v->nama_vendor }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Barang</label>
            <select name="idbarang" class="form-select" required>
                <option value="">Pilih Barang</option>
                @foreach($barang as $b)
                    <option value="{{ $b->idbarang }}"
                        {{ old('idbarang') == $b->idbarang ? 'selected' : '' }}>
                        {{ $b->nama }} - Rp{{ number_format($b->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Satuan</label>
            <input type="number" name="harga_satuan"
                class="form-control" min="0.01" step="0.01"
                value="{{ old('harga_satuan', 79000) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah"
                class="form-control" min="0.001" step="0.001"
                value="{{ old('jumlah', 1) }}" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Pengadaan
            </button>

            <a href="{{ route('pengadaan') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection
