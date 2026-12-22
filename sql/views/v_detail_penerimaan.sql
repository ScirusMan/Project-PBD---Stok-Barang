CREATE OR REPLACE VIEW v_detail_penerimaan AS
SELECT
    p.idpenerimaan,
    p.created_at AS tanggal,
    p.idpengadaan,
    dp.barang_idbarang,
    b.nama AS nama_barang,
    dp.jumlah_terima,
    dp.harga_satuan_terima,
    dp.sub_total_terima
FROM penerimaan p
JOIN detail_penerimaan dp
    ON p.idpenerimaan = dp.idpenerimaan
JOIN barang b
    ON dp.barang_idbarang = b.idbarang;