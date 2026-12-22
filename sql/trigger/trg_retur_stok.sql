DELIMITER $$

CREATE TRIGGER trg_retur_stok
AFTER INSERT ON detail_retur
FOR EACH ROW
BEGIN
    DECLARE v_stok DECIMAL(15,3) DEFAULT 0;
    DECLARE v_barang INT;

    SELECT barang_idbarang
    INTO v_barang
    FROM detail_penerimaan
    WHERE iddetail_penerimaan = NEW.iddetail_penerimaan;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok
    FROM kartu_stok
    WHERE idbarang = v_barang;

    INSERT INTO kartu_stok (
        jenis_transaksi,
        masuk,
        keluar,
        stok,
        created_at,
        idtransaksi,
        idbarang
    )
    VALUES (
        'R',
        0,
        NEW.jumlah,
        v_stok - NEW.jumlah,
        CURRENT_TIMESTAMP,
        NEW.idretur,
        v_barang
    );
END$$

DELIMITER ;
