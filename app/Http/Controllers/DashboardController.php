<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use PDO;

class DashboardController extends Controller
{
    public function index()
    {
        $pdo = DB::connection()->getPdo();

        // Total barang
        $stmt = $pdo->query("
            SELECT COUNT(*) FROM barang
        ");
        $totalBarang = (int) $stmt->fetchColumn();

        // Stok menipis
        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM v_stok_barang
            WHERE stok_akhir > 0
              AND stok_akhir <= 5
        ");
        $stokMenipis = (int) $stmt->fetchColumn();

        // Stok habis
        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM v_stok_barang
            WHERE stok_akhir <= 0
        ");
        $stokHabis = (int) $stmt->fetchColumn();

        // Total penjualan hari ini
        $stmt = $pdo->query("
            SELECT COALESCE(SUM(total_nilai), 0)
            FROM penjualan
            WHERE DATE(created_at) = CURDATE()
        ");
        $todaySales = (float) $stmt->fetchColumn();

        // Jumlah pengadaan bulan ini
        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM pengadaan
            WHERE MONTH(timestamp) = MONTH(CURDATE())
              AND YEAR(timestamp) = YEAR(CURDATE())
        ");
        $purchaseCount = (int) $stmt->fetchColumn();

        // Ringkasan stok barang
        $stmt = $pdo->query("
            SELECT
                idbarang,
                nama AS nama_barang,
                satuan,
                total_masuk,
                total_keluar,
                stok_akhir,
                status
            FROM v_stok_barang
            ORDER BY stok_akhir ASC
            LIMIT 8
        ");
        $stokRingkas = $stmt->fetchAll(PDO::FETCH_OBJ);

        return view('dashboard', compact(
            'totalBarang',
            'stokMenipis',
            'stokHabis',
            'todaySales',
            'purchaseCount',
            'stokRingkas'
        ));
    }
}