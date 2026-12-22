CREATE TABLE kartu_stok (
    idkartu_stok BIGINT AUTO_INCREMENT PRIMARY KEY,
    jenis_transaksi CHAR(1) NOT NULL,
    masuk DECIMAL(15,3) NOT NULL DEFAULT 0,
    keluar DECIMAL(15,3) NOT NULL DEFAULT 0,
    stok DECIMAL(15,3) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idtransaksi BIGINT,
    idbarang INT NOT NULL,

    FOREIGN KEY (idbarang)
        REFERENCES barang(idbarang)
);