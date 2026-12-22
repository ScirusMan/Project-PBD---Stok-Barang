CREATE OR REPLACE VIEW v_stok_barang AS
SELECT
    b.idbarang,
    b.nama,
    s.nama_satuan AS satuan,
    COALESCE(SUM(ks.masuk), 0) AS total_masuk,
    COALESCE(SUM(ks.keluar), 0) AS total_keluar,
    COALESCE(SUM(ks.masuk - ks.keluar), 0) AS stok_akhir,
    b.status
FROM barang b
JOIN satuan s
    ON b.idsatuan = s.idsatuan
LEFT JOIN kartu_stok ks
    ON b.idbarang = ks.idbarang
GROUP BY
    b.idbarang,
    b.nama,
    s.nama_satuan,
    b.status;