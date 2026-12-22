DELIMITER $$

CREATE TRIGGER trg_penjualan_stok
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_stok DECIMAL(15,3) DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok
    FROM kartu_stok
    WHERE idbarang = NEW.idbarang;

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
        'J',
        0,
        NEW.jumlah,
        v_stok - NEW.jumlah,
        CURRENT_TIMESTAMP,
        NEW.idpenjualan,
        NEW.idbarang
    );
END$$

DELIMITER ;