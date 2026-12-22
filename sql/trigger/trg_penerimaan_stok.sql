DELIMITER $$

CREATE TRIGGER trg_penerimaan_stok
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    DECLARE v_stok DECIMAL(15,3) DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok
    FROM kartu_stok
    WHERE idbarang = NEW.barang_idbarang;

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
        'P',
        NEW.jumlah_terima,
        0,
        v_stok + NEW.jumlah_terima,
        CURRENT_TIMESTAMP,
        NEW.idpenerimaan,
        NEW.barang_idbarang
    );
END$$

DELIMITER ;