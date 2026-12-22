DELIMITER $$

CREATE FUNCTION fn_harga_jual(
    p_idbarang INT
)
RETURNS DECIMAL(15,2)
READS SQL DATA
BEGIN
    DECLARE v_harga DECIMAL(15,2);
    DECLARE v_margin DECIMAL(5,2);

    SELECT harga
    INTO v_harga
    FROM barang
    WHERE idbarang = p_idbarang;

    SELECT persen
    INTO v_margin
    FROM margin_penjualan
    WHERE status = 1
    ORDER BY created_at DESC
    LIMIT 1;

    RETURN v_harga + (v_harga * v_margin / 100);
END$$

DELIMITER ;