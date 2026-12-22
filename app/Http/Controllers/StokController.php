<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class StokController extends Controller
{
    public function index()
    {
        $pdo = DB::connection()->getPdo();

        // Hitung jumlah data
        $countQuery = $pdo->query(
            "SELECT COUNT(*) FROM v_stok_barang"
        );

        $total = (int) $countQuery->fetchColumn();

        // Pengaturan pagination
        $perPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $offset = ($page - 1) * $perPage;

        // Ambil data stok
        $sql = "SELECT
                    idbarang,
                    nama,
                    satuan,
                    total_masuk,
                    total_keluar,
                    stok_akhir,
                    status
                FROM v_stok_barang
                ORDER BY stok_akhir ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetchAll(\PDO::FETCH_OBJ);

        $stok = new LengthAwarePaginator(
            collect($data),
            $total,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );

        return view('stok', compact('stok'));
    }
}
