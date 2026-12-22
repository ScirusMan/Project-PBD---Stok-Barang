CREATE TRIGGER trg_total_pengadaan
AFTER INSERT ON detail_pengadaan
FOR EACH ROW
BEGIN
    DECLARE v_subtotal DECIMAL(15,2);
    DECLARE v_ppn DECIMAL(15,2);

    SELECT COALESCE(SUM(sub_total), 0)
    INTO v_subtotal
    FROM detail_pengadaan
    WHERE idpengadaan = NEW.idpengadaan;

    SET v_ppn = v_subtotal * 0.11;

    UPDATE pengadaan
    SET
        subtotal_nilai = v_subtotal,
        ppn = v_ppn,
        total_nilai = v_subtotal + v_ppn
    WHERE idpengadaan = NEW.idpengadaan;
END$$

DELIMITER ;