CREATE TABLE detail_retur (
    iddetail_retur BIGINT AUTO_INCREMENT PRIMARY KEY,
    jumlah DECIMAL(15,3) NOT NULL,
    alasan VARCHAR(255),
    idretur BIGINT NOT NULL,
    iddetail_penerimaan BIGINT NOT NULL,

    FOREIGN KEY (idretur)
        REFERENCES retur(idretur),

    FOREIGN KEY (iddetail_penerimaan)
        REFERENCES detail_penerimaan(iddetail_penerimaan)
);