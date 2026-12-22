DELIMITER $$

CREATE FUNCTION fn_hitung_ppn(
    p_subtotal DECIMAL(15,2),
    p_persen_ppn DECIMAL(5,2)
)
RETURNS DECIMAL(15,2)
DETERMINISTIC
BEGIN
    RETURN p_subtotal * p_persen_ppn / 100;
END$$

DELIMITER ;