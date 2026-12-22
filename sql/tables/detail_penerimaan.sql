CREATE TABLE detail_penerimaan (
    iddetail_penerimaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    idpenerimaan BIGINT NOT NULL,
    barang_idbarang INT NOT NULL,
    jumlah_terima DECIMAL(15,3) NOT NULL,
    harga_satuan_terima DECIMAL(15,2) NOT NULL,
    sub_total_terima DECIMAL(15,2) NOT NULL,

    FOREIGN KEY (idpenerimaan)
        REFERENCES penerimaan(idpenerimaan),

    FOREIGN KEY (barang_idbarang)
        REFERENCES barang(idbarang)
);