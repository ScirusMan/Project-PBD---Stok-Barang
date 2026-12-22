CREATE TABLE detail_penjualan (
    iddetail_penjualan BIGINT AUTO_INCREMENT PRIMARY KEY,
    harga_satuan DECIMAL(15,2) NOT NULL,
    jumlah DECIMAL(15,3) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    idpenjualan BIGINT NOT NULL,
    idbarang INT NOT NULL,

    FOREIGN KEY (idpenjualan)
        REFERENCES penjualan(idpenjualan),

    FOREIGN KEY (idbarang)
        REFERENCES barang(idbarang)
);