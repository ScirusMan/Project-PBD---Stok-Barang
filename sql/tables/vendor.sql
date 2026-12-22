CREATE TABLE vendor (
    idvendor INT AUTO_INCREMENT PRIMARY KEY,
    nama_vendor VARCHAR(150) NOT NULL,
    badan_hukum VARCHAR(20),
    status TINYINT NOT NULL DEFAULT 1
);