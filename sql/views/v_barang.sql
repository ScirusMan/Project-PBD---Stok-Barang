CREATE OR REPLACE VIEW v_barang AS
SELECT
    b.idbarang,
    b.nama,
    b.jenis,
    s.nama_satuan AS satuan,
    b.harga,
    b.status
FROM barang b
JOIN satuan s
    ON b.idsatuan = s.idsatuan;