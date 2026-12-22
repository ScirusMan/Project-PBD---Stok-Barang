DELIMITER $$

CREATE PROCEDURE sp_laporan_stok()
BEGIN
    SELECT
        b.idbarang,
        b.nama AS nama_barang,
        s.nama_satuan,

        COALESCE(SUM(ks.masuk), 0) AS total_masuk,

        COALESCE(SUM(ks.keluar), 0) AS total_keluar,

        COALESCE(SUM(ks.masuk - ks.keluar), 0)
            AS stok_tersedia,

        CASE
            WHEN COALESCE(SUM(ks.masuk - ks.keluar), 0) <= 0
                THEN 'HABIS'
            ELSE 'TERSEDIA'
        END AS status_stok

    FROM barang b

    JOIN satuan s
        ON b.idsatuan = s.idsatuan

    LEFT JOIN kartu_stok ks
        ON b.idbarang = ks.idbarang

    GROUP BY
        b.idbarang,
        b.nama,
        s.nama_satuan

    ORDER BY b.nama;
END$$

DELIMITER ;