@extends('layouts.app')

@section('title', 'Tambah Penerimaan')
@section('page-heading', 'Tambah Penerimaan Barang')

@section('content')

<div class="card p-4">

    <div class="mb-4">
        <h5 class="mb-1">Form Penerimaan Barang</h5>
        <small class="text-muted">
            Catat barang yang sudah diterima dari pengadaan.
        </small>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="formPenerimaan"
          action="{{ route('penerimaan.store') }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="submission_token"
               value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label">Pengadaan dan Barang</label>

            <select name="idpengadaan"
                    id="idpengadaan"
                    class="form-select"
                    required>

                <option value="">-- Pilih Pengadaan --</option>

                @foreach($opsi as $item)
                    <option
                        value="{{ $item->idpengadaan }}"
                        data-barang="{{ $item->barang_idbarang }}"
                        data-nama="{{ $item->nama_barang }}"
                        data-harga="{{ $item->harga_satuan }}"
                        data-sisa="{{ $item->jumlah_pesan - $item->jumlah_diterima }}"
                        {{ old('idpengadaan') == $item->idpengadaan &&
                           old('barang_idbarang') == $item->barang_idbarang ? 'selected' : '' }}
                    >
                        #{{ $item->idpengadaan }}
                        - {{ $item->nama_vendor }}
                        - {{ $item->nama_barang }}
                        (Sisa: {{ $item->jumlah_pesan - $item->jumlah_diterima }})
                    </option>
                @endforeach

            </select>
        </div>

        <input type="hidden"
               name="barang_idbarang"
               id="barang_idbarang"
               value="{{ old('barang_idbarang') }}">

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text"
                   id="nama_barang"
                   class="form-control"
                   readonly
                   placeholder="Barang akan terisi otomatis">
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Satuan</label>
            <input type="text"
                   id="harga_satuan"
                   class="form-control"
                   readonly
                   placeholder="Harga akan terisi otomatis">
        </div>

        <div class="mb-3">
            <label class="form-label">Sisa Pesanan</label>
            <input type="text"
                   id="sisa_pesanan"
                   class="form-control"
                   readonly
                   placeholder="Sisa pesanan">
        </div>

        <div class="mb-4">
            <label class="form-label">Jumlah Diterima</label>
            <input type="number"
                   name="jumlah_terima"
                   id="jumlah_terima"
                   class="form-control"
                   step="0.001"
                   min="0.001"
                   value="{{ old('jumlah_terima') }}"
                   placeholder="Masukkan jumlah barang diterima"
                   required>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('penerimaan') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit"
                    id="btnSimpan"
                    class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Penerimaan
            </button>
        </div>

    </form>
</div>

<script>
    const pilihan = document.getElementById('idpengadaan');
    const form = document.getElementById('formPenerimaan');
    const tombol = document.getElementById('btnSimpan');
    const jumlahInput = document.getElementById('jumlah_terima');

    function isiBarang() {
        const option = pilihan.options[pilihan.selectedIndex];

        if (!option || !option.value) {
            document.getElementById('barang_idbarang').value = '';
            document.getElementById('nama_barang').value = '';
            document.getElementById('harga_satuan').value = '';
            document.getElementById('sisa_pesanan').value = '';
            jumlahInput.removeAttribute('max');
            return;
        }

        const sisa = Number(option.dataset.sisa);

        document.getElementById('barang_idbarang').value =
            option.dataset.barang;

        document.getElementById('nama_barang').value =
            option.dataset.nama;

        document.getElementById('harga_satuan').value =
            'Rp' + Number(option.dataset.harga).toLocaleString('id-ID');

        document.getElementById('sisa_pesanan').value = sisa;

        jumlahInput.max = sisa;
    }

    pilihan.addEventListener('change', isiBarang);

    isiBarang();

    // Mencegah tombol diklik berkali-kali
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            return;
        }

        if (tombol.disabled) {
            event.preventDefault();
            return;
        }

        tombol.disabled = true;
        tombol.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
    });
</script>

@endsection
