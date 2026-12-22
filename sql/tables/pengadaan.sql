CREATE TABLE pengadaan (
    idpengadaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_iduser INT NOT NULL,
    status CHAR(1),
    vendor_idvendor INT NOT NULL,
    subtotal_nilai DECIMAL(15,2) NOT NULL DEFAULT 0,
    ppn DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_nilai DECIMAL(15,2) NOT NULL DEFAULT 0,

    FOREIGN KEY (user_iduser)
        REFERENCES `user`(iduser),

    FOREIGN KEY (vendor_idvendor)
        REFERENCES vendor(idvendor)
);