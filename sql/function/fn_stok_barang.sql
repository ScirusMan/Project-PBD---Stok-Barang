DELIMITER $$

CREATE FUNCTION fn_stok_barang(
    p_idbarang INT
)
RETURNS DECIMAL(15,3)
READS SQL DATA
BEGIN
    DECLARE v_stok DECIMAL(15,3) DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok
    FROM kartu_stok
    WHERE idbarang = p_idbarang;

    RETURN v_stok;
END$$

DELIMITER ;