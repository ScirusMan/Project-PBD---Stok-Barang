DELIMITER $$

DROP PROCEDURE IF EXISTS sp_transaksi_penjualan_multi$$

CREATE PROCEDURE sp_transaksi_penjualan_multi(
    IN p_iduser INT,
    IN p_idmargin INT,
    IN p_items JSON,
    OUT p_idpenjualan BIGINT
)
BEGIN
    DECLARE v_selesai BOOLEAN DEFAULT FALSE;
    DECLARE v_idbarang INT;
    DECLARE v_jumlah DECIMAL(15,3);
    DECLARE v_harga DECIMAL(15,2);
    DECLARE v_subtotal DECIMAL(15,2);
    DECLARE v_stok DECIMAL(15,3);
    DECLARE v_jumlah_barang INT;

    DECLARE cur_barang CURSOR FOR
        SELECT
            jt.idbarang,
            SUM(jt.jumlah) AS jumlah
        FROM JSON_TABLE(
            p_items,
            '$[*]' COLUMNS (
                idbarang INT PATH '$.idbarang',
                jumlah DECIMAL(15,3) PATH '$.jumlah'
            )
        ) AS jt
        GROUP BY jt.idbarang;

    DECLARE CONTINUE HANDLER FOR NOT FOUND
        SET v_selesai = TRUE;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_items IS NULL
       OR JSON_VALID(p_items) = 0
       OR JSON_TYPE(p_items) <> 'ARRAY'
       OR JSON_LENGTH(p_items) = 0 THEN

        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Daftar barang tidak boleh kosong';
    END IF;

    IF p_iduser IS NULL OR p_idmargin IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'User atau margin tidak valid';
    END IF;

    START TRANSACTION;

    INSERT INTO penjualan (
        created_at,
        subtotal_nilai,
        ppn,
        total_nilai,
        iduser,
        idmargin_penjualan
    )
    VALUES (
        CURRENT_TIMESTAMP,
        0,
        0,
        0,
        p_iduser,
        p_idmargin
    );

    SET p_idpenjualan = LAST_INSERT_ID();

    OPEN cur_barang;

    proses_barang: LOOP

        FETCH cur_barang
        INTO v_idbarang, v_jumlah;

        IF v_selesai THEN
            LEAVE proses_barang;
        END IF;

        IF v_jumlah IS NULL OR v_jumlah <= 0 THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Jumlah barang harus lebih dari nol';
        END IF;

        SELECT
            COUNT(*),
            COALESCE(MAX(stok_akhir), 0)
        INTO
            v_jumlah_barang,
            v_stok
        FROM v_stok_barang
        WHERE idbarang = v_idbarang;

        IF v_jumlah_barang = 0 THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Barang tidak ditemukan';
        END IF;

        IF v_stok < v_jumlah THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Stok barang tidak mencukupi';
        END IF;

        SET v_harga = fn_harga_jual(v_idbarang);

        IF v_harga IS NULL THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Harga jual barang tidak tersedia';
        END IF;

        SET v_subtotal = v_harga * v_jumlah;

        INSERT INTO detail_penjualan (
            harga_satuan,
            jumlah,
            subtotal,
            idpenjualan,
            idbarang
        )
        VALUES (
            v_harga,
            v_jumlah,
            v_subtotal,
            p_idpenjualan,
            v_idbarang
        );

    END LOOP;

    CLOSE cur_barang;

    COMMIT;

END$$

DELIMITER ;
