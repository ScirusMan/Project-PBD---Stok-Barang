CREATE TABLE penerimaan (
    idpenerimaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status CHAR(1),
    idpengadaan BIGINT NOT NULL,
    iduser INT NOT NULL,

    FOREIGN KEY (idpengadaan)
        REFERENCES pengadaan(idpengadaan),

    FOREIGN KEY (iduser)
        REFERENCES `user`(iduser)
);