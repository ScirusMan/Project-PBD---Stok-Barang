DELIMITER $$

CREATE PROCEDURE sp_laporan_pengadaan(
    IN p_tanggal_awal DATE,
    IN p_tanggal_akhir DATE
)
BEGIN
    SELECT
        pg.idpengadaan,
        pg.timestamp,
        v.nama_vendor,
        u.username,
        pg.subtotal_nilai,
        pg.ppn,
        pg.total_nilai,
        pg.status

    FROM pengadaan pg

    JOIN vendor v
        ON pg.vendor_idvendor = v.idvendor

    JOIN `user` u
        ON pg.user_iduser = u.iduser

    WHERE DATE(pg.timestamp)
        BETWEEN p_tanggal_awal AND p_tanggal_akhir

    ORDER BY pg.timestamp;
END$$

DELIMITER ;