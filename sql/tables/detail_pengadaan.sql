CREATE TABLE detail_pengadaan (
    iddetail_pengadaan BIGINT AUTO_INCREMENT PRIMARY KEY,
    harga_satuan DECIMAL(15,2) NOT NULL,
    jumlah DECIMAL(15,3) NOT NULL,
    sub_total DECIMAL(15,2) NOT NULL,
    idbarang INT NOT NULL,
    idpengadaan BIGINT NOT NULL,

    FOREIGN KEY (idbarang)
        REFERENCES barang(idbarang),

    FOREIGN KEY (idpengadaan)
        REFERENCES pengadaan(idpengadaan)
);