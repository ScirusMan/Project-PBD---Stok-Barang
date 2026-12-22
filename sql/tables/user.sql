CREATE TABLE `user` (
    iduser INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    idrole INT NOT NULL,

    FOREIGN KEY (idrole)
        REFERENCES role(idrole)
);