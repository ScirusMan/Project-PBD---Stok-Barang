DELIMITER $$

CREATE PROCEDURE sp_laporan_penjualan(
    IN p_tanggal_awal DATE,
    IN p_tanggal_akhir DATE
)
BEGIN
    SELECT
        p.idpenjualan,
        p.created_at,
        u.username,
        p.subtotal_nilai,
        p.ppn,
        p.total_nilai

    FROM penjualan p

    JOIN `user` u
        ON p.iduser = u.iduser

    WHERE DATE(p.created_at)
        BETWEEN p_tanggal_awal AND p_tanggal_akhir

    ORDER BY p.created_at;
END$$

DELIMITER ;