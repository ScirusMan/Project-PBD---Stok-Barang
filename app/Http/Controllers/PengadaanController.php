<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class PengadaanController extends Controller
{
    public function index()
    {
        $pdo = DB::connection()->getPdo();

        $total = (int) $pdo
            ->query("SELECT COUNT(*) FROM v_detail_pengadaan")
            ->fetchColumn();

        $perPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT *
                FROM v_detail_pengadaan
                ORDER BY tanggal DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        $hasil = $stmt->fetchAll(\PDO::FETCH_OBJ);

        $data = new LengthAwarePaginator(
            collect($hasil),
            $total,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );

        return view('pengadaan', compact('data'));
    }

    public function create()
    {
        $pdo = DB::connection()->getPdo();

        $vendor = $pdo->query(
            "SELECT idvendor, nama_vendor
             FROM vendor
             WHERE status = 1
             ORDER BY nama_vendor"
        )->fetchAll(\PDO::FETCH_OBJ);

        $barang = $pdo->query(
            "SELECT idbarang, nama, harga
             FROM barang
             WHERE status = 1
             ORDER BY nama"
        )->fetchAll(\PDO::FETCH_OBJ);

        return view('pengadaan.create', compact('vendor', 'barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_idvendor' => 'required|integer|min:1',
            'idbarang' => 'required|integer|min:1',
            'jumlah' => 'required|numeric|min:0.001',
            'harga_satuan' => 'required|numeric|min:0.01',
        ]);

        $pdo = DB::connection()->getPdo();

        $iduser = session('iduser');

        if (!$iduser) {
            abort(403, 'Silakan login kembali.');
        }

        // Pastikan vendor dan barang masih aktif
        $cekVendor = $pdo->prepare(
            "SELECT idvendor FROM vendor
             WHERE idvendor = :id AND status = 1"
        );
        $cekVendor->execute(['id' => $request->vendor_idvendor]);

        $cekBarang = $pdo->prepare(
            "SELECT idbarang FROM barang
             WHERE idbarang = :id AND status = 1"
        );
        $cekBarang->execute(['id' => $request->idbarang]);

        if (!$cekVendor->fetchColumn() || !$cekBarang->fetchColumn()) {
            return back()->withInput()
                ->withErrors(['data' => 'Vendor atau barang tidak tersedia.']);
        }

        try {
            $pdo->beginTransaction();

            // Simpan transaksi utama
            $stmt = $pdo->prepare(
                "INSERT INTO pengadaan
                    (user_iduser, status, vendor_idvendor)
                 VALUES
                    (:user_iduser, NULL, :vendor_idvendor)"
            );

            $stmt->execute([
                'user_iduser' => $iduser,
                'vendor_idvendor' => $request->vendor_idvendor,
            ]);

            $idpengadaan = $pdo->lastInsertId();

            // Trigger akan menghitung subtotal dan total
            $detail = $pdo->prepare(
                "INSERT INTO detail_pengadaan
                    (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
                 VALUES
                    (:harga, :jumlah, 0, :idbarang, :idpengadaan)"
            );

            $detail->execute([
                'harga' => $request->harga_satuan,
                'jumlah' => $request->jumlah,
                'idbarang' => $request->idbarang,
                'idpengadaan' => $idpengadaan,
            ]);

            $pdo->commit();

            return redirect()->route('pengadaan')
                ->with('success', 'Pengadaan berhasil ditambahkan.');

        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            report($e);

            return back()->withInput()
                ->withErrors(['data' => 'Pengadaan gagal disimpan. Periksa struktur database dan relasinya.']);
        }
    }
}
