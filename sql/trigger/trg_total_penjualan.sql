DELIMITER $$

CREATE TRIGGER trg_total_penjualan
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_subtotal DECIMAL(15,2);
    DECLARE v_ppn DECIMAL(15,2);

    SELECT COALESCE(SUM(subtotal), 0)
    INTO v_subtotal
    FROM detail_penjualan
    WHERE idpenjualan = NEW.idpenjualan;

    SET v_ppn = v_subtotal * 0.11;

    UPDATE penjualan
    SET
        subtotal_nilai = v_subtotal,
        ppn = v_ppn,
        total_nilai = v_subtotal + v_ppn
    WHERE idpenjualan = NEW.idpenjualan;
END$$

DELIMITER ;