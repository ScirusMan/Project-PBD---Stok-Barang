@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-heading', 'Transaksi Penjualan')

@section('content')

<div class="container-fluid">

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Transaksi belum berhasil.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-cart-plus text-primary me-2"></i>
                Form Transaksi Baru
            </h5>
        </div>

        <div class="card-body p-4">

            {{-- Form Tambah Barang --}}
            <div class="row g-3 align-items-end mb-4">

                <div class="col-md-6">
                    <label for="idbarang" class="form-label fw-semibold">
                        Pilih Barang
                    </label>

                    <select id="idbarang" class="form-select">
                        <option value="">-- Pilih Barang --</option>

                        @foreach ($barang as $item)
                            <option
                                value="{{ $item->idbarang }}"
                                data-nama="{{ $item->nama }}"
                                data-harga="{{ $item->harga_jual }}"
                                data-stok="{{ $item->stok_akhir }}"
                                {{ (float) $item->stok_akhir <= 0 ? 'disabled' : '' }}
                            >
                                {{ $item->nama }}
                                - Stok:
                                {{ number_format((float) $item->stok_akhir, 0, ',', '.') }}
                                {{ $item->satuan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Harga Jual</label>
                    <input
                        type="text"
                        id="harga"
                        class="form-control bg-light"
                        value="Rp 0"
                        readonly
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Stok</label>
                    <input
                        type="text"
                        id="stok"
                        class="form-control bg-light"
                        value="0"
                        readonly
                    >
                </div>

                <div class="col-md-2">
                    <label for="jumlah" class="form-label fw-semibold">
                        Jumlah
                    </label>
                    <input
                        type="number"
                        id="jumlah"
                        class="form-control"
                        min="0.001"
                        step="0.001"
                        value="1"
                    >
                </div>

                <div class="col-12">
                    <button
                        type="button"
                        id="tambahBarang"
                        class="btn btn-outline-primary"
                    >
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>

            </div>

            <hr>

            {{-- Keranjang --}}
            <h6 class="fw-bold mb-3">
                <i class="bi bi-basket me-2"></i>
                Daftar Barang
            </h6>

            <form
                action="{{ route('penjualan.store') }}"
                method="POST"
                id="formPenjualan"
            >
                @csrf

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No.</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th style="width: 15%">Jumlah</th>
                                <th>Subtotal</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="daftarKeranjang">
                            <tr id="keranjangKosong">
                                <td colspan="6" class="text-center text-secondary py-4">
                                    Belum ada barang di keranjang.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Total --}}
                <div class="row justify-content-end mt-4">
                    <div class="col-md-5">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Total Barang</span>
                                <strong id="totalBarang">0</strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Subtotal Transaksi</span>
                                <h4 class="fw-bold text-primary mb-0" id="totalTransaksi">
                                    Rp 0
                                </h4>
                            </div>

                            <small class="text-secondary">
                                Belum termasuk PPN.
                            </small>
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button
                        type="submit"
                        id="simpanPenjualan"
                        class="btn btn-primary"
                        disabled
                    >
                        <i class="bi bi-check-circle me-2"></i>
                        Simpan Penjualan
                    </button>

                    <a
                        href="{{ route('penjualan') }}"
                        class="btn btn-outline-secondary"
                    >
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pilihanBarang = document.getElementById('idbarang');
    const inputHarga = document.getElementById('harga');
    const inputStok = document.getElementById('stok');
    const inputJumlah = document.getElementById('jumlah');
    const tombolTambah = document.getElementById('tambahBarang');

    const daftarKeranjang = document.getElementById('daftarKeranjang');
    const totalBarang = document.getElementById('totalBarang');
    const totalTransaksi = document.getElementById('totalTransaksi');
    const tombolSimpan = document.getElementById('simpanPenjualan');
    const formPenjualan = document.getElementById('formPenjualan');

    let keranjang = [];

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 2
        }).format(angka);
    }

    function formatAngka(angka) {
        return Number(angka).toLocaleString('id-ID', {
            maximumFractionDigits: 3
        });
    }

    pilihanBarang.addEventListener('change', function () {
        const pilihan = this.options[this.selectedIndex];

        const harga = Number(pilihan.dataset.harga) || 0;
        const stok = Number(pilihan.dataset.stok) || 0;

        inputHarga.value = formatRupiah(harga);
        inputStok.value = formatAngka(stok);

        inputJumlah.max = stok;
        inputJumlah.value = 1;
    });

    tombolTambah.addEventListener('click', function () {

        const idbarang = pilihanBarang.value;

        if (!idbarang) {
            alert('Silakan pilih barang terlebih dahulu.');
            return;
        }

        const pilihan = pilihanBarang.options[pilihanBarang.selectedIndex];

        const nama = pilihan.dataset.nama;
        const harga = Number(pilihan.dataset.harga) || 0;
        const stok = Number(pilihan.dataset.stok) || 0;
        const jumlah = Number(inputJumlah.value);

        if (!Number.isFinite(jumlah) || jumlah <= 0) {
            alert('Jumlah barang harus lebih dari nol.');
            return;
        }

        if (harga <= 0) {
            alert('Harga jual barang tidak tersedia.');
            return;
        }

        const barangLama = keranjang.find(
            item => item.idbarang === idbarang
        );

        const jumlahBaru = jumlah + (barangLama ? barangLama.jumlah : 0);

        if (jumlahBaru > stok) {
            alert('Jumlah melebihi stok yang tersedia.');
            return;
        }

        if (barangLama) {
            barangLama.jumlah = jumlahBaru;
        } else {
            keranjang.push({
                idbarang: idbarang,
                nama: nama,
                harga: harga,
                stok: stok,
                jumlah: jumlah
            });
        }

        renderKeranjang();

        pilihanBarang.value = '';
        inputHarga.value = 'Rp 0';
        inputStok.value = '0';
        inputJumlah.value = 1;
        inputJumlah.removeAttribute('max');
    });

    function hapusBarang(idbarang) {
        keranjang = keranjang.filter(
            item => item.idbarang !== idbarang
        );

        renderKeranjang();
    }

    function renderKeranjang() {

        daftarKeranjang.innerHTML = '';

        if (keranjang.length === 0) {
            daftarKeranjang.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">
                        Belum ada barang di keranjang.
                    </td>
                </tr>
            `;

            totalBarang.textContent = '0';
            totalTransaksi.textContent = formatRupiah(0);
            tombolSimpan.disabled = true;

            return;
        }

        let total = 0;
        let jumlahJenis = 0;

        keranjang.forEach((item, index) => {

            const subtotal = item.harga * item.jumlah;

            total += subtotal;
            jumlahJenis += item.jumlah;

            const baris = document.createElement('tr');

            const namaCell = document.createElement('td');
            const hargaCell = document.createElement('td');
            const jumlahCell = document.createElement('td');
            const subtotalCell = document.createElement('td');
            const aksiCell = document.createElement('td');
            const nomorCell = document.createElement('td');

            nomorCell.textContent = index + 1;
            namaCell.textContent = item.nama;
            hargaCell.textContent = formatRupiah(item.harga);
            jumlahCell.textContent = formatAngka(item.jumlah);
            subtotalCell.textContent = formatRupiah(subtotal);

            const tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.className = 'btn btn-sm btn-outline-danger';
            tombolHapus.innerHTML = '<i class="bi bi-trash"></i>';
            tombolHapus.title = 'Hapus barang';

            tombolHapus.addEventListener('click', function () {
                hapusBarang(item.idbarang);
            });

            aksiCell.appendChild(tombolHapus);

            // Input tersembunyi untuk dikirim ke Controller.
            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = `items[${index}][idbarang]`;
            inputId.value = item.idbarang;

            const inputQty = document.createElement('input');
            inputQty.type = 'hidden';
            inputQty.name = `items[${index}][jumlah]`;
            inputQty.value = item.jumlah;

            baris.appendChild(nomorCell);
            baris.appendChild(namaCell);
            baris.appendChild(hargaCell);
            baris.appendChild(jumlahCell);
            baris.appendChild(subtotalCell);
            baris.appendChild(aksiCell);

            baris.appendChild(inputId);
            baris.appendChild(inputQty);

            daftarKeranjang.appendChild(baris);
        });

        totalBarang.textContent = formatAngka(jumlahJenis);
        totalTransaksi.textContent = formatRupiah(total);
        tombolSimpan.disabled = false;
    }

    // Memulihkan keranjang jika validasi sebelumnya gagal.
    const barangLama = @js(old('items', []));

    barangLama.forEach(function (item) {
        const option = Array.from(pilihanBarang.options).find(
            option => option.value === String(item.idbarang)
        );

        if (!option) return;

        const jumlah = Number(item.jumlah);
        const stok = Number(option.dataset.stok) || 0;

        if (jumlah <= 0 || jumlah > stok) return;

        keranjang.push({
            idbarang: option.value,
            nama: option.dataset.nama,
            harga: Number(option.dataset.harga) || 0,
            stok: stok,
            jumlah: jumlah
        });
    });

    renderKeranjang();

    formPenjualan.addEventListener('submit', function (event) {
        if (keranjang.length === 0) {
            event.preventDefault();
            alert('Keranjang masih kosong.');
        }
    });

});
</script>

@endsection
