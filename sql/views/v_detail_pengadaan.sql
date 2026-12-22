CREATE OR REPLACE VIEW v_detail_pengadaan AS
SELECT
    pg.idpengadaan,
    pg.timestamp AS tanggal,
    v.nama_vendor,
    b.nama AS nama_barang,
    dp.harga_satuan,
    dp.jumlah,
    dp.sub_total,
    COALESCE((
        SELECT SUM(dpr.jumlah_terima)
        FROM penerimaan p
        JOIN detail_penerimaan dpr
            ON p.idpenerimaan = dpr.idpenerimaan
        WHERE p.idpengadaan = pg.idpengadaan
          AND dpr.barang_idbarang = dp.idbarang
    ), 0) AS jumlah_diterima,
    dp.jumlah - COALESCE((
        SELECT SUM(dpr.jumlah_terima)
        FROM penerimaan p
        JOIN detail_penerimaan dpr
            ON p.idpenerimaan = dpr.idpenerimaan
        WHERE p.idpengadaan = pg.idpengadaan
          AND dpr.barang_idbarang = dp.idbarang
    ), 0) AS sisa_penerimaan
FROM pengadaan pg
JOIN vendor v
    ON pg.vendor_idvendor = v.idvendor
JOIN detail_pengadaan dp
    ON pg.idpengadaan = dp.idpengadaan
JOIN barang b
    ON dp.idbarang = b.idbarang;
