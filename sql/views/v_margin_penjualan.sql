CREATE OR REPLACE VIEW v_margin_penjualan AS
SELECT
    m.idmargin_penjualan,
    m.created_at,
    m.persen,
    m.status,
    u.username,
    m.updated_at
FROM margin_penjualan m
JOIN `user` u ON m.iduser = u.iduser;