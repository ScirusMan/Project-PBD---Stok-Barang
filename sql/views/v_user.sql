CREATE OR REPLACE VIEW v_user AS
SELECT
    u.iduser,
    u.username,
    r.nama_role
FROM `user` u
JOIN role r ON u.idrole = r.idrole;