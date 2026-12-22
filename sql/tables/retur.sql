CREATE TABLE retur (
    idretur BIGINT AUTO_INCREMENT PRIMARY KEY,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idpenerimaan BIGINT NOT NULL,
    iduser INT NOT NULL,

    FOREIGN KEY (idpenerimaan)
        REFERENCES penerimaan(idpenerimaan),

    FOREIGN KEY (iduser)
        REFERENCES `user`(iduser)
);