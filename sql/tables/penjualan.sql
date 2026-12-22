CREATE TABLE penjualan (
    idpenjualan BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal_nilai DECIMAL(15,2) NOT NULL DEFAULT 0,
    ppn DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_nilai DECIMAL(15,2) NOT NULL DEFAULT 0,
    iduser INT NOT NULL,
    idmargin_penjualan INT NOT NULL,

    FOREIGN KEY (iduser)
        REFERENCES `user`(iduser),

    FOREIGN KEY (idmargin_penjualan)
        REFERENCES margin_penjualan(idmargin_penjualan)
);