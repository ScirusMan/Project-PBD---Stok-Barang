<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use PDO;

class BarangController extends Controller
{
    // Mengambil koneksi PDO
    private function koneksi()
    {
        return DB::connection()->getPdo();
    }

    // Menampilkan daftar barang dan pencarian
    public function index(Request $request)
    {
        $pdo = $this->koneksi();

        $keyword = trim($request->query('q', ''));
        $perPage = 10;
        $currentPage = max(1, LengthAwarePaginator::resolveCurrentPage());

        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE b.nama LIKE :keyword ';
            $params['keyword'] = '%' . $keyword . '%';
        }

        // Menghitung jumlah seluruh data
        $sqlCount = "
            SELECT COUNT(*)
            FROM barang b
            $where
        ";

        $stmtCount = $pdo->prepare($sqlCount);
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetchColumn();

        // Mengambil data barang
        $offset = ($currentPage - 1) * $perPage;

        $sql = "
            SELECT b.*, s.nama_satuan
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            $where
            ORDER BY b.idbarang DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $pdo->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        $barang = new LengthAwarePaginator(
            collect($data),
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query()
            ]
        );

        return view('barang.index', compact('barang'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $pdo = $this->koneksi();

        $stmt = $pdo->prepare("
            SELECT idsatuan, nama_satuan
            FROM satuan
            WHERE status = 1
            ORDER BY nama_satuan ASC
        ");

        $stmt->execute();

        $satuan = collect($stmt->fetchAll(PDO::FETCH_OBJ));

        return view('barang.form', [
            'barang' => null,
            'satuan' => $satuan
        ]);
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:1',
            'idsatuan' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
        ]);

        $pdo = $this->koneksi();

        // Memastikan satuan tersedia dan aktif
        $cekSatuan = $pdo->prepare("
            SELECT COUNT(*)
            FROM satuan
            WHERE idsatuan = :idsatuan
              AND status = 1
        ");

        $cekSatuan->execute([
            'idsatuan' => $data['idsatuan']
        ]);

        if ((int) $cekSatuan->fetchColumn() === 0) {
            return back()
                ->withErrors(['idsatuan' => 'Satuan tidak ditemukan atau tidak aktif.'])
                ->withInput();
        }

        $sql = "
            INSERT INTO barang
                (nama, jenis, idsatuan, harga, status)
            VALUES
                (:nama, :jenis, :idsatuan, :harga, :status)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Menampilkan form edit barang
    public function edit($id)
    {
        $pdo = $this->koneksi();

        $stmt = $pdo->prepare("
            SELECT *
            FROM barang
            WHERE idbarang = :id
            LIMIT 1
        ");

        $stmt->execute(['id' => $id]);

        $barang = $stmt->fetch(PDO::FETCH_OBJ);

        abort_if(!$barang, 404);

        $stmtSatuan = $pdo->prepare("
            SELECT idsatuan, nama_satuan
            FROM satuan
            WHERE status = 1 OR idsatuan = :idsatuan
            ORDER BY nama_satuan ASC
        ");

        $stmtSatuan->execute([
            'idsatuan' => $barang->idsatuan
        ]);

        $satuan = collect($stmtSatuan->fetchAll(PDO::FETCH_OBJ));

        return view('barang.form', compact('barang', 'satuan'));
    }

    // Memperbarui data barang
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:1',
            'idsatuan' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
        ]);

        $pdo = $this->koneksi();

        // Memastikan barang tersedia
        $cekBarang = $pdo->prepare("
            SELECT COUNT(*)
            FROM barang
            WHERE idbarang = :id
        ");

        $cekBarang->execute(['id' => $id]);

        if ((int) $cekBarang->fetchColumn() === 0) {
            abort(404);
        }

        // Memastikan satuan tersedia
        $cekSatuan = $pdo->prepare("
            SELECT COUNT(*)
            FROM satuan
            WHERE idsatuan = :idsatuan
        ");

        $cekSatuan->execute([
            'idsatuan' => $data['idsatuan']
        ]);

        if ((int) $cekSatuan->fetchColumn() === 0) {
            return back()
                ->withErrors(['idsatuan' => 'Satuan tidak ditemukan.'])
                ->withInput();
        }

        $sql = "
            UPDATE barang
            SET
                nama = :nama,
                jenis = :jenis,
                idsatuan = :idsatuan,
                harga = :harga,
                status = :status
            WHERE idbarang = :id
        ";

        $data['id'] = $id;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    // Menonaktifkan barang
    public function destroy($id)
    {
        $pdo = $this->koneksi();

        $stmt = $pdo->prepare("
            UPDATE barang
            SET status = 0
            WHERE idbarang = :id
        ");

        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() === 0) {
            $cek = $pdo->prepare("
                SELECT COUNT(*)
                FROM barang
                WHERE idbarang = :id
            ");

            $cek->execute(['id' => $id]);

            if ((int) $cek->fetchColumn() === 0) {
                abort(404);
            }
        }

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil dinonaktifkan.');
    }
}