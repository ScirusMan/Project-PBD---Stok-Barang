<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function stok()
    {
        // Stored Procedure: menghasilkan ringkasan stok semua barang.
        $data = DB::select('CALL sp_laporan_stok()');
        return view('laporan.stok', compact('data'));
    }

    public function penjualan(Request $request)
    {
        $validated = $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $awal = $validated['tanggal_awal'] ?? now()->startOfMonth()->toDateString();
        $akhir = $validated['tanggal_akhir'] ?? today()->toDateString();

        // Stored Procedure: laporan penjualan dalam rentang tanggal.
        $data = DB::select('CALL sp_laporan_penjualan(?, ?)', [$awal, $akhir]);
        return view('laporan.penjualan', compact('data', 'awal', 'akhir'));
    }

    public function pengadaan(Request $request)
    {
        $validated = $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $awal = $validated['tanggal_awal'] ?? now()->startOfMonth()->toDateString();
        $akhir = $validated['tanggal_akhir'] ?? today()->toDateString();

        // Stored Procedure: laporan pengadaan dalam rentang tanggal.
        $data = DB::select('CALL sp_laporan_pengadaan(?, ?)', [$awal, $akhir]);
        return view('laporan.pengadaan', compact('data', 'awal', 'akhir'));
    }

    public function hargaJual($idbarang)
    {
        // Function SQL menghitung harga jual berdasarkan margin aktif.
        $hasil = DB::select('SELECT fn_harga_jual(?) AS harga_jual', [$idbarang]);
        abort_if(empty($hasil), 404);
        return response()->json(['idbarang' => $idbarang, 'harga_jual' => $hasil[0]->harga_jual]);
    }

    public function stokBarang($idbarang)
    {
        // Function SQL menghitung stok suatu barang dari kartu_stok.
        $hasil = DB::select('SELECT fn_stok_barang(?) AS stok', [$idbarang]);
        abort_if(empty($hasil), 404);
        return response()->json(['idbarang' => $idbarang, 'stok' => $hasil[0]->stok]);
    }
}
