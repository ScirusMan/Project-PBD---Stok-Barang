DELIMITER $$

CREATE TRIGGER trg_subtotal_pengadaan
BEFORE INSERT ON detail_pengadaan
FOR EACH ROW
BEGIN
    SET NEW.sub_total = NEW.harga_satuan * NEW.jumlah;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_subtotal_penjualan
BEFORE INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    SET NEW.subtotal = NEW.harga_satuan * NEW.jumlah;
END$$

DELIMITER ;
