DELIMITER $$

CREATE TRIGGER trg_validasi_stok_penjualan
BEFORE INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_stok DECIMAL(15,3) DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok
    FROM kartu_stok
    WHERE idbarang = NEW.idbarang;

    IF v_stok < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok barang tidak mencukupi';
    END IF;
END$$

DELIMITER ;
