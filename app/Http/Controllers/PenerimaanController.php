<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use PDO;
use Throwable;

class PenerimaanController extends Controller
{
    // DAFTAR PENERIMAAN
    public function index(Request $request)
    {
        $pdo = DB::connection()->getPdo();

        $stmtCount = $pdo->query("
            SELECT COUNT(*) FROM v_detail_penerimaan
        ");

        $total = (int) $stmtCount->fetchColumn();

        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $offset = ($currentPage - 1) * $perPage;

        $stmt = $pdo->prepare("
            SELECT *
            FROM v_detail_penerimaan
            ORDER BY tanggal DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $dataPenerimaan = $stmt->fetchAll(PDO::FETCH_OBJ);

        $data = new LengthAwarePaginator(
            $dataPenerimaan,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query()
            ]
        );

        return view('penerimaan', compact('data'));
    }

    // FORM TAMBAH PENERIMAAN
    public function create()
    {
        $pdo = DB::connection()->getPdo();

        $stmt = $pdo->query("
            SELECT
                dp.idpengadaan,
                dp.idbarang AS barang_idbarang,
                v.nama_vendor,
                b.nama AS nama_barang,
                SUM(dp.jumlah) AS jumlah_pesan,
                COALESCE((
                    SELECT SUM(dpr.jumlah_terima)
                    FROM penerimaan p
                    JOIN detail_penerimaan dpr
                        ON p.idpenerimaan = dpr.idpenerimaan
                    WHERE p.idpengadaan = dp.idpengadaan
                      AND dpr.barang_idbarang = dp.idbarang
                ), 0) AS jumlah_diterima,
                SUM(dp.sub_total) / NULLIF(SUM(dp.jumlah), 0)
                    AS harga_satuan
            FROM detail_pengadaan dp
            JOIN pengadaan pg
                ON dp.idpengadaan = pg.idpengadaan
            JOIN vendor v
                ON pg.vendor_idvendor = v.idvendor
            JOIN barang b
                ON dp.idbarang = b.idbarang
            GROUP BY
                dp.idpengadaan,
                dp.idbarang,
                v.nama_vendor,
                b.nama
            HAVING jumlah_pesan > jumlah_diterima
            ORDER BY dp.idpengadaan DESC
        ");

        $opsi = $stmt->fetchAll(PDO::FETCH_OBJ);

        // Token baru untuk setiap form
        $token = bin2hex(random_bytes(32));
        session(['penerimaan_token' => $token]);

        return view('penerimaan.create', compact('opsi', 'token'));
    }

    // SIMPAN PENERIMAAN
    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|integer',
            'barang_idbarang' => 'required|integer',
            'jumlah_terima' => 'required|numeric|min:0.001',
            'submission_token' => 'required|string'
        ]);

        // Memeriksa token agar form yang sama tidak dikirim ulang
        $tokenSession = session('penerimaan_token');
        $tokenForm = $request->input('submission_token');

        if (
            !$tokenSession ||
            !hash_equals($tokenSession, $tokenForm)
        ) {
            return redirect()->route('penerimaan.create')
                ->withErrors([
                    'error' => 'Form sudah pernah dikirim atau sudah kedaluwarsa. Silakan periksa data penerimaan.'
                ]);
        }

        // Token langsung digunakan satu kali
        session()->forget('penerimaan_token');

        $pdo = DB::connection()->getPdo();

        $idpengadaan = $request->idpengadaan;
        $idbarang = $request->barang_idbarang;
        $jumlahTerima = (float) $request->jumlah_terima;
        $iduser = session('iduser');

        if (!$iduser) {
            return redirect()->route('login')
                ->with('error', 'Silakan login kembali.');
        }

        try {
            $pdo->beginTransaction();

            // Memeriksa jumlah pesanan dan jumlah yang sudah diterima
            $stmt = $pdo->prepare("
                SELECT
                    SUM(dp.jumlah) AS jumlah_pesan,
                    COALESCE((
                        SELECT SUM(dpr.jumlah_terima)
                        FROM penerimaan p
                        JOIN detail_penerimaan dpr
                            ON p.idpenerimaan = dpr.idpenerimaan
                        WHERE p.idpengadaan = dp.idpengadaan
                          AND dpr.barang_idbarang = dp.idbarang
                    ), 0) AS jumlah_diterima,
                    SUM(dp.sub_total) / NULLIF(SUM(dp.jumlah), 0)
                        AS harga_satuan
                FROM detail_pengadaan dp
                WHERE dp.idpengadaan = :idpengadaan
                  AND dp.idbarang = :idbarang
                GROUP BY dp.idpengadaan, dp.idbarang
            ");

            $stmt->execute([
                ':idpengadaan' => $idpengadaan,
                ':idbarang' => $idbarang
            ]);

            $pesanan = $stmt->fetch(PDO::FETCH_OBJ);

            if (!$pesanan) {
                $pdo->rollBack();

                return back()->withErrors([
                    'error' => 'Barang tidak ditemukan dalam pengadaan.'
                ]);
            }

            $sisa = (float) $pesanan->jumlah_pesan
                  - (float) $pesanan->jumlah_diterima;

            if ($jumlahTerima > $sisa) {
                $pdo->rollBack();

                return back()->withErrors([
                    'error' => 'Jumlah diterima melebihi sisa pesanan. Sisa: ' . $sisa
                ]);
            }

            $hargaSatuan = (float) $pesanan->harga_satuan;
            $subtotal = $jumlahTerima * $hargaSatuan;

            // Membuat data penerimaan utama
            $stmtPenerimaan = $pdo->prepare("
                INSERT INTO penerimaan (
                    idpengadaan,
                    iduser
                ) VALUES (
                    :idpengadaan,
                    :iduser
                )
            ");

            $stmtPenerimaan->execute([
                ':idpengadaan' => $idpengadaan,
                ':iduser' => $iduser
            ]);

            $idpenerimaan = $pdo->lastInsertId();

            // Menyimpan detail penerimaan
            // Trigger otomatis memperbarui kartu_stok
            $stmtDetail = $pdo->prepare("
                INSERT INTO detail_penerimaan (
                    idpenerimaan,
                    barang_idbarang,
                    jumlah_terima,
                    harga_satuan_terima,
                    sub_total_terima
                ) VALUES (
                    :idpenerimaan,
                    :idbarang,
                    :jumlah,
                    :harga,
                    :subtotal
                )
            ");

            $stmtDetail->execute([
                ':idpenerimaan' => $idpenerimaan,
                ':idbarang' => $idbarang,
                ':jumlah' => $jumlahTerima,
                ':harga' => $hargaSatuan,
                ':subtotal' => $subtotal
            ]);

            $pdo->commit();

            return redirect()->route('penerimaan')
                ->with('success', 'Penerimaan berhasil disimpan dan stok telah diperbarui.');

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            report($e);

            return back()->withErrors([
                'error' => 'Gagal menyimpan penerimaan. Silakan periksa data dan coba kembali melalui form baru.'
            ]);
        }
    }
}
