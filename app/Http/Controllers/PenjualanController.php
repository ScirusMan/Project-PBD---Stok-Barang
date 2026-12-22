<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

class PenjualanController extends Controller
{
    // RIWAYAT PENJUALAN
    public function index(Request $request)
    {
        $pdo = DB::connection()->getPdo();

        $perPage = 15;
        $page = max(1, (int) $request->query('page', 1));
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM penjualan p
            JOIN detail_penjualan dp
                ON p.idpenjualan = dp.idpenjualan
            JOIN barang b
                ON dp.idbarang = b.idbarang
        ");

        $total = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT
                p.idpenjualan,
                p.created_at AS tanggal,
                b.nama AS nama_barang,
                dp.harga_satuan,
                dp.jumlah,
                dp.subtotal,
                p.total_nilai AS total_transaksi
            FROM penjualan p
            JOIN detail_penjualan dp
                ON p.idpenjualan = dp.idpenjualan
            JOIN barang b
                ON dp.idbarang = b.idbarang
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $data = new LengthAwarePaginator(
            $stmt->fetchAll(PDO::FETCH_OBJ),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query()
            ]
        );

        return view('penjualan', compact('data'));
    }

    // FORM TRANSAKSI
    public function create()
    {
        $pdo = DB::connection()->getPdo();

        $stmt = $pdo->query("
            SELECT
                b.idbarang,
                b.nama,
                v.satuan,
                v.stok_akhir,
                fn_harga_jual(b.idbarang) AS harga_jual
            FROM barang b
            JOIN v_stok_barang v
                ON b.idbarang = v.idbarang
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        $barang = $stmt->fetchAll(PDO::FETCH_OBJ);

        return view('penjualan.create', compact('barang'));
    }

    // SIMPAN TRANSAKSI MULTI BARANG
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.idbarang' => [
                'required',
                'integer',
                'min:1',
                'distinct'
            ],
            'items.*.jumlah' => [
                'required',
                'numeric',
                'gt:0'
            ],
        ], [
            'items.required' => 'Keranjang masih kosong.',
            'items.min' => 'Tambahkan minimal satu barang.',
            'items.*.idbarang.required' => 'Barang belum dipilih.',
            'items.*.idbarang.distinct' => 'Barang yang sama tidak boleh dimasukkan dua kali.',
            'items.*.jumlah.required' => 'Jumlah barang wajib diisi.',
            'items.*.jumlah.numeric' => 'Jumlah barang harus berupa angka.',
            'items.*.jumlah.gt' => 'Jumlah barang harus lebih dari nol.',
        ]);

        $pdo = DB::connection()->getPdo();

        try {
            // Ambil identitas kasir
            $iduser = (int) session('iduser');

            if ($iduser <= 0) {
                return redirect()->route('login')
                    ->with('error', 'Sesi login tidak ditemukan. Silakan login kembali.');
            }

            // Siapkan daftar barang
            $items = [];

            foreach ($validated['items'] as $item) {
                $idbarang = (int) $item['idbarang'];
                $jumlah = (float) $item['jumlah'];

                // Periksa barang aktif
                $stmt = $pdo->prepare("
                    SELECT
                        b.idbarang,
                        b.nama,
                        v.stok_akhir
                    FROM barang b
                    JOIN v_stok_barang v
                        ON b.idbarang = v.idbarang
                    WHERE b.idbarang = :idbarang
                      AND b.status = 1
                    LIMIT 1
                ");

                $stmt->execute([
                    ':idbarang' => $idbarang
                ]);

                $barang = $stmt->fetch(PDO::FETCH_OBJ);

                if (!$barang) {
                    return back()
                        ->withInput()
                        ->with('error', 'Barang tidak ditemukan atau tidak aktif.');
                }

                if ($jumlah > (float) $barang->stok_akhir) {
                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Stok ' . $barang->nama .
                            ' tidak mencukupi. Stok tersedia: ' .
                            number_format((float) $barang->stok_akhir, 0, ',', '.')
                        );
                }

                $items[] = [
                    'idbarang' => $idbarang,
                    'jumlah' => $jumlah
                ];
            }

            // Ambil margin aktif
            $stmt = $pdo->query("
                SELECT idmargin_penjualan
                FROM margin_penjualan
                WHERE status = 1
                ORDER BY created_at DESC
                LIMIT 1
            ");

            $idmargin = $stmt->fetchColumn();

            if (!$idmargin) {
                return back()
                    ->withInput()
                    ->with('error', 'Belum ada margin penjualan yang aktif.');
            }

            // Ubah daftar barang menjadi JSON
            $jsonItems = json_encode($items);

            if ($jsonItems === false) {
                throw new \RuntimeException('Gagal membuat data JSON transaksi.');
            }

            // Siapkan variabel OUT
            $pdo->exec("SET @idpenjualan = NULL");

            // Panggil Stored Procedure multi barang
            $stmt = $pdo->prepare("
                CALL sp_transaksi_penjualan_multi(
                    ?, ?, ?, @idpenjualan
                )
            ");

            $stmt->execute([
                $iduser,
                (int) $idmargin,
                $jsonItems
            ]);

            // Bersihkan seluruh hasil CALL sebelum query berikutnya
            do {
                while ($stmt->fetch(PDO::FETCH_ASSOC)) {
                    // Menghabiskan hasil query
                }
            } while ($stmt->nextRowset());

            $stmt->closeCursor();

            // Ambil nomor transaksi
            $idpenjualan = $pdo
                ->query("SELECT @idpenjualan")
                ->fetchColumn();

            if (!$idpenjualan) {
                throw new \RuntimeException('Nomor transaksi tidak berhasil dibuat.');
            }

            return redirect()
                ->route('penjualan')
                ->with(
                    'success',
                    'Transaksi berhasil disimpan. Nomor transaksi: ' . $idpenjualan
                );

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Transaksi gagal disimpan. Periksa Stored Procedure, stok, dan konfigurasi database.'
                );
        }
    }
}
